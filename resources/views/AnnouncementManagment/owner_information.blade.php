

<x-app-layout>
    <x-slot name="header">
        <h2 dir="rtl" class="bg-cyan-700 w-64 mx-auto px-4 py-2 rounded-lg font-semibold text-xl text-white leading-tight flex justify-center">
           معلومات عن مالك الإعلان
        </h2>
    </x-slot>


    <div class="py-1 pb-5 h-screen bg-cyan-700 rounded-lg">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 pt-8 mt-4 ">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 "dir="rtl">

                        <div class="flex">
                            <div class="mb-5 w-1/2 ml-10">
                                <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">الإسم الشخصي</label>
                                <input type="text" name="name" id="name" value="{{  $owner_information->name }}" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" disabled>

                            </div>

                            <div class="mb-5 w-1/2">
                                <label for="user_name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">اسم المستخدم</label>
                                <input type="text" name="user_name" id="user_name" value="{{  $owner_information->user_name }}" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" disabled>

                            </div>
                        </div>

                        <div class="flex">
                            <div class="mb-5 w-1/2 ml-10">
                                <label for="location" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">العنوان</label>
                                <input type="text" id="location" name="location" value="{{  $owner_information->location }}" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" disabled>

                            </div>

                            <div class="mb-5 w-1/2">
                                <label for="phone_number" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">رقم الهاتف</label>
                                <input type="text" id="phone_number" name="phone_number" value="{{  $owner_information->phone_number }}" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" disabled>

                            </div>
                        </div>

                        <div class="flex">
                            <div class="mb-5 w-1/2 ml-10">
                                <label for="date" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">تاريخ الميلاد</label>
                                <input type="text" id="date" value="{{  $owner_information->date }}" name="date" class="text-right shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" disabled>

                            </div>

                            <div class="mb-5 w-1/2">
                                <label for="email" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">البريد الإلكتروني</label>
                                <input type="email" name="email" id="email" value="{{  $owner_information->email }}" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"disabled >

                            </div>
                        </div>



                        {{-- <div class="flex">
                            <div class="mb-5 w-1/2 ml-10">
                                <label for="created_at" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">تاريخ إنشاء الحساب</label>
                                <input type="text" id="created_at" value="{{   $owner_information->created_at->format('Y-m-d') }}" name="created_at" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" disabled>
                            </div>

                            <div class="mb-5 w-1/2">
                                <label for="updated_at" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">تاريخ تعديل الحساب</label>
                                <input type="text" id="updated_at" value="{{  $owner_information->updated_at ? $owner_information->updated_at->format('Y-m-d') : '' }}" name="updated_at" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" disabled>
                            </div>
                        </div> --}}

                        @if( $owner_information->role->id==3)
                        <div class="flex">
                           <div class="mb-5 w-1/2 ml-10">
                               <label for="health_status" class="disabled block mb-2 text-sm font-medium text-gray-900 dark:text-white">الحالة الصحية</label>

                               <input type="text" disabled  id="health_status"  name="health_status" value="{{ $owner_information->job_sekeer->health_status == 0 ? "ذوي الاحتياجات الخاصة" : 'سليم' }}  " class="block mt-2 w-full rounded-md border-gray-300 text-gray-900 text-sm" onchange="health_status_changes(['health_status-error', 'disability_type-error'])">

                           </div>

                           <div class="mb-5 w-1/2 ">
                               <label for="disability_type" class=" block mb-2 text-sm font-medium text-gray-900 dark:text-white">نوع الاعاقة</label>
                               <input type="text" id="disability_type" name="disability_type" value="{{ $owner_information->job_sekeer->disability_type }}" disabled class=" shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" >
                           </div>
                       </div>
                        @else

                       <div class="flex">

                           <div class="mb-5 w-1/2 ml-10">
                               <label for="company_domain" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">مجال الشركة</label>
                               <input type="text" id="company_domain" disabled name="company_domain" value="{{$owner_information->company->company_domain}}" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" oninput="hideErrorMessage('company_domain-error')">


                           </div>

                           <div class="mb-5 w-1/2">
                               <label for="tax_number" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">الرقم الضريبي</label>
                               <input type="tax_number" name="tax_number" id="tax_number" disabled value="{{ $owner_information->company->tax_number}}" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" oninput="hideErrorMessage('tax_number-error')">


                           </div>
                       </div>

                     <div class="flex">
                       <div class="mb-5 w-1/2 ml-10">
                           <label for="commercial_registration_number" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">رقم السجل التجاري</label>
                           <input type="commercial_registration_number" disabled name="commercial_registration_number" id="commercial_registration_number" value="{{ $owner_information->company->commercial_registration_number}}" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" oninput="hideErrorMessage('commercial_registration_number-error')">


                       </div>

                       <div class="mb-5 w-1/2">
                            <label for="company_description" class=" block mb-2 text-sm font-medium text-gray-900 dark:text-white">وصف الشركة</label>
                            <textarea id="company_description" name="company_description" disabled rows="1" cols="1" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light">{{ $owner_information->company->company_description}}</textarea>
                        </div>
                     </div>
                     @endif

                        <a id="file_link" href="{{ $owner_information->file_path ? asset('storage/'.$owner_information->file_path) : '#' }}" target="_blank"  class="{{ $owner_information->file_path ? '' : 'hidden' }} mt-2  text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-20 py-3 block  text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800  w-full " >
                            السيرة الذاتية
                       </a>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
