

 <x-app-layout>
    <x-slot name="header">
        <h2 dir="rtl" class="bg-cyan-700 w-52 mx-auto px-4 py-2 rounded-lg font-semibold text-xl text-white leading-tight flex justify-center">
            معلومات عن الحساب
        </h2>
    </x-slot>

 <div class="py-12  bg-cyan-700 rounded-lg ">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8" dir="rtl">

         @if($user->picture_path ==null )
                <img class="rounded-full w-96 h-96 mr-[34%] mb-6 " src="{{ asset('storage/uploads/pictures/no image.png') }}" alt="Default Image">
         @else
                <img class="rounded-full w-96 h-96 mr-[34%] mb-6 "  src="{{ asset('storage/' .$user->picture_path)}}" alt="User Image">
         @endif

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-8">
            <div class="p-6 text-gray-900 w-full mx-auto " dir="rtl">

                <div class="mb-5">
                    <label for="date" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">تاريخ الميلاد</label>
                    <input type="text" dir="rtl" id="date" value="{{$user->date}}" disabled name="date" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500  w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light">

                </div>

                @if( $user->role->id==3)
                        <div class="flex">
                           <div class="mb-5 w-1/2 ml-10">
                               <label for="health_status" class="disabled block mb-2 text-sm font-medium text-gray-900 dark:text-white">الحالة الصحية</label>

                               <input type="text" disabled  id="health_status"  name="health_status" value="{{ $user->job_sekeer->health_status == 0 ? "ذوي الاحتياجات الخاصة" : 'سليم' }}  " class="block mt-2 w-full rounded-md border-gray-300 text-gray-900 text-sm" onchange="health_status_changes(['health_status-error', 'disability_type-error'])">

                           </div>

                           <div class="mb-5 w-1/2 ">
                               <label for="disability_type" class=" block mb-2 text-sm font-medium text-gray-900 dark:text-white">نوع الاعاقة</label>
                               <input type="text" id="disability_type" name="disability_type" value="{{ $user->job_sekeer->disability_type }}" disabled class=" shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" >
                           </div>
                       </div>

                @elseif( $user->role->id==4)

                <div class="flex">

                    <div class="mb-5 w-1/2 ml-10">
                        <label for="company_domain" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">مجال الشركة</label>
                        <input type="text" id="company_domain" disabled name="company_domain" value="{{$user->company->company_domain}}" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" oninput="hideErrorMessage('company_domain-error')">


                    </div>

                    <div class="mb-5 w-1/2">
                        <label for="tax_number" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">الرقم الضريبي</label>
                        <input type="tax_number" name="tax_number" id="tax_number" disabled value="{{ $user->company->tax_number}}" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" oninput="hideErrorMessage('tax_number-error')">


                    </div>
                </div>

              <div class="flex">
                <div class="mb-5 w-1/2 ml-10">
                    <label for="commercial_registration_number" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">رقم السجل التجاري</label>
                    <input type="commercial_registration_number" disabled name="commercial_registration_number" id="commercial_registration_number" value="{{ $user->company->commercial_registration_number}}" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" oninput="hideErrorMessage('commercial_registration_number-error')">


                </div>

                <div class="mb-5 w-1/2">
                     <label for="company_description" class=" block mb-2 text-sm font-medium text-gray-900 dark:text-white">وصف الشركة</label>
                     <textarea id="company_description" name="company_description" disabled rows="1" cols="1" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light">{{ $user->company->company_description}}</textarea>
                 </div>
              </div>
              @endif

                <a id="file_link" href="{{ $user->file_path ? asset('storage/'.$user->file_path) : '#' }}" target="_blank"  class="{{ $user->file_path ? '' : 'hidden' }} flex justify-center items-center text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm  py-2.5  text-center dark:bg-blue-600 dark:hover:bg-blue-700" >
                     السيرة الذاتية
                </a>

            </div>
        </div>
    </div>
  <div>
</x-app-layout>
