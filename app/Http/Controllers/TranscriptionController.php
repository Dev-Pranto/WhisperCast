<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MediaFile;
use App\Models\TranscriptionJob;
use App\Jobs\ProcessAudioTranscription;
use Barryvdh\DomPDF\Facade\Pdf;

class TranscriptionController extends Controller
{
    public function upload(Request $request)
    {
        // 1. THE TOLL BOOTH: Check if they have credits
        if (auth()->user()->credits < 1) {
            return back()->withErrors(['audio_file' => 'You are out of credits! Please upgrade your account to continue transcribing.']);
        }

        // 2. Validate the file
        // 2. Validate the file (Updated with correct MIME types)
        $request->validate([
            'audio_file' => [
                'required',
                'file',
                'max:51200',
                // This checks the actual DNA signatures we just discovered
                'mimetypes:audio/mpeg,audio/mp3,audio/wav,audio/x-wav,audio/m4a,audio/x-m4a,audio/mp4,video/mp4,application/octet-stream'
            ]
        ], [
            // This keeps the error message clean for the user
            'audio_file.mimetypes' => 'The audio file field must be a file of type: mp3, wav, m4a.'
        ]);

        // 3. CHARGE THE USER: Deduct 1 credit
        auth()->user()->decrement('credits');

        // 4. Save the file to the local storage folder
        $path = $request->file('audio_file')->store('audio', 'local');

        // 5. Save the record in the database
        $mediaFile = MediaFile::create([
            'user_id' => auth()->id(),
            'filename' => $request->file('audio_file')->getClientOriginalName(),
            'file_path' => $path,
            'mime_type' => $request->file('audio_file')->getClientMimeType(),
        ]);

        $transcriptionJob = TranscriptionJob::create([
            'media_file_id' => $mediaFile->id,
            'status' => 'pending',
        ]);

        // 6. Send it to the background queue
        ProcessAudioTranscription::dispatch($transcriptionJob->id);

        return back()->with('status', 'File uploaded successfully! Processing in background...');
    }

    public function exportPdf(TranscriptionJob $job)
    {
        // 1. Security Check
        if ($job->mediaFile->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        // 2. THE TEACHER'S TEST: Use Groq to format the text with Speakers
        $response = \Illuminate\Support\Facades\Http::withToken(env('GROQ_API_KEY'))
            ->post('https://api.groq.com/openai/v1/chat/completions', [
                'model' => 'llama-3.1-8b-instant',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => "You are an expert transcript formatter. I will give you a block of raw transcribed text. You must read it, detect the natural conversational turns, and rewrite it by adding 'Person 1:' and 'Person 2:' to indicate who is speaking. Do not change the original words, only add the speaker labels and line breaks to format it beautifully."
                    ],
                    [
                        'role' => 'user',
                        'content' => $job->transcribed_text
                    ]
                ],
                'temperature' => 0.1 // Keep it low so it doesn't hallucinate
            ]);

        // 3. Fallback to normal text if API fails, otherwise use the new dialogue
        $diarizedText = $job->transcribed_text;
        if ($response->successful()) {
            $diarizedText = $response->json('choices.0.message.content');
        }

        // 4. Generate the PDF passing the NEW formatted text
        $pdf = Pdf::loadView('pdf.transcript', [
            'job' => $job,
            'diarizedText' => $diarizedText
        ]);

        $safeFilename = 'WhisperCast_Diarized_' . date('Y-m-d', strtotime($job->created_at)) . '.pdf';
        return $pdf->download($safeFilename);
    }

    public function chat(Request $request, TranscriptionJob $job)
    {
        // Security check
        if ($job->mediaFile->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $request->validate(['message' => 'required|string|max:1000']);

        // Call Groq API directly from Laravel
        $response = \Illuminate\Support\Facades\Http::withToken(env('GROQ_API_KEY'))
            ->post('https://api.groq.com/openai/v1/chat/completions', [
                'model' => 'llama-3.1-8b-instant',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => "You are an expert transcript formatting AI. I will give you a block of raw text. \nFIRST, determine if this is a monologue (one person speaking) or a dialogue (multiple people). \nRULE 1: Be highly skeptical of multiple speakers. Default to treating it as a monologue.\nRULE 2: If it is a monologue, DO NOT add 'Person 1' or 'Person 2'. Just format the text into clean, readable paragraphs.\nRULE 3: ONLY add 'Person 1:' and 'Person 2:' if there is a clear, obvious back-and-forth conversation (like an interview or Q&A). Do not change the original words."
                    ],
                    [
                        'role' => 'user',
                        'content' => $job->transcribed_text
                    ]
                ],
                'temperature' => 0.3 // Low temperature keeps it factual
            ]);

        if ($response->successful()) {
            return response()->json([
                'reply' => $response->json('choices.0.message.content')
            ]);
        }

        return response()->json(['reply' => 'Sorry, the AI is currently unavailable.'], 500);
    }
}