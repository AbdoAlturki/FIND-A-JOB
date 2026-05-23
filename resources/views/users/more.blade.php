{{--

<x-app-layout>
    <x-slot name="header">
        <h2 dir="rtl" class="bg-cyan-700 w-52 mx-auto px-4 py-2 rounded-lg font-semibold text-xl text-white leading-tight flex justify-center">
            معلومات عن الحساب
        </h2>
    </x-slot>

  <div class="py-12  bg-cyan-700 rounded-lg ">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-8">
            <div class="p-6 text-gray-900 w-full mx-auto " dir="rtl">

                <div class="flex">
                 <div class="mb-5 w-1/2 ml-10">
                    <label for="date" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">تاريخ الميلاد</label>
                    <input type="text" dir="rtl" id="date" value="{{$user->date}}" disabled name="date" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500  w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light">
                 </div>


                    <div class="mb-5 w-1/2 ">
                        <label for="role_name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">صلاحية المستخدم</label>
                        <input type="text" id="role_name" disabled name="role_name" value="{{ $user->role->name }}" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" >

                    </div>

                  </div>

                <div class="flex">
                     @if( $user->role->id==3)
                    <div class="mb-5 w-1/2 ml-10">
                        <label for="health_status" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">الحالة الصحية</label>

                        <input type="text" id="health_status" disabled name="health_status" value="{{ $user->job_sekeer->health_status == '0' ? 'معاق' : 'سليم' }}"  class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" >

                    </div>

                    <div class="mb-5 w-1/2">
                        <label for="disability_type" class=" block mb-2 text-sm font-medium text-gray-900 dark:text-white">نوع الاعاقة</label>
                        <input type="text" id="disability_type" disabled name="disability_type" value="{{ $user->job_sekeer->disability_type }}" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" >


                    </div>

                    @elseif( $user->role->id==4)

                    <div class="mb-5 w-1/2 ml-10">
                       <label for="company_domain" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">مجال الشركة</label>
                       <input type="text" id="company_domain" name="company_domain" value="{{ $user->company->company_domain }}" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" >


                    </div>

                    <div class="mb-5 w-1/2 ">
                        <label for="company_description" class=" block mb-2 text-sm font-medium text-gray-900 dark:text-white">وصف الشركة</label>
                        <input type="text" id="company_description" name="company_description"  value="{{ $user->company->company_description}}" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" >
                    </div>

                    @endif
                </div>

                 @if( $user->role->id==4)

                <div class="flex">

                    <div class="mb-5 w-1/2 ml-10">
                        <label for="tax_number" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">الرقم الضريبي</label>
                        <input type="tax_number" name="tax_number" id="tax_number" value="{{ $user->company->tax_number}}" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" >


                    </div>

                    <div class="mb-5 w-1/2">
                        <label for="commercial_registration_number" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">رقم السجل التجاري</label>
                        <input type="commercial_registration_number" name="commercial_registration_number" id="commercial_registration_number" value="{{ $user->company->commercial_registration_number}}" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" >


                    </div>
                </div>


                @endif

                <div class="flex items-center justify-center w-full">
                    <label for="dropzone-file" class="flex flex-col items-center justify-center w-full h-64 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50  dark:bg-gray-700  dark:border-gray-600 ">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6" >
                            <svg  class="w-60 h-20 mb-4 text-gray-500 dark:text-gray-400 pl-20" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 2 40 10" width="50" height="50">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2"/>
                            </svg>
                            <p class="mb-2 text-sm text-gray-500 dark:text-gray-400"><span class="font-semibold">إضغط لتحميل السيرة الذاتية</span> أو إسحب الملف وضعه هنا</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">PNG, JPG, PDF</p>
                        </div>
                        <input disabled id="dropzone-file" type="file" name="resume" class="hidden">
                    </label>
                </div>

            </div>
        </div>
    </div>
</div>


</x-app-layout> --}}
