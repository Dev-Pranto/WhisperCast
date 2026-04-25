@extends('layouts.marketing')

@section('content')
    <div class="py-20 bg-slate-950 relative isolate overflow-hidden">

        <div class="absolute inset-0 bg-[linear-gradient(to_right,#4f4f4f2e_1px,transparent_1px),linear-gradient(to_bottom,#4f4f4f2e_1px,transparent_1px)] bg-[size:14px_24px] [mask-image:radial-gradient(ellipse_60%_50%_at_50%_50%,#000_70%,transparent_100%)] pointer-events-none"
            aria-hidden="true"></div>

        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[400px] rounded-full bg-blue-600/10 blur-[100px] pointer-events-none"
            aria-hidden="true"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">

            <h1 class="text-4xl font-extrabold text-white tracking-tight sm:text-5xl">
                Simple, <span
                    class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-600 drop-shadow-sm">transparent
                    pricing</span>
            </h1>
            <p class="mt-4 max-w-2xl text-xl text-slate-400 mx-auto">
                Pay only for the audio you process. No hidden monthly fees, no commitments.
            </p>

            <div class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">

                <div
                    class="bg-slate-900/50 backdrop-blur-sm rounded-2xl shadow-sm border border-slate-800 p-8 flex flex-col hover:-translate-y-1 hover:border-slate-700 hover:shadow-2xl transition-all duration-300">
                    <h3 class="text-xl font-semibold text-white">Starter</h3>
                    <p class="mt-4 text-slate-400 flex-grow">Perfect for testing the waters and seeing the AI in action.</p>
                    <div class="mt-6 flex justify-center items-baseline text-5xl font-extrabold text-white">
                        $0
                    </div>
                    <ul class="mt-6 space-y-4 text-sm text-slate-300 text-left">
                        <li class="flex items-center"><svg class="w-5 h-5 text-cyan-500 mr-2" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                                </path>
                            </svg> 10 Free Credits</li>
                        <li class="flex items-center"><svg class="w-5 h-5 text-cyan-500 mr-2" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                                </path>
                            </svg> Basic Fast Transcription</li>
                        <li class="flex items-center text-slate-600"><svg class="w-5 h-5 mr-2" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg> No Smart Summaries</li>
                    </ul>
                    <a href="{{ route('register') }}"
                        class="mt-8 block w-full bg-slate-800 text-slate-300 font-semibold rounded-lg py-3 hover:bg-slate-700 hover:text-white transition-colors">Start
                        Free</a>
                </div>

                <div
                    class="bg-slate-900/80 backdrop-blur-md rounded-2xl shadow-[0_0_30px_rgba(37,99,235,0.15)] border border-blue-500/50 p-8 flex flex-col relative transform md:-translate-y-4 hover:-translate-y-6 hover:shadow-[0_0_40px_rgba(37,99,235,0.25)] transition-all duration-300">
                    <div class="absolute top-0 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                        <span
                            class="bg-gradient-to-r from-cyan-500 to-blue-600 text-white text-xs font-bold uppercase tracking-wider py-1 px-4 rounded-full shadow-lg">Most
                            Popular</span>
                    </div>
                    <h3 class="text-xl font-semibold text-white">Creator Pack</h3>
                    <p class="mt-4 text-slate-400 flex-grow">For podcasters, students, and professionals.</p>
                    <div class="mt-6 flex justify-center items-baseline text-5xl font-extrabold text-white drop-shadow-md">
                        $15<span class="text-xl text-slate-500 font-medium ml-1">/pack</span>
                    </div>
                    <ul class="mt-6 space-y-4 text-sm text-slate-200 text-left">
                        <li class="flex items-center"><svg class="w-5 h-5 text-cyan-400 mr-2 drop-shadow-sm" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                                </path>
                            </svg> 100 Audio Credits</li>
                        <li class="flex items-center"><svg class="w-5 h-5 text-cyan-400 mr-2 drop-shadow-sm" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                                </path>
                            </svg> Ultra-Fast Llama 3.1 AI</li>
                        <li class="flex items-center"><svg class="w-5 h-5 text-cyan-400 mr-2 drop-shadow-sm" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                                </path>
                            </svg> Smart Summaries & Action Items</li>
                    </ul>
                    <a href="{{ route('register') }}"
                        class="mt-8 block w-full bg-blue-600 text-white font-bold rounded-lg py-3 hover:bg-blue-500 shadow-[0_0_15px_rgba(37,99,235,0.3)] hover:shadow-[0_0_25px_rgba(37,99,235,0.5)] transition-all duration-300">Buy
                        Credits</a>
                </div>

                <div
                    class="bg-slate-900/50 backdrop-blur-sm rounded-2xl shadow-sm border border-slate-800 p-8 flex flex-col hover:-translate-y-1 hover:border-slate-700 hover:shadow-2xl transition-all duration-300">
                    <h3 class="text-xl font-semibold text-white">Studio</h3>
                    <p class="mt-4 text-slate-400 flex-grow">For high-volume teams and production houses.</p>
                    <div class="mt-6 flex justify-center items-baseline text-5xl font-extrabold text-white">
                        $49<span class="text-xl text-slate-500 font-medium ml-1">/pack</span>
                    </div>
                    <ul class="mt-6 space-y-4 text-sm text-slate-300 text-left">
                        <li class="flex items-center"><svg class="w-5 h-5 text-cyan-500 mr-2" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                                </path>
                            </svg> 500 Audio Credits</li>
                        <li class="flex items-center"><svg class="w-5 h-5 text-cyan-500 mr-2" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                                </path>
                            </svg> Priority Queue Processing</li>
                        <li class="flex items-center"><svg class="w-5 h-5 text-cyan-500 mr-2" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                                </path>
                            </svg> API Access (Coming Soon)</li>
                    </ul>
                    <a href="{{ route('register') }}"
                        class="mt-8 block w-full bg-slate-800 border border-slate-700 text-white font-semibold rounded-lg py-3 hover:bg-slate-700 hover:border-slate-600 transition-colors">Buy
                        Credits</a>
                </div>

            </div>
        </div>
    </div>
@endsection