<x-guest-layout>

<style>
    body {
        background: linear-gradient(to bottom right, #0d6efd, #3b8dff);
        font-family: 'Inter', sans-serif;
    }

    .login-card {
        background: #ffffff;
        padding: 30px;
        border-radius: 14px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        width: 100%;
        max-width: 380px;
        margin: 50px auto;
    }

    .login-title {
        font-size: 24px;
        font-weight: 700;
        color: #0d6efd;
        text-align: center;
        margin-bottom: 20px;
    }

    .btn-blue {
        background: #0d6efd;
        color: white;
        padding: 10px 15px;
        border-radius: 8px;
        font-weight: 600;
        transition: 0.2s;
    }

    .btn-blue:hover {
        background: #0b5ed7;
    }

    .small-text-blue:hover {
        color: #0d6efd;
    }
</style>

<div class="login-card">

    <div class="login-title">Login</div>

    <!-- Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div>
            <x-input-label class="text-sm text-gray-700" for="email" :value="__('Email')" />
            <x-text-input id="email"
                class="block mt-1 w-full border-gray-300 rounded-lg"
                type="email" name="email"
                :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label class="text-sm text-gray-700" for="password" :value="__('Password')" />
            <x-text-input id="password"
                class="block mt-1 w-full border-gray-300 rounded-lg"
                type="password" name="password"
                required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox"
                    class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                    name="remember">
                <span class="ms-2 text-sm text-gray-600">
                    {{ __('Remember me') }}
                </span>
            </label>
        </div>

        <!-- Buttons -->
        <div class="flex items-center justify-between mt-4">

            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-blue-600 small-text-blue"
                   href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <button class="btn-blue">
                {{ __('Log in') }}
            </button>
        </div>
    </form>
</div>

</x-guest-layout>
