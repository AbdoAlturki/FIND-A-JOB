

<x-guest-layout>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />


    <div class=" w-full h-24 flex justify-center items-center">
        <!-- الصورة -->
        <img src="{{ asset('assets/img/logo.ico') }}" alt="Logo" class="max-w-full max-h-full" >
        {{-- <!-- النص بجانب الصورة -->
        <h6 class="">FIND JOB</h6> --}}
    </div>


    @if (session('error'))
    <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-800 rounded-lg">
        {{session()->get('error')}}
    </div>
@endif

    <form method="POST"  dir="rtl" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('البريد الالكتروني')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4 ">
            <x-input-label for="password" :value="__('كلمة المرور')" />

            <x-text-input id="password" class="block mt-1 w-full "
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />

                <button type="button" onclick="togglePasswordVisibility('password_confirmation')"
                class="absolute inset-y-0 left-96 translate-x-40 translate-y-24 flex items-center pl-4 pb-3 text-gray-500 dark:text-gray-300 ">

                  <svg id="eye-closed" class="h-5 w-8 text-gray-500  hover:text-blue-500 "  fill="none" viewBox="0 0 24 24" stroke="currentColor">
                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                  </svg>

                   <svg id="eye-open" class="h-5 w-8 text-gray-500 hover:text-blue-500 hidden"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round">
                     <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                     <circle cx="12" cy="12" r="3" />
                   </svg>
               </button>

        </div>

        <!-- Remember Me -->
        {{-- <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div> --}}

        <div class="flex items-center justify-between mt-4 " dir="rtl">
            <x-primary-button  class="" dir="rtl">
                {{ __('تسجيل الدخول') }}
            </x-primary-button>


            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('هل نسيت كلمة المرور؟') }}
                </a>
            @endif


        </div>
    </form>

<script>

     function togglePasswordVisibility() {
          const passwordInput = document.getElementById('password');
          const eyeIconOpen = document.getElementById('eye-open');
          const eyeIconClosed = document.getElementById('eye-closed');


          if (passwordInput.type === 'password') {
             passwordInput.type = 'text';

             // إظهار أيقونة العين المفتوحة وإخفاء المغلقة
             eyeIconOpen.classList.remove('hidden');
             eyeIconClosed.classList.add('hidden');
          } else {

             passwordInput.type = 'password';

             // إظهار أيقونة العين المغلقة وإخفاء المفتوحة
             eyeIconOpen.classList.add('hidden');
             eyeIconClosed.classList.remove('hidden');
    }
}
    </script>
</x-guest-layout>
