{{-- <x-app-layout>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
    .flatpickr-wrapper {
        position: relative;
        display: inline-block;
        width: 100%;
    }
    .flatpickr-input {
        padding-left: 2.5rem; /* إضافة مساحة لليسار لظهور الأيقونة بشكل صحيح */
    }
    .calendar-icon {
        position: absolute;
        left: 10px; /* ضبط الأيقونة على أقصى اليسار */
        top: 50%;
        transform: translateY(-50%); /* توسيط الأيقونة عمودياً */
        pointer-events: none; /* منع التفاعل مع الأيقونة */
        color: #6b7280; /* لون الأيقونة */
        font-size: 1.25rem; /* حجم الأيقونة */
    }
</style>

    <x-slot name="header">
        <h2 dir="rtl" class="bg-cyan-700 w-52 mx-auto px-4 py-2 rounded-lg font-semibold text-xl text-white leading-tight flex justify-center">
            معلوماتي الشخصية
        </h2>
    </x-slot>

    <div class="py-12  bg-cyan-700 rounded-lg ">
        @if (session('success'))
        <p id="success-message" class="bg-green-700 text-white text-center p-2 rounded-lg">
            {{ session('success') }}
        </p>
    @endif
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 ">

                    <form class="w-full mx-auto" dir="rtl" action="{{ route('AccountManagment.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="flex">
                            <div class="mb-5 w-1/2 ml-10">
                                <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">الإسم الشخصي</label>
                                <input type="text" name="name" id="name" value="{{ $user->name }}" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" oninput="hideErrorMessage('name-error')">
                                @error('name')
                                    <p id="name-error" class="text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-5 w-1/2">
                                <label for="user_name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">اسم المستخدم</label>
                                <input type="text" name="user_name" id="user_name" value="{{ $user->user_name }}" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" oninput="hideErrorMessage('user_name-error')">
                                @error('user_name')
                                    <p id="user_name-error" class="text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="flex">
                            <div class="mb-5 w-1/2 ml-10">
                                <label for="location" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">العنوان</label>
                                <input type="text" id="location" name="location" value="{{ $user->location }}" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" oninput="hideErrorMessage('location-error')">
                                @error('location')
                                    <p id="location-error" class="text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-5 w-1/2">
                                <label for="phone_number" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">رقم الهاتف</label>
                                <input type="text" id="phone_number" name="phone_number" value="{{ $user->phone_number }}" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" placeholder="09xxxxxxxxx" oninput="hideErrorMessage('phone_number-error')">
                                @error('phone_number')
                                    <p id="phone_number-error" class="text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="flex">
                            <div class="mb-5 w-1/2 ml-10">
                                <label for="date" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">تاريخ الميلاد</label>

                                <div class="flatpickr-wrapper">
                                    <input type="text" id="date" name="date"
                                        class="flatpickr-input shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg
                                               focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700
                                               dark:border-sky-700 dark:placeholder-gray-400 dark:text-white
                                               dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"
                                        value="{{ $user->date }}"
                                        oninput="hideErrorMessage('date-error')"
                                        >
                                    <!-- أيقونة التاريخ -->
                                    <span class="calendar-icon">&#128197;</span>
                                </div>

                                @error('date')
                                    <p id="date-error" class="text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-5 w-1/2">
                                <label for="email" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">البريد الإلكتروني</label>
                                <input type="text" name="email" id="email" value="{{ $user->email }}" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"  oninput="hideErrorMessage('email-error')">
                                @error('email')
                                    <p id="email-error" class="text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="flex">
                            <div class="mb-5 w-1/2 ml-10">
                                <label for="created_at" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">تاريخ إنشاء الحساب</label>
                                <input type="text" id="created_at" value="{{ $user->created_at->format('Y-m-d') }}" name="created_at" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" disabled>
                            </div>

                            <div class="mb-5 w-1/2">
                                <label for="updated_at" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">تاريخ تعديل الحساب</label>
                                <input type="text" id="updated_at" value="{{ $user->updated_at ? $user->updated_at->format('Y-m-d') : ''}}" name="updated_at" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" disabled>
                            </div>
                        </div>

                        <div class="flex ">
                            <div class="mb-5 w-1/2 ml-10">
                                <label for="role_name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">صلاحية المستخدم</label>
                                <input type="text" id="role_name" disabled name="role_name" value="{{ $user->role->name }}" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" >

                            </div>
                           <div class="mb-5 w-1/2 relative">
                                <label for="password" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">كلمة المرور</label>
                                <input type="password" name="password" id="password"  class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" oninput="hideErrorMessage('password-error')">
                                @error('password')
                                    <p id="password-error" class="text-red-600">{{ $message }}</p>
                                @enderror


                               <button type="button" onclick="togglePasswordVisibility()"
                                   class="absolute inset-y-12 left-0 flex items-center pl-2 text-gray-500 dark:text-gray-300">

                                   <svg id="eye-closed" class="h-5 w-8 text-gray-500  hover:text-blue-500 "  fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                   </svg>

                                    <svg id="eye-open" class="h-5 w-8 text-gray-500 hover:text-blue-500 hidden"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round">
                                      <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                      <circle cx="12" cy="12" r="3" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                         @if( $user->role->id==3)
                         <div class="flex">
                            <div class="mb-5 w-1/2 ml-10">
                                <label for="health_status" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">الحالة الصحية</label>

                                <Select  id="health_status"  name="health_status" label="Select Version" class="block mt-2 w-full rounded-md border-gray-300" onchange="health_status_changes(['health_status-error', 'disability_type-error'])">
                                    <Option value="2" disabled selected class="justify-center text-start ">اختر</Option>
                                    <Option value="0" {{  old('health_status', $user->job_sekeer->health_status) == '0' ? 'selected' : ''}}>معاق</Option>
                                    <Option value="1" {{  old('health_status', $user->job_sekeer->health_status) == '1' ? 'selected' : ''}}>سليم</Option>
                                </Select>


                                @error('health_status')
                                    <p id="health_status-error" class="text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-5 w-1/2 ">
                                <label for="disability_type" class=" block mb-2 text-sm font-medium text-gray-900 dark:text-white">نوع الاعاقة</label>
                                <input type="text" id="disability_type" name="disability_type" @if($user->job_sekeer->health_status !='0') disabled @endif value="{{ $user->job_sekeer->disability_type }}" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" oninput="hideErrorMessage('disability_type-error')">

                                @error('disability_type')
                                <p id="disability_type-error" class="text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                         @else

                        <div class="flex">

                            <div class="mb-5 w-1/2 ml-10">
                                <label for="company_domain" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">مجال الشركة</label>
                                <input type="text" id="company_domain" name="company_domain" value="{{$user->company->company_domain}}" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" oninput="hideErrorMessage('company_domain-error')">

                                @error('company_domain')
                                   <p id="company_domain-error" class="text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-5 w-1/2">
                                <label for="tax_number" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">الرقم الضريبي</label>
                                <input type="tax_number" name="tax_number" id="tax_number" value="{{ $user->company->tax_number}}" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" oninput="hideErrorMessage('tax_number-error')">

                                @error('tax_number')
                                    <p id="tax_number-error" class="text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                      <div class="flex">
                        <div class="mb-5 w-1/2 ml-10">
                            <label for="commercial_registration_number" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">رقم السجل التجاري</label>
                            <input type="commercial_registration_number" name="commercial_registration_number" id="commercial_registration_number" value="{{ $user->company->commercial_registration_number}}" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" oninput="hideErrorMessage('commercial_registration_number-error')">

                            @error('commercial_registration_number')
                                <p id="commercial_registration_number-error" class="text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-5 w-1/2">
                             <label for="company_description" class=" block mb-2 text-sm font-medium text-gray-900 dark:text-white">وصف الشركة</label>
                             <textarea id="company_description" name="company_description" rows="1" cols="1" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light">{{ $user->company->company_description}}</textarea>
                         </div>
                      </div>
                        @endif

                        <div class="flex items-center justify-center w-full">
                            <label for="dropzone-file" class="flex flex-col items-center justify-center w-full h-64 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 dark:hover:bg-gray-800 dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                    <svg class="w-60 h-20 mb-4 text-gray-500 dark:text-gray-400 pl-20" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 2 40 10" width="50" height="50">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2"/>
                                    </svg>
                                    <p class="mb-2 text-sm text-gray-500 dark:text-gray-400"><span class="font-semibold">إضغط لتحميل السيرة الذاتية</span> أو إسحب الملف وضعه هنا</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">PNG, JPG, PDF</p>
                                </div>
                                <input id="dropzone-file" type="file" name="resume" class="hidden">
                            </label>
                        </div>

                        <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 mt-4 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">تعديل</button>
                    </form>




                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        flatpickr("#date", {
            dateFormat: "Y-m-d",
        });
    </script>
    </script>

    <script>

        document.addEventListener('DOMContentLoaded', function () {

            const successMessage = document.getElementById('success-message');
            if (successMessage) {
                // إخفاء الرسالة بعد 5 ثوانٍ
                setTimeout(() => {
                    successMessage.style.display = 'none';
                }, 5000);
            }


        });

         function health_status_changes(errorIds) {

            var healthStatus = document.getElementById('health_status').value;
            var disabilityType = document.getElementById('disability_type');
            var choose = document.getElementById('disability_type');

            if (healthStatus == '1' || healthStatus == '2') {
                disabilityType.disabled = true;
                disabilityType.value="";
            } else {
                 disabilityType.disabled = false;
            }

            errorIds.forEach(function (errorId) {
                // console.log("Hiding error for")
                hideErrorMessage(errorId);

           });
        }

       function hideErrorMessage(errorId) {
        const errorElement = document.getElementById(errorId);
        if (errorElement) {
            errorElement.style.display = 'none'; // إخفاء الرسالة
        }}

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
</x-app-layout> --}}
