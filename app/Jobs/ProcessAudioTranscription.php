<?php

namespace App\Jobs;

use App\Models\TranscriptionJob;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProcessAudioTranscription implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $transcriptionJobId;

    /**
     * Create a new job instance.
     */
    public function __construct($transcriptionJobId)
    {
        $this->transcriptionJobId = $transcriptionJobId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $transcriptionJob = TranscriptionJob::with('mediaFile')->find($this->transcriptionJobId);

        if (!$transcriptionJob) {
            Log::error("Job not found in database: ID " . $this->transcriptionJobId);
            return;
        }

        Log::info("--- NEW JOB STARTED | ID: " . $transcriptionJob->id . " ---");

        try {
            // 1. Mark as processing
            $transcriptionJob->update(['status' => 'processing', 'progress_percentage' => 10]);

            // 2. Get file path
            $audioPath = Storage::disk('local')->path($transcriptionJob->mediaFile->file_path);
            Log::info("2. Looking for audio file at: " . $audioPath);

            if (!file_exists($audioPath)) {
                throw new \Exception("Audio file not found at " . $audioPath);
            }

            // 3. Send to Python Server (With 1200s Timeout fix)
            Log::info("3. Sending to Python AI Server...");

            $response = Http::timeout(1200)->attach(
                'audio_file',
                file_get_contents($audioPath),
                $transcriptionJob->mediaFile->filename
            )->post('http://127.0.0.1:8000/transcribe');

            // 4. Handle Response
            if ($response->successful()) {
                Log::info("4. SUCCESS! Saving text and summary to database.");
                $result = $response->json();

                $transcriptionJob->update([
                    'status' => 'completed',
                    'progress_percentage' => 100,
                    'transcribed_text' => $result['text'],
                    'summary' => $result['summary']
                ]);

                // NEW: Broadcast the success event to the user's browser!
                \App\Events\TranscriptionCompleted::dispatch($transcriptionJob);

            } else {
                $errorData = $response->body();
                Log::error("CRITICAL FAILURE: Python API returned an error: " . $errorData);
                $transcriptionJob->update(['status' => 'failed']);

                // NEW: Broadcast the failure event to the user's browser!
                \App\Events\TranscriptionCompleted::dispatch($transcriptionJob);
            }

        } catch (\Exception $e) {
            Log::error("JOB EXCEPTION: " . $e->getMessage());
            $transcriptionJob->update(['status' => 'failed']);
        }
    }
}