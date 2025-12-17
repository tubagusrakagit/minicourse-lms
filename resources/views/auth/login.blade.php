<x-guest-layout>
    <div class="flex flex-col md:flex-row h-screen w-full overflow-hidden">
        
        <div class="hidden md:flex w-full md:w-1/2 bg-blue-600 text-white flex-col justify-center items-center p-12 relative">
            <div class="absolute inset-0 opacity-10 pattern-grid-lg"></div> 

            <div class="relative z-10 text-center space-y-6">
                <div class="flex flex-col items-center justify-center">
                    <svg class="w-20 h-20 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                    <h1 class="text-4xl font-bold tracking-wider font-figtree">MINICOURSE</h1>
                </div>

                <div class="mt-8">
                    <h2 class="text-2xl font-semibold">Welcome Back, Learner!</h2>
                    <p class="text-blue-100 mt-2">Continue your learning journey exactly where you left off.</p>
                </div>
            </div>
        </div>

        <div class="w-full md:w-1/2 bg-white flex flex-col justify-center items-center p-8 md:p-12 overflow-y-auto">
            
            <div class="w-full max-w-md space-y-8">
                <div class="md:hidden text-center mb-8">
                    <h2 class="text-2xl font-bold text-blue-600">MINICOURSE</h2>
                    <p class="text-gray-500">Sign in to your account</p>
                </div>

                <div class="text-left">
                    <h2 class="text-3xl font-bold text-gray-900 hidden md:block">Log In</h2>
                    <p class="text-gray-500 mt-2 hidden md:block">Enter your details to access your courses.</p>
                </div>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <div>
                        <x-input-label for="email" :value="__('Email')" class="text-gray-700 font-medium" />
                        <x-text-input id="email" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-blue-600 focus:ring-blue-600 p-3" 
                                      type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="name@example.com" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="password" :value="__('Password')" class="text-gray-700 font-medium" />
                        <x-text-input id="password" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-blue-600 focus:ring-blue-600 p-3" 
                                      type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-between">
                        <label for="remember_me" class="inline-flex items-center">
                            <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-600" name="remember">
                            <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a class="underline text-sm text-blue-600 hover:text-blue-800 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500" href="{{ route('password.request') }}">
                                {{ __('Forgot password?') }}
                            </a>
                        @endif
                    </div>

                    <div>
                        <x-primary-button class="w-full justify-center py-3 bg-blue-600 hover:bg-blue-700 rounded-lg text-lg">
                            {{ __('Log in') }}
                        </x-primary-button>
                    </div>
                    
                    <div class="text-center mt-4">
                        <span class="text-sm text-gray-600">Don't have an account? </span>
                        <a href="{{ route('register') }}" class="text-sm text-blue-600 hover:text-blue-800 font-semibold underline">
                            Register for free
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>