<x-app-layout>


    <x-slot name="header"  >
        <h2 dir="rtl" class="bg-cyan-700  font-semibold text-xl text-white leading-tight flex justify-center text-center w-24 mx-auto px-4 py-2 rounded-lg">
            {{ __('الرئيسية') }}
        </h2>
    </x-slot>


    <div class="py-12 bg-cyan-700 rounded-lg" >
       @if (session('success'))
        <p id="success-message" class="bg-green-700 text-white text-center p-2 rounded-lg">
            {{ session('success') }}
        </p>
       @endif

        <div class=" py-6">
            <div class="max-w-6xl mx-auto  sm:px-6 lg:px-8 w-full" >
                <div class="flex flex-wrap " >
                    <div class="w-full px-6 sm:w-1/2 xl:w-1/3" >
                        <div class="flex items-center px-5 py-6 shadow-sm rounded-md bg-slate-100">

                            <div class="flex-1 flex flex-col items-center ">
                                <h4 class="text-2xl font-semibold text-gray-700">{{ __('الشركات') }}</h4>
                                <div class="text-gray-500 font-medium text-xl ">
                                    {{$company_count}}
                                </div>
                            </div>
                            <div class="p-3 rounded-full bg-rose-900 bg-opacity-75">
                                <div class="icon-preview icon-premium shortcut-keys-active h-8 w-8 text-white"  fill="none"data-asset-id="3175279">
                                    <div class="icon-preview-img d-flex align-items-center justify-content-center">
                                        <img src="https://cdn4.iconfinder.com/data/icons/startup-1-1-1/1024/Startup-37-64.png" srcset="https://cdn4.iconfinder.com/data/icons/startup-1-1-1/1024/Startup-37-128.png 2x" alt="startup, office, buildings, company, business " class="d-block ">
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="w-full mt-6 px-6 sm:w-1/2 xl:w-1/3 sm:mt-0">
                        <div class="flex items-center px-5 py-6 shadow-sm rounded-md bg-slate-100 ">
                            <div class="flex-1 flex flex-col items-center ">
                                <h4 class="text-2xl font-semibold text-gray-700">{{ __(' الباحثين عن عمل') }}</h4>
                                <div class="text-gray-500 font-medium text-xl ">
                                    {{$job_sekeer_count}}
                                </div>
                            </div>
                            <div class="p-3 rounded-full bg-orange-600 bg-opacity-75">

                                    <div class="icon-preview icon-premium shortcut-keys-active h-8 w-8 text-white"  fill="none"data-asset-id="3175279">
                                        <div class="icon-preview-img d-flex align-items-center justify-content-center">
                                        <img src="https://cdn4.iconfinder.com/data/icons/business-527/64/16_workplace_employee_laptop_business_office_job_corporation-64.png" srcset="https://cdn4.iconfinder.com/data/icons/business-527/64/16_workplace_employee_laptop_business_office_job_corporation-128.png 2x" alt="business, corporation, employee, job, laptop, office, workplace " class="d-block ">
                                        </div>
                                    </div>
                            </div>
                        </div>
                    </div>

                    <div class="w-full mt-6 px-6 sm:w-1/2 xl:w-1/3 xl:mt-0 ">
                        <div class="flex items-center px-5 py-6 shadow-sm rounded-md bg-slate-100  ">

                            <div class="flex-1 flex flex-col items-center ">
                                <h4 class="text-2xl font-semibold text-gray-700">{{ __(' المستخدمين') }}</h4>
                                <div class="text-gray-500 font-medium text-xl ">
                                    {{$user_count}}
                                </div>
                            </div>
                            <!-- الأيقونة -->
                            <div class="p-3 rounded-full bg-indigo-600 bg-opacity-75 ml-4">
                                <svg class="h-8 w-8 text-white" viewBox="0 0 28 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M18.2 9.08889C18.2 11.5373 16.3196 13.5222 14 13.5222C11.6804 13.5222 9.79999 11.5373 9.79999 9.08889C9.79999 6.64043 11.6804 4.65556 14 4.65556C16.3196 4.65556 18.2 6.64043 18.2 9.08889Z"
                                        fill="currentColor"></path>
                                    <path
                                        d="M25.2 12.0444C25.2 13.6768 23.9464 15 22.4 15C20.8536 15 19.6 13.6768 19.6 12.0444C19.6 10.4121 20.8536 9.08889 22.4 9.08889C23.9464 9.08889 25.2 10.4121 25.2 12.0444Z"
                                        fill="currentColor"></path>
                                    <path
                                        d="M19.6 22.3889C19.6 19.1243 17.0927 16.4778 14 16.4778C10.9072 16.4778 8.39999 19.1243 8.39999 22.3889V26.8222H19.6V22.3889Z"
                                        fill="currentColor"></path>
                                    <path
                                        d="M8.39999 12.0444C8.39999 13.6768 7.14639 15 5.59999 15C4.05359 15 2.79999 13.6768 2.79999 12.0444C2.79999 10.4121 4.05359 9.08889 5.59999 9.08889C7.14639 9.08889 8.39999 10.4121 8.39999 12.0444Z"
                                        fill="currentColor"></path>
                                    <path
                                        d="M22.4 26.8222V22.3889C22.4 20.8312 22.0195 19.3671 21.351 18.0949C21.6863 18.0039 22.0378 17.9556 22.4 17.9556C24.7197 17.9556 26.6 19.9404 26.6 22.3889V26.8222H22.4Z"
                                        fill="currentColor"></path>
                                    <path
                                        d="M6.64896 18.0949C5.98058 19.3671 5.59999 20.8312 5.59999 22.3889V26.8222H1.39999V22.3889C1.39999 19.9404 3.2804 17.9556 5.59999 17.9556C5.96219 17.9556 6.31367 18.0039 6.64896 18.0949Z"
                                        fill="currentColor"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="w-full mt-6 px-6 sm:w-1/2 xl:w-1/3 xl:mt-12 ">
                        <div class="flex items-center px-5 py-6 shadow-sm rounded-md bg-slate-100  ">

                            <div class="flex-1 flex flex-col items-center ">
                                <h4 class="text-2xl font-semibold text-gray-700">{{ __('الرسائل') }}</h4>
                                <div class="text-gray-500 font-medium text-xl ">
                                    {{$message_count}}
                                </div>
                            </div>
                            <div class="p-3 rounded-full bg-blue-500 bg-opacity-75">
                                <div class="icon-preview icon-premium shortcut-keys-active h-8 w-8 text-white"  fill="none"data-asset-id="3175279">
                                    <div class="icon-preview-img d-flex align-items-center justify-content-center">
                                        <img src="https://cdn4.iconfinder.com/data/icons/social-media-and-logos-12/32/Logo_Gmail_envelope_letter_email-64.png" srcset="https://cdn4.iconfinder.com/data/icons/social-media-and-logos-12/32/Logo_Gmail_envelope_letter_email-128.png 2x"  class="d-block ">
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="w-full mt-6 px-6 sm:w-1/2 xl:w-1/3 xl:mt-12 ">
                        <div class="flex items-center px-5 py-6 shadow-sm rounded-md bg-slate-100  ">

                            <div class="flex-1 flex flex-col items-center ">
                                <h4 class="text-2xl font-semibold text-gray-700">{{ __('الطلبات') }}</h4>
                                <div class="text-gray-500 font-medium text-xl ">
                                    {{$order_count}}
                                </div>
                            </div>
                            <div class="p-3 rounded-full bg-yellow-800 bg-opacity-75">
                                <div class="icon-preview icon-premium shortcut-keys-active h-8 w-8 text-white"  fill="none"data-asset-id="3175279">
                                    <div class="icon-preview-img d-flex align-items-center justify-content-center">
                                        <img src="https://cdn0.iconfinder.com/data/icons/mobile-ui-line-vol-1/74/checklist__task_list__work_order__follow_up__to_do_list-64.png" srcset="https://cdn0.iconfinder.com/data/icons/mobile-ui-line-vol-1/74/checklist__task_list__work_order__follow_up__to_do_list-128.png 2x"  class="d-block ">
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="w-full mt-6 px-6 sm:w-1/2 xl:w-1/3 xl:mt-12 ">
                        <div class="flex items-center px-5 py-6 shadow-sm rounded-md bg-slate-100  ">

                            <div class="flex-1 flex flex-col items-center ">
                                <h4 class="text-2xl font-semibold text-gray-700">{{ __('الاعلانات') }}</h4>
                                <div class="text-gray-500 font-medium text-xl ">
                                    {{$announcement_count}}
                                </div>
                            </div>
                            <div class="p-3 rounded-full bg-orange-700 bg-opacity-75">
                                <div class="icon-preview icon-premium shortcut-keys-active h-8 w-8 text-white"  fill="none"data-asset-id="3175279">
                                    <div class="icon-preview-img d-flex align-items-center justify-content-center">
                                        <img src="https://cdn4.iconfinder.com/data/icons/creative-process-19/100/creative_process_marketing-64.png" srcset="https://cdn4.iconfinder.com/data/icons/creative-process-19/100/creative_process_marketing-128.png 2x" class="d-block ">
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>




    <div name="header " >
        <h2 dir="rtl" class="bg-cyan-700 mt-10 font-semibold text-xl  text-white leading-tight flex justify-center items-center w-72 mx-auto px-4 py-2 rounded-lg">
            {{ __('اخر الاعلانات التي تم اضافتها') }}
        </h2>
    </div>

    <div class="bg-cyan-700 overflow-hidden shadow-sm sm:rounded-lg mt-9 pt-4 pb-4  " dir="rtl">
        <div class="flex flex-wrap justify-center p-4" dir="rtl">
            @foreach ($announcements as $announcement)
                    <div class=" bg-gray-50 p-3 flex flex-col gap-2 rounded-2xl w-full sm:w-1/2 md:w-1/4 lg:w-1/4 m-auto mb-4 mx-4" dir="rtl">
                        <div class="h-48 rounded-xl overflow-hidden">
                            @if($announcement->picture_path ==null )
                            <img class="h-full w-full object-cover" src="{{ asset('storage/uploads/pictures/no image.png') }}" alt="Default Image">
                            @else
                           <img class="h-full w-full object-cover" src="{{ asset('storage/' .$announcement->picture_path)}}" alt="Announcement Image">
                            @endif
                        </div>
                        <div class="flex justify-center font-medium text-white  mt-4">

                            @if ($announcement->user->role_id== 3 )
                            <p class="w-28 bg-cyan-700 flex justify-center rounded-lg items-center" >باحث عن عمل</p>
                            @elseif ($announcement->user->role_id== 4)
                              <p class="w-28 bg-green-700 flex justify-center rounded-lg items-center" >وظيفة شاغرة</p>
                            @endif

                         </div>
                        <div class="flex flex-col gap-4 mt-2">
                            <div class="flex flex-row justify-between items-center">
                                <div class="flex flex-col">
                                    <span class="mb-1 text-lg font-bold">{{ $announcement->announcement_name }}</span>
                                    <p class="text-gray-700 text-sm">{{ $announcement->work_place }}</p>
                                </div>
                                <span class="text-sm">
                                    @if ($announcement->work_environment == 0)
                                        <p class="mb-1 flex justify-end text-sm">عن بعد</p>
                                    @elseif($announcement->work_environment == 1)
                                        <p class="mb-1 flex justify-end text-sm">مكتبي</p>
                                    @else
                                        <p class="mb-1 flex justify-end text-sm">أيا كان</p>
                                    @endif
                                    {{ $announcement->specialization->specialization_name }}
                                </span>
                            </div>
                            <a href="{{ route('AnnouncementManagment.more', $announcement->id) }}" class="hover:bg-sky-700 text-gray-50 bg-sky-800 py-2 rounded-md mt-2 text-center">المزيد...</a>
                        </div>
                    </div>
            @endforeach
        </div>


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

  </script>
</x-app-layout>
