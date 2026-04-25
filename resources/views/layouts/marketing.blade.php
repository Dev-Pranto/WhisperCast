<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>WhisperCast - AI Audio Transcription</title>

    <script src="https://cdn.tailwindcss.com"></script>

    @vite(['resources/js/app.js'])
</head>

<body
    class="bg-slate-950 font-sans antialiased text-slate-300 selection:bg-cyan-500/30 selection:text-cyan-200 flex flex-col min-h-screen">

    <nav class="bg-slate-950/80 backdrop-blur-md border-b border-slate-800/50 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">

                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('home') }}">
                        <span
                            class="text-xl sm:text-2xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-600 tracking-tighter drop-shadow-sm">WhisperCast</span>
                    </a>
                </div>

                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}"
                        class="text-slate-400 hover:text-cyan-400 font-medium transition-colors">Home</a>
                    <a href="{{ route('pricing') }}"
                        class="text-slate-400 hover:text-cyan-400 font-medium transition-colors">Pricing</a>

                    <div class="border-l border-slate-700 h-6 mx-2"></div>

                    @auth
                        <a href="{{ route('dashboard') }}"
                            class="text-sm font-medium text-slate-300 hover:text-cyan-400 transition-colors">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}"
                            class="text-sm font-medium text-slate-400 hover:text-cyan-400 transition-colors">Log in</a>
                        <a href="{{ route('register') }}"
                            class="bg-blue-600 hover:bg-blue-500 text-white px-5 py-2.5 rounded-lg text-sm font-bold transition-all duration-300 shadow-[0_0_15px_rgba(37,99,235,0.3)]">Get
                            Started</a>
                    @endauth
                </div>

                <div class="flex items-center md:hidden">
                    <button onclick="document.getElementById('mobile-menu').classList.toggle('hidden')"
                        class="text-slate-400 hover:text-cyan-400 focus:outline-none p-2 transition-colors">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <div id="mobile-menu"
            class="hidden md:hidden border-t border-slate-800 bg-slate-900 absolute w-full shadow-2xl">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                <a href="{{ route('home') }}"
                    class="block px-3 py-2 rounded-md text-base font-medium text-slate-300 hover:bg-slate-800/50">Home</a>
                <a href="{{ route('pricing') }}"
                    class="block px-3 py-2 rounded-md text-base font-medium text-slate-300 hover:bg-slate-800/50">Pricing</a>
            </div>
            <div class="pt-4 pb-4 border-t border-slate-800 px-5 space-y-3">
                @auth
                    <a href="{{ route('dashboard') }}"
                        class="block w-full text-center bg-blue-500/10 text-cyan-400 border border-blue-500/20 px-4 py-3 rounded-lg font-medium">Dashboard</a>
                @else
                    <a href="{{ route('login') }}"
                        class="block w-full text-center text-slate-300 px-4 py-3 rounded-lg border border-slate-700">Log
                        in</a>
                    <a href="{{ route('register') }}"
                        class="block w-full text-center bg-blue-600 text-white px-4 py-3 rounded-lg font-bold">Get
                        Started</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="flex-grow">
        @yield('content')
    </main>

    <footer class="bg-slate-950 border-t border-slate-800/50 py-8 text-center mt-auto">
        <p class="text-sm text-slate-500">© {{ date('Y') }} WhisperCast AI. Built by Pranto.</p>
    </footer>

</body>

</html>