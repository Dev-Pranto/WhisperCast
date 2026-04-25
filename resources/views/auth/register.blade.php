<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>WhisperCast - Portal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="bg-gray-50 flex items-center justify-center min-h-screen font-sans antialiased selection:bg-blue-500 selection:text-white">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">

        <div class="bg-blue-600 p-8 text-center">
            <h1 class="text-3xl font-bold text-white tracking-tight">WhisperCast</h1>
            <p class="text-blue-100 mt-2 text-sm">AI-Powered Audio Transcription</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 text-red-700 p-4 text-sm border-b border-red-100">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="p-8">
            <div class="flex bg-gray-100 rounded-lg p-1 mb-8">
                <button id="btn-login" onclick="switchTab('login')"
                    class="flex-1 py-2 text-sm font-medium rounded-md bg-white shadow text-gray-900 transition-all">Sign
                    In</button>
                <button id="btn-register" onclick="switchTab('register')"
                    class="flex-1 py-2 text-sm font-medium rounded-md text-gray-500 hover:text-gray-900 transition-all">Create
                    Account</button>
            </div>

            <form id="form-login" method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email Address</label>
                    <input type="email" name="email" required
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Password</label>
                    <input type="password" name="password" required
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                </div>
                <div class="flex items-center justify-between">
                    <label class="flex items-center">
                        <input type="checkbox" name="remember"
                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-600">Remember me</span>
                    </label>
                </div>
                <button type="submit"
                    class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    Log In
                </button>
            </form>

            <form id="form-register" method="POST" action="{{ route('register') }}" class="space-y-5 hidden">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700">Full Name</label>
                    <input type="text" name="name" required
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email Address</label>
                    <input type="email" name="email" required
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Password</label>
                    <input type="password" name="password" required
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Confirm Password</label>
                    <input type="password" name="password_confirmation" required
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                </div>
                <button type="submit"
                    class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-gray-900 hover:bg-black focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900 transition-colors">
                    Create Account
                </button>
            </form>

        </div>
    </div>

    <script>
        function switchTab(tab) {
            const formLogin = document.getElementById('form-login');
            const formRegister = document.getElementById('form-register');
            const btnLogin = document.getElementById('btn-login');
            const btnRegister = document.getElementById('btn-register');

            if (tab === 'login') {
                formLogin.classList.remove('hidden');
                formRegister.classList.add('hidden');

                btnLogin.classList.add('bg-white', 'shadow', 'text-gray-900');
                btnLogin.classList.remove('text-gray-500');

                btnRegister.classList.remove('bg-white', 'shadow', 'text-gray-900');
                btnRegister.classList.add('text-gray-500');
            } else {
                formRegister.classList.remove('hidden');
                formLogin.classList.add('hidden');

                btnRegister.classList.add('bg-white', 'shadow', 'text-gray-900');
                btnRegister.classList.remove('text-gray-500');

                btnLogin.classList.remove('bg-white', 'shadow', 'text-gray-900');
                btnLogin.classList.add('text-gray-500');
            }
        }

        // If Laravel returns a registration error, automatically open the Register tab
        @if(old('name') || $errors->has('name'))
            switchTab('register');
        @endif
    </script>
</body>

</html>