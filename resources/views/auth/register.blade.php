<x-guest-layout>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        .flatpickr-wrapper {
            position: relative;
            display: inline-block;
            width: 100%;
        }

        .flatpickr-input {
            padding-left: 2.5rem;
            /* إضافة مساحة لليسار لظهور الأيقونة بشكل صحيح */
        }

        .calendar-icon {
            position: absolute;
            left: 10px;
            /* ضبط الأيقونة على أقصى اليسار */
            top: 60%;
            transform: translateY(-50%);
            /* توسيط الأيقونة عمودياً */
            pointer-events: none;
            /* منع التفاعل مع الأيقونة */
            color: #6b7280;
            /* لون الأيقونة */
            font-size: 1.25rem;
            /* حجم الأيقونة */
        }
    </style>

    <div>
        @if (session('success'))
            <p class="bg-green-700 text-white text-center p-2 rounded-lg">
                {{ session('success') }}
            </p>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div dir="rtl">
                <x-input-label for="name" :value="__('الإسم الشخصي')" />
                <x-text-input id="name" class="block mt-2 w-full" type="text" name="name" :value="old('name')"
                    autofocus autocomplete="name" placeholder="أدخل إسمك الشخصي"
                    oninput="hideErrorMessage('name-error')" />
                @error('name')
                    <p id="name-error" class="text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- User Name -->
            <div class="mt-4" dir="rtl">
                <x-input-label for="user_name" :value="__('إسم المستخدم')" />
                <x-text-input id="user_name" class="block mt-2 w-full" type="text" name="user_name" :value="old('user_name')"
                    autocomplete="username" placeholder="أدخل إسم المستخدم الخاص بك"
                    oninput="hideErrorMessage('user_name-error')" />
                @error('user_name')
                    <p id="user_name-error" class="text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email Address -->
            <div class="mt-4" dir="rtl">
                <x-input-label for="email" :value="__('البريد الإلكتروني')" />
                <x-text-input id="email" class="block mt-2 w-full" type="text" name="email" :value="old('email')"
                    autocomplete="username" placeholder="أدخل البريد الإلكتروني"
                    oninput="hideErrorMessage('email-error')" />
                @error('email')
                    <p id="email-error" class="text-red-600">{{ $message }}</p>
                @enderror
            </div>

                <!-- Password -->
                <div class="mt-4" dir="rtl">
                    <x-input-label for="password" :value="__('كلمة المرور')" />

                    <x-text-input id="password" class="block mt-2 w-full relative " type="password" name="password"
                        autocomplete="new-password" placeholder="أدخل كلمة المرور"
                        oninput="hideErrorMessage('password-error')" />

                    @error('password')
                        <p id="password-error" class="text-red-600">{{ $message }}</p>
                    @enderror

                <button type="button" onclick="togglePasswordVisibility('password')"
                   class="absolute inset-y-5 py-1 left-96 translate-x-44 flex items-center pl-4 text-gray-500 dark:text-gray-300 ">

                  <svg id="eye-closed-password" class="h-5 w-8 text-gray-500 hover:text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                     d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                  </svg>

                  <svg id="eye-open-password" class="h-5 w-8 text-gray-500 hover:text-blue-500 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                     <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                     <circle cx="12" cy="12" r="3" />
                  </svg>
                </button>

                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Confirm Password -->
                <div class="mt-4" dir="rtl">
                    <x-input-label for="password_confirmation" :value="__('تأكيد كلمة المرور')" />

                    <x-text-input id="password_confirmation" class="block mt-2 w-full relative" type="password"
                        name="password_confirmation" autocomplete="new-password" placeholder="إعادة إدخال كلمة المرور" />

                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />


                        <button type="button" onclick="togglePasswordVisibility('password_confirmation')"
                        class="absolute inset-y-0 left-96 translate-x-36 ml-1 translate-y-20 flex items-center pl-4 py-1 text-gray-500 dark:text-gray-300 ">
                        <svg id="eye-closed-password_confirmation" class="h-5 w-8 text-gray-500 hover:text-blue-500 " fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                        </svg>
                        <svg id="eye-open-password_confirmation" class="h-5 w-8 text-gray-500 hover:text-blue-500 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                    </button>



                </div>

            <!--location-->
            <div class="mt-4" dir="rtl">
                <x-input-label for="location" :value="__('الموقع أو العنوان')" />
                <x-text-input id="location" class="block mt-2  w-full" type="text" name="location"
                    :value="old('location')" autocomplete="location" placeholder="أدخل مكان إقامتك"
                    oninput="hideErrorMessage('location-error')" />
                @error('location')
                    <p id="location-error" class="text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!--date-->
            <div class="mt-4" dir="rtl">
                <x-input-label for="date" :value="__('تاريخ الميلاد')" />

                <div class="flatpickr-wrapper">
                    <x-text-input id="date" class="flatpickr-input block mt-2 w-full  " type="text"
                        name="date" :value="old('date')" autocomplete="date" placeholder="أدخل تاريخ ميلادك"
                        oninput="hideErrorMessage('date-error')" />
                    <span class="calendar-icon">&#128197;</span>
                </div>

                @error('date')
                    <p id="date-error" class="text-red-600">{{ $message }}</p>
                @enderror
            </div>


            <div class="mt-4" dir="rtl">
                <x-input-label for="role_id" :value="__('نوع المستخدم')" />

                <Select id='role_id' name="role_id" label="Select Version"
                    class="block mt-2 w-full rounded-md border-gray-300" oninput="hideErrorMessage('role_id-error')">
                    <Option disabled selected class="justify-center text-start ">اختر</Option>
                    <Option value="3" {{ old('role_id') == '3' ? 'selected' : '' }}>باحث عن عمل</Option>
                    <Option value="4" {{ old('role_id') == '4' ? 'selected' : '' }}>شركة</Option>
                </Select>

                @error('role_id')
                    <p id="role_id-error" class="text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <style>
                input[type="date"] {
                    direction: rtl;
                    /* Ensure the input text aligns to the right */
                }

                input[type="date"]::-webkit-calendar-picker-indicator {
                    position: absolute;
                    right: 38%;
                    /* Align the calendar icon to the right */
                }
            </style>


            <div class="flex items-center justify-end mt-4">
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                    href="{{ route('login') }}">
                    {{ __('مسجل بالفعل؟') }}
                </a>

                <x-primary-button class="ms-4">
                    {{ __('تسجيل') }}
                </x-primary-button>
            </div>


    </div>

    </form>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        flatpickr("#date", {
            dateFormat: "Y-m-d",
        });

        function togglePasswordVisibility(passwordId) {
            const passwordInput = document.getElementById(passwordId);
            const eyeIconOpen = document.getElementById(`eye-open-${passwordId}`);
            const eyeIconClosed = document.getElementById(`eye-closed-${passwordId}`);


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

    //     function togglePasswordVisibility(inputId) {
    //     var passwordField = document.getElementById(inputId);
    //     var eyeClosed = document.getElementById('eye-closed-' + inputId);
    //     var eyeOpen = document.getElementById('eye-open-' + inputId);

    //     // Toggle the input type between password and text
    //     if (passwordField.type === "password") {
    //         passwordField.type = "text";
    //         // Toggle the visibility of the eye icons
    //         eyeClosed.classList.add("hidden");
    //         eyeOpen.classList.remove("hidden");
    //     } else {
    //         passwordField.type = "password";
    //         // Toggle the visibility of the eye icons
    //         eyeClosed.classList.remove("hidden");
    //         eyeOpen.classList.add("hidden");
    //     }
    // }

        function hideErrorMessage(errorId) {
            const errorElement = document.getElementById(errorId);
            if (errorElement) {
                errorElement.style.display = 'none'; // إخفاء الرسالة
            }
        }
    </script>

</x-guest-layout>
