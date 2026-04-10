@extends('layouts.app')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center px-4 py-12">

    <div class="w-full max-w-sm">
        <div class="bg-white rounded-2xl shadow-soft-lg p-7 sm:p-8 border border-kinder-brown-100/60">

            <div class="text-center mb-7">
                <a href="{{ route('home') }}" class="inline-block mb-3">
                    <x-kinder-logo size="lg" />
                </a>
                <p class="text-kinder-brown-400 text-sm">Bine ai revenit! Autentifică-te pentru a continua.</p>
            </div>

            @if ($errors->any())
                <div class="mb-5 bg-red-50 border border-red-200 rounded-xl p-3.5">
                    <div class="flex items-center gap-2 mb-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-red-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-red-700 text-xs font-semibold">Ceva nu a mers bine.</span>
                    </div>
                    <ul class="list-disc list-inside text-red-600 text-xs space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-semibold text-kinder-brown-600 uppercase tracking-wider mb-1.5">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="email@exemplu.com" class="input-field !text-sm @error('email') !border-red-400 @enderror" />
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-kinder-brown-600 uppercase tracking-wider mb-1.5">Parola</label>
                    <input type="password" id="password" name="password" required autocomplete="current-password" placeholder="Introdu parola" class="input-field !text-sm @error('password') !border-red-400 @enderror" />
                </div>

                <div class="flex items-center">
                    <label class="flex items-center gap-2 cursor-pointer group">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }} class="w-3.5 h-3.5 rounded border-kinder-brown-200 text-kinder-500 focus:ring-kinder-400/30 focus:ring-offset-0 cursor-pointer" />
                        <span class="text-xs text-kinder-brown-500 group-hover:text-kinder-brown-700 transition-colors">Ține-mă minte</span>
                    </label>
                </div>

                <button type="submit" class="btn-primary w-full text-center justify-center text-sm">
                    Autentificare
                </button>
            </form>

            <div class="mt-5 text-center">
                <p class="text-xs text-kinder-brown-400">
                    Nu ai cont?
                    <a href="{{ route('register') }}" class="font-semibold text-kinder-500 hover:text-kinder-600 transition-colors">Creează unul aici</a>
                </p>
            </div>
        </div>

        <p class="text-center text-[11px] text-kinder-brown-300 mt-5">Aducem bucurie copiilor din toată Moldova</p>
    </div>
</div>
@endsection
