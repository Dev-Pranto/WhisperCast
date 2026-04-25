@extends('layouts.marketing')

@section('content')
    <div class="relative overflow-hidden bg-slate-950">
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#4f4f4f2e_1px,transparent_1px),linear-gradient(to_bottom,#4f4f4f2e_1px,transparent_1px)] bg-[size:14px_24px] [mask-image:radial-gradient(ellipse_80%_50%_at_50%_0%,#000_70%,transparent_100%)] pointer-events-none"
            aria-hidden="true"></div>

        <div class="absolute top-0 z-[-1] mt-[-20%] left-1/2 -translate-x-1/2 w-[800px] h-[400px] rounded-full bg-blue-600/20 blur-[120px] pointer-events-none"
            aria-hidden="true"></div>

        <div class="relative pt-24 pb-32 sm:pt-32 sm:pb-40 z-10">
            <div class="mx-auto max-w-7xl px-6 lg:px-8 text-center">
                <div class="mx-auto max-w-3xl">
                    <div
                        class="mb-8 inline-flex items-center rounded-full border border-blue-500/30 bg-blue-500/10 px-3 py-1 text-sm font-medium text-blue-300 backdrop-blur-sm">
                        <span class="flex h-2 w-2 rounded-full bg-blue-500 mr-2 animate-pulse"></span>
                        Powered by Llama 3.1
                    </div>
                    <h1 class="text-5xl font-extrabold tracking-tight text-white sm:text-7xl mb-8 leading-tight">
                        Turn audio into text with <span
                            class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-600 drop-shadow-sm">insane
                            speed.</span>
                    </h1>
                    <p class="mt-6 text-lg leading-8 text-slate-400 font-medium max-w-2xl mx-auto">
                        WhisperCast uses advanced AI to transcribe your podcasts, meetings, and lectures into perfect text
                        in seconds. Automatically generate smart summaries and extract actionable insights.
                    </p>
                    <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-y-4 sm:gap-y-0 sm:gap-x-6">
                        <a href="{{ route('register') }}"
                            class="w-full sm:w-auto text-center rounded-full bg-blue-600 px-8 py-4 text-base font-bold text-white shadow-[0_0_20px_rgba(37,99,235,0.3)] hover:bg-blue-500 hover:shadow-[0_0_30px_rgba(37,99,235,0.5)] transition-all duration-300 transform hover:-translate-y-1">
                            Start Transcribing
                        </a>
                        <a href="{{ route('pricing') }}"
                            class="text-base font-semibold leading-6 text-slate-300 flex items-center group transition-colors hover:text-cyan-400">
                            View Pricing <span aria-hidden="true"
                                class="ml-2 group-hover:translate-x-1 transition-transform text-cyan-500">→</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-slate-950 py-24 sm:py-32 border-t border-slate-800/50 relative overflow-hidden">
        <div class="absolute -left-40 top-40 w-96 h-96 bg-purple-600/10 rounded-full blur-[100px] pointer-events-none">
        </div>
        <div class="absolute -right-40 bottom-40 w-96 h-96 bg-blue-600/10 rounded-full blur-[100px] pointer-events-none">
        </div>

        <div class="mx-auto max-w-7xl px-6 lg:px-8 relative z-10">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="text-sm font-bold tracking-widest uppercase text-cyan-500">Work Faster</h2>
                <p class="mt-2 text-3xl font-extrabold tracking-tight text-white sm:text-4xl">Everything you need to manage
                    audio</p>
            </div>

            <div class="mx-auto mt-16 max-w-2xl sm:mt-20 lg:mt-24 lg:max-w-none">
                <dl class="grid max-w-xl grid-cols-1 gap-x-8 gap-y-8 lg:max-w-none lg:grid-cols-3">

                    <div
                        class="flex flex-col items-start bg-slate-900/50 backdrop-blur-sm p-8 rounded-2xl border border-slate-800 hover:-translate-y-2 hover:border-blue-500/50 hover:shadow-[0_0_40px_rgba(59,130,246,0.15)] transition-all duration-300 group">
                        <div
                            class="rounded-lg bg-blue-500/10 p-3 ring-1 ring-blue-500/30 mb-5 group-hover:bg-blue-500/20 transition-colors">
                            <svg class="h-6 w-6 text-blue-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z" />
                            </svg>
                        </div>
                        <dt class="text-xl font-bold text-white">Flawless Transcription</dt>
                        <dd class="mt-4 flex flex-auto flex-col text-base leading-7 text-slate-400">
                            <p class="flex-auto">Powered by OpenAI's Whisper model, capturing every word, pause, and nuance
                                with industry-leading accuracy across multiple languages.</p>
                        </dd>
                    </div>

                    <div
                        class="flex flex-col items-start bg-slate-900/50 backdrop-blur-sm p-8 rounded-2xl border border-slate-800 hover:-translate-y-2 hover:border-purple-500/50 hover:shadow-[0_0_40px_rgba(168,85,247,0.15)] transition-all duration-300 group">
                        <div
                            class="rounded-lg bg-purple-500/10 p-3 ring-1 ring-purple-500/30 mb-5 group-hover:bg-purple-500/20 transition-colors">
                            <svg class="h-6 w-6 text-purple-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456z" />
                            </svg>
                        </div>
                        <dt class="text-xl font-bold text-white">Smart Summaries</dt>
                        <dd class="mt-4 flex flex-auto flex-col text-base leading-7 text-slate-400">
                            <p class="flex-auto">Don't have time to read 10 pages? Our Groq-powered engine instantly
                                extracts key points and builds your action items.</p>
                        </dd>
                    </div>

                    <div
                        class="flex flex-col items-start bg-slate-900/50 backdrop-blur-sm p-8 rounded-2xl border border-slate-800 hover:-translate-y-2 hover:border-emerald-500/50 hover:shadow-[0_0_40px_rgba(16,185,129,0.15)] transition-all duration-300 group">
                        <div
                            class="rounded-lg bg-emerald-500/10 p-3 ring-1 ring-emerald-500/30 mb-5 group-hover:bg-emerald-500/20 transition-colors">
                            <svg class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15.59 14.37a6 6 0 01-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 006.16-12.12A14.98 14.98 0 009.631 8.41m5.96 5.96a14.926 14.926 0 01-5.841 2.58m-.119-8.54a6 6 0 00-7.381 5.84h4.8m2.581-5.84a14.927 14.927 0 00-2.58 5.84m2.699 2.7c-.103.021-.207.041-.311.06a15.09 15.09 0 01-2.448-2.448 14.9 14.9 0 01.06-.312m-2.24 2.39a4.493 4.493 0 00-1.757 4.306 4.493 4.493 0 004.306-1.758M16.5 9a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                            </svg>
                        </div>
                        <dt class="text-xl font-bold text-white">Lightning Fast API</dt>
                        <dd class="mt-4 flex flex-auto flex-col text-base leading-7 text-slate-400">
                            <p class="flex-auto">Built on a distributed microservice architecture. What takes competitors
                                hours, WhisperCast finishes before you can grab a coffee.</p>
                        </dd>
                    </div>

                </dl>
            </div>
        </div>
    </div>

    <div class="relative isolate overflow-hidden bg-slate-900 border-t border-slate-800">
        <div
            class="absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-blue-900/40 via-slate-900 to-slate-950">
        </div>

        <div
            class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-blue-600/20 rounded-full blur-[100px] pointer-events-none">
        </div>

        <div class="px-6 py-24 sm:px-6 sm:py-32 lg:px-8 relative z-10">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="text-3xl font-extrabold tracking-tight text-white sm:text-5xl mb-6">
                    Ready to stop typing?<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-400">Start
                        transcribing today.</span>
                </h2>
                <p class="mx-auto max-w-xl text-lg leading-8 text-slate-400">
                    Join early adopters who are saving hours every week. Get 10 free credits when you create your account
                    right now.
                </p>
                <div class="mt-10 flex items-center justify-center gap-x-6">
                    <a href="{{ route('register') }}"
                        class="rounded-full bg-white px-8 py-4 text-base font-bold text-slate-900 shadow-sm hover:bg-slate-200 hover:scale-105 transition-all duration-300">
                        Create your free account
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection