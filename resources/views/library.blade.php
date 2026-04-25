<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight tracking-tight">
            {{ __('My Transcripts') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if($jobs->count() > 0)
                <div class="space-y-6">
                    @foreach($jobs as $job)
                        @if($job->status === 'completed')
                            <div
                                class="bg-white overflow-hidden shadow-sm sm:rounded-3xl p-8 border border-gray-100 transition-all hover:shadow-md">

                                <div class="flex justify-between items-center mb-6 border-b border-gray-100 pb-4">
                                    <h4 class="text-xl font-bold text-gray-900 flex items-center">
                                        <svg class="w-6 h-6 mr-3 text-blue-500" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 19V6l12-3v13M9 19c-1.105 0-2-.895-2-2V4c0-1.105.895-2 2-2h10c1.105 0 2 .895 2 2v13c0 1.105-.895 2-2 2H9z">
                                            </path>
                                        </svg>
                                        {{ $job->mediaFile->filename }}
                                    </h4>

                                    <div class="flex items-center space-x-3">
                                        <span
                                            class="text-sm font-medium text-gray-500 bg-gray-100 px-3 py-1 rounded-full">{{ $job->created_at->format('M d, Y') }}</span>

                                        <a href="{{ route('export.pdf', $job->id) }}"
                                            class="inline-flex items-center px-4 py-1.5 bg-red-50 text-red-600 hover:bg-red-100 border border-red-100 rounded-full text-sm font-bold transition-colors shadow-sm group">
                                            <svg class="w-4 h-4 mr-1.5 group-hover:-translate-y-0.5 transition-transform"
                                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                                </path>
                                            </svg>
                                            PDF
                                        </a>
                                    </div>
                                </div>

                                <div class="mb-6">
                                    <h5 class="text-sm font-bold text-purple-600 mb-3 uppercase tracking-wider flex items-center">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                        </svg>
                                        AI Summary
                                    </h5>
                                    <div class="p-5 bg-purple-50 rounded-2xl border border-purple-100">
                                        <p class="text-gray-800 whitespace-pre-wrap text-base">{{ $job->summary }}</p>
                                    </div>
                                </div>

                                <details class="group">
                                    <summary
                                        class="text-sm text-blue-600 cursor-pointer font-bold hover:text-blue-800 transition-colors list-none flex items-center select-none">
                                        <svg class="w-5 h-5 mr-1 transform group-open:rotate-90 transition-transform" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                                            </path>
                                        </svg>
                                        View Full Transcript
                                    </summary>

                                    <div class="mt-4 relative">
                                        <button
                                            onclick="navigator.clipboard.writeText(`{{ addslashes($job->transcribed_text) }}`); this.innerText='Copied!'; setTimeout(() => this.innerText='Copy Text', 2000);"
                                            class="absolute top-3 right-3 bg-white border border-gray-200 text-gray-700 hover:bg-gray-50 hover:text-blue-600 rounded-lg shadow-sm px-4 py-2 text-xs font-bold transition-all z-10">
                                            Copy Text
                                        </button>

                                        <div
                                            class="p-6 bg-gray-50 rounded-2xl border border-gray-200 text-base text-gray-700 whitespace-pre-wrap h-64 overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-track]:bg-transparent [&::-webkit-scrollbar-thumb]:bg-gray-300 [&::-webkit-scrollbar-thumb]:rounded-full">
                                            {{ $job->transcribed_text }}
                                        </div>
                                    </div>
                                </details>
                                <div class="mt-6 border-t border-gray-100 pt-6">
                                    <h5 class="text-sm font-bold text-blue-600 mb-4 flex items-center">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z">
                                            </path>
                                        </svg>
                                        Ask AI about this audio
                                    </h5>

                                    <div id="chat-history-{{ $job->id }}"
                                        class="space-y-3 mb-4 max-h-60 overflow-y-auto hidden [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-track]:bg-transparent [&::-webkit-scrollbar-thumb]:bg-gray-200 [&::-webkit-scrollbar-thumb]:rounded-full pr-2">
                                    </div>

                                    <form onsubmit="sendChatMessage(event, {{ $job->id }})" class="relative flex items-center">
                                        <input type="text" id="chat-input-{{ $job->id }}" required
                                            placeholder="e.g. What were the key action items?"
                                            class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-full focus:ring-blue-500 focus:border-blue-500 block pl-5 pr-12 py-3 transition-colors shadow-sm">
                                        <button type="submit" id="chat-btn-{{ $job->id }}"
                                            class="absolute right-2 p-2 bg-blue-600 text-white rounded-full hover:bg-blue-700 transition-colors shadow-sm disabled:opacity-50">
                                            <svg class="w-4 h-4 translate-x-px translate-y-px" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @else
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-3xl p-16 text-center border border-gray-100">
                    <div class="mx-auto w-24 h-24 bg-blue-50 rounded-full flex items-center justify-center mb-6">
                        <svg class="h-12 w-12 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                            </path>
                        </svg>
                    </div>
                    <h3 class="mt-2 text-xl font-bold text-gray-900">No transcripts yet</h3>
                    <p class="mt-2 text-base text-gray-500 max-w-sm mx-auto">Get started by uploading an audio file in your
                        dashboard to see the AI magic.</p>
                    <div class="mt-8">
                        <a href="{{ route('dashboard') }}"
                            class="inline-flex items-center px-6 py-3 border border-transparent shadow-md text-base font-bold rounded-full text-white bg-blue-600 hover:bg-blue-500 transition-all transform hover:-translate-y-1">
                            Go to Dashboard
                        </a>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>

<script>
    async function sendChatMessage(event, jobId) {
        event.preventDefault();

        const inputField = document.getElementById(`chat-input-${jobId}`);
        const chatHistory = document.getElementById(`chat-history-${jobId}`);
        const submitBtn = document.getElementById(`chat-btn-${jobId}`);
        const message = inputField.value.trim();

        if (!message) return;

        // Show chat history if it was hidden
        chatHistory.classList.remove('hidden');

        // 1. Add User Message to UI
        chatHistory.innerHTML += `
                <div class="flex justify-end">
                    <div class="bg-blue-600 text-white text-sm rounded-2xl rounded-tr-sm px-4 py-2 max-w-[85%] shadow-sm">
                        ${message}
                    </div>
                </div>
            `;

        inputField.value = '';
        submitBtn.disabled = true;

        // 2. Add temporary "Thinking..." bubble
        const loadingId = 'loading-' + Date.now();
        chatHistory.innerHTML += `
                <div id="${loadingId}" class="flex justify-start">
                    <div class="bg-gray-100 text-gray-500 text-sm rounded-2xl rounded-tl-sm px-4 py-2 flex items-center space-x-1">
                        <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce"></div>
                        <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
                        <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.4s"></div>
                    </div>
                </div>
            `;
        chatHistory.scrollTop = chatHistory.scrollHeight;

        try {
            // 3. Send to Laravel Backend
            const response = await fetch(`/chat/${jobId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ message: message })
            });

            const data = await response.json();

            // 4. Remove loading bubble and add AI Response
            document.getElementById(loadingId).remove();

            chatHistory.innerHTML += `
                    <div class="flex justify-start">
                        <div class="bg-gray-100 border border-gray-200 text-gray-800 text-sm rounded-2xl rounded-tl-sm px-4 py-3 max-w-[90%] whitespace-pre-wrap shadow-sm leading-relaxed">
                            ${data.reply}
                        </div>
                    </div>
                `;
        } catch (error) {
            document.getElementById(loadingId).remove();
            chatHistory.innerHTML += `<div class="text-red-500 text-xs text-center">Error connecting to AI. Please try again.</div>`;
        }

        submitBtn.disabled = false;
        chatHistory.scrollTop = chatHistory.scrollHeight;
    }
</script>