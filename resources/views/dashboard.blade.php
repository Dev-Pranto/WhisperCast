<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight tracking-tight">
                {{ __('Workspace') }}
            </h2>

            <div
                class="flex items-center space-x-2 bg-blue-50 px-4 py-2 rounded-full border border-blue-100 shadow-sm transition-all hover:bg-blue-100">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
                <span class="text-sm font-bold text-blue-800">{{ auth()->user()->credits }} Credits Remaining</span>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-8">

            @if (session('status'))
                <div
                    class="p-4 text-sm text-green-800 rounded-xl bg-green-50 border border-green-200 flex items-center shadow-sm">
                    <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 text-sm text-red-800 rounded-xl bg-red-50 border border-red-200 shadow-sm">
                    <div class="flex items-center mb-2 font-bold">
                        <svg class="w-5 h-5 mr-2 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Please fix the following errors:
                    </div>
                    <ul class="list-disc list-inside text-red-700 pl-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-3xl p-8 border border-gray-100">
                <div class="mb-6 text-center">
                    <h3 class="text-xl font-bold text-gray-900">Upload Audio</h3>
                    <p class="text-sm text-gray-500 mt-1">Supported formats: MP3, WAV, M4A (Max: 50MB)</p>
                </div>

                <form action="/upload" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="flex items-center justify-center w-full">
                        <label for="dropzone-file"
                            class="flex flex-col items-center justify-center w-full h-64 border-2 border-gray-200 border-dashed rounded-2xl cursor-pointer bg-gray-50 hover:bg-blue-50/50 hover:border-blue-400 transition-all duration-300 group">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                <div
                                    class="p-4 rounded-full bg-white shadow-sm mb-4 group-hover:scale-110 group-hover:shadow-md transition-all duration-300">
                                    <svg class="w-8 h-8 text-blue-500" fill="none" viewBox="0 0 20 16">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2" />
                                    </svg>
                                </div>
                                <p class="mb-2 text-sm text-gray-600"><span class="font-semibold text-blue-600">Click to
                                        upload</span>
                                    or drag and drop</p>
                            </div>
                            <input id="dropzone-file" type="file" name="audio_file" class="hidden"
                                accept=".mp3, .wav, .m4a" required onchange="this.form.submit()" />
                        </label>
                    </div>
                </form>

                <div id="progress-container" class="hidden mt-8">
                    <div class="flex justify-between mb-2">
                        <span id="progress-text" class="text-sm font-bold text-blue-600 tracking-wide animate-pulse">AI
                            is processing...</span>
                        <span id="progress-percentage" class="text-sm font-bold text-blue-600">0%</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-3 border border-gray-200 overflow-hidden">
                        <div id="progress-bar"
                            class="bg-blue-600 h-full rounded-full transition-all duration-500 relative"
                            style="width: 0%">
                            <div class="absolute top-0 left-0 right-0 bottom-0 bg-white/20 rounded-full"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="summary-container"
                class="hidden bg-gradient-to-br from-purple-50 to-white shadow-sm sm:rounded-3xl p-8 border border-purple-100 transition-all duration-500">
                <h3 class="text-xl font-bold mb-6 text-purple-900 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                    Smart AI Summary
                </h3>
                <div class="p-6 bg-white rounded-2xl border border-purple-50 shadow-sm">
                    <p id="summary-text" class="text-gray-800 whitespace-pre-wrap leading-relaxed text-base"></p>
                </div>
            </div>

            <div id="result-container"
                class="hidden bg-white shadow-sm sm:rounded-3xl p-8 border border-gray-100 transition-all duration-500">
                <h3 class="text-xl font-bold mb-6 text-gray-900 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                    Full Transcription
                </h3>
                <div
                    class="p-6 bg-gray-50 rounded-2xl border border-gray-200 h-72 overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-track]:bg-transparent [&::-webkit-scrollbar-thumb]:bg-gray-300 [&::-webkit-scrollbar-thumb]:rounded-full">
                    <p id="transcription-text" class="text-gray-700 whitespace-pre-wrap leading-relaxed text-base"></p>
                </div>
            </div>

            <div id="error-container" class="hidden bg-red-50 shadow-sm sm:rounded-3xl p-8 border border-red-100">
                <h3 class="text-lg font-bold mb-2 text-red-800 flex items-center">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                        </path>
                    </svg>
                    Transcription Failed
                </h3>
                <p class="text-red-600">The background worker encountered an error. Please check your queue terminal
                    for details or try uploading the file again.</p>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Get the current user's ID
            const userId = {{ auth()->id() }};

            // 1. Fetch data once on page load to see if anything is currently processing
            fetchLatestJob();

            // 2. The Magic: Listen to Reverb WebSockets in Real-Time!
            if (window.Echo) {
                window.Echo.private(`user.${userId}`)
                    .listen('TranscriptionCompleted', (e) => {
                        console.log("⚡ Real-Time Reverb Event Received!", e);
                        // The AI finished! Fetch the final text immediately without waiting.
                        fetchLatestJob();
                    });
            } else {
                console.warn("Echo is not loaded. Is 'npm run dev' running?");
            }

            // 3. The UI Update Function
            function fetchLatestJob() {
                fetch('/latest-job')
                    .then(response => response.json())
                    .then(data => {
                        if (!data) return;

                        const container = document.getElementById('progress-container');
                        const summaryContainer = document.getElementById('summary-container');
                        const resultContainer = document.getElementById('result-container');
                        const errorContainer = document.getElementById('error-container');

                        if (data.status === 'pending' || data.status === 'processing') {
                            container.classList.remove('hidden');
                            summaryContainer.classList.add('hidden');
                            resultContainer.classList.add('hidden');
                            errorContainer.classList.add('hidden');

                            document.getElementById('progress-bar').style.width = data.progress_percentage + '%';
                            document.getElementById('progress-percentage').innerText = data.progress_percentage + '%';
                            document.getElementById('progress-text').innerText = data.status === 'pending' ? 'Waiting in queue...' : 'AI is processing your audio...';

                            // Notice: We NO LONGER have setTimeout() here! 
                            // We just wait silently for the WebSocket to tell us it's done.
                        }
                        else if (data.status === 'completed') {
                            container.classList.add('hidden');
                            errorContainer.classList.add('hidden');

                            summaryContainer.classList.remove('hidden');
                            resultContainer.classList.remove('hidden');

                            document.getElementById('summary-text').innerText = data.summary;
                            document.getElementById('transcription-text').innerText = data.transcribed_text;
                        }
                        else if (data.status === 'failed') {
                            container.classList.add('hidden');
                            summaryContainer.classList.add('hidden');
                            resultContainer.classList.add('hidden');
                            errorContainer.classList.remove('hidden');
                        }
                    })
                    .catch(error => console.error('Error fetching job status:', error));
            }
        });
    </script>
</x-app-layout>