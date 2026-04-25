<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Buy Credits') }}
            </h2>
            <div class="flex items-center space-x-2 bg-blue-50 px-4 py-2 rounded-full border border-blue-100">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
                <span class="text-sm font-bold text-blue-800">{{ auth()->user()->credits }} Credits Remaining</span>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div class="p-4 text-sm text-green-800 rounded-lg bg-green-50 border border-green-200 shadow-sm">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8 border border-gray-100">
                <div class="text-center mb-8">
                    <h3 class="text-2xl font-bold text-gray-900">Upgrade Your Plan</h3>
                    <p class="text-gray-500 mt-2">Running low on credits? Top up instantly. (Demo Mode)</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                    <div class="border border-gray-200 rounded-xl p-6 hover:shadow-lg transition-shadow relative">
                        <span
                            class="absolute top-0 right-0 bg-blue-500 text-white text-xs font-bold px-3 py-1 rounded-bl-lg rounded-tr-xl">Popular</span>
                        <h4 class="text-xl font-bold text-gray-900">Creator Pack</h4>
                        <div class="mt-4 flex items-baseline text-4xl font-extrabold text-gray-900">
                            $15
                        </div>
                        <p class="mt-2 text-sm text-gray-500">Adds 100 audio credits to your account.</p>

                        <form action="{{ route('billing.process') }}" method="POST" class="mt-6">
                            @csrf
                            <input type="hidden" name="credits" value="100">
                            <button type="submit"
                                onclick="return confirm('In a real app, this would open Stripe. Click OK to simulate a successful $15 payment.');"
                                class="w-full bg-blue-600 text-white font-semibold rounded-lg py-2 hover:bg-blue-700 transition-colors">
                                Buy 100 Credits (Demo)
                            </button>
                        </form>
                    </div>

                    <div class="border border-gray-200 rounded-xl p-6 hover:shadow-lg transition-shadow">
                        <h4 class="text-xl font-bold text-gray-900">Studio Pack</h4>
                        <div class="mt-4 flex items-baseline text-4xl font-extrabold text-gray-900">
                            $49
                        </div>
                        <p class="mt-2 text-sm text-gray-500">Adds 500 audio credits to your account.</p>

                        <form action="{{ route('billing.process') }}" method="POST" class="mt-6">
                            @csrf
                            <input type="hidden" name="credits" value="500">
                            <button type="submit"
                                onclick="return confirm('In a real app, this would open Stripe. Click OK to simulate a successful $49 payment.');"
                                class="w-full bg-gray-900 text-white font-semibold rounded-lg py-2 hover:bg-black transition-colors">
                                Buy 500 Credits (Demo)
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>