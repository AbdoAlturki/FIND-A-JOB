


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    {{-- <title>Document</title> --}}
    @vite('resources/css/app.css')
    <style>
        body {
            font-family: 'Tajawal', sans-serif;
        }
        .navbar {

            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 10px 20px;
            text-align: center;
        }
        .logo-container {
            display: flex;
             flex-direction: column;
            align-items: center;
            text-align: center; /* توسيط المحتوى أفقيًا */
        }
        .logo-container img {
            /* height: 100px; زيادة حجم الصورة */
            /* margin-right: 10px; */
            display: block; /* يجعل الصورة تحتل سطرًا بالكامل */
             margin: 0 auto; توسيط الصورة أفقيًا

        }
        .logo-container h6 {
            font-size: 40px; /* زيادة حجم الخط للنص */
            font-weight: bold;
            color: #1A365D; /* لون النص */
            /* margin-top: 10px; */
        }
        .nav-links {
            display: flex;
            justify-content: center;
            width: 100%;
        }
        .nav-links a {
            /* padding: 10px; */
            margin: 0 10px;
            font-size: 22px;
            font-weight:bold;
            color: #4A5568;
            text-decoration: none;
        }
        .nav-links a:hover {
            color: #2B6CB0;
            text-decoration: underline;
        }

        .nav-links a.active {
        text-decoration: underline;
        color: #2B6CB0;
        }

        .auth-links {
            justify-content: start;

        }
        .auth-links a {
            margin-left: 15px;
            font-size: 19px;
            font-weight: bold;
            color: #4A5568;
            text-decoration: none;
        }
        .auth-links a:hover {
            color: #2B6CB0;
        }

        /* a {
        text-decoration: none;
        }

        a:active {
        text-decoration: underline;
        }

        a:hover {
        text-decoration: underline;
        } */
    </style>
</head>
<body>
    <div class="auth-links " dir="ltr">
        @if (Route::has('login'))
            @auth
                <a href="{{ url('/dashboard') }}" class="font-semibold text-gray-600 hover:text-gray-900">صفحة المستخدم</a>
            @else
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="font-semibold text-gray-600 hover:text-gray-900">التسجيل</a>
                @endif
                <a href="{{ route('login') }}" class="font-semibold text-gray-600 hover:text-gray-900">تسجيل الدخول</a>
            @endauth
        @endif
    </div>

    <div class="navbar max-w-7xl mx-auto" dir="rtl">
        <!-- الجزء الخاص بالصورة والنص -->
         <div class="logo-container">
            <!-- الصورة -->
            <img width="300" height="400" src="{{ asset('assets/img/logo.ico') }}" alt="Logo" >
            <!-- النص بجانب الصورة -->
            <h6 class=" pb-24 -mt-16">منصة البحث عن العمل</h6>
         </div>



        <!-- الروابط -->
        <div class="nav-links" dir="rtl">

            <a href="{{ route('DashboardVisitor.index') }}" class="active" >
                الرئيسية
            </a>

            {{-- <a href="{{ route('AnnouncementManagmentVisitor.index') }}">
                 الإعلانات زائر
            </a> --}}
            {{-- <a href="{{ route('UserVisitor.index') }}" >
                المستخدمين زائر
            </a> --}}
        </div>

    </div>






        <div class="py-10 " >
            <h6 class="bg-cyan-700 w-24 mx-auto px-4 py-2 rounded-lg mb-4 font-semibold text-xl  text-white leading-tight flex justify-center" >
            الرئيسية
           </h6>

            <div class="py-6  pt-10 pb-10 bg-cyan-700 rounded-lg">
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


        {{-- <div class="py-12 h-screen" > --}}
            <h6 class="py-2  font-semibold text-xl bg-cyan-700 w-24 mx-auto px-4  rounded-lg mb-4 text-white leading-tight flex justify-center" >
                الاعلانات             </h6>



          <div  class="pt-5  shadow-sm sm:rounded-lg mt-2 h-screen bg-cyan-700" dir="rtl">
               <form class="w-full mx-auto mb-10  mt-6" action="{{route('DashboardVisitor.search')}}" method="POST" dir="rtl">  @csrf
                    <label for="default-search" class="mb-2 text-sm font-medium text-gray-900 sr-only dark:text-white">Search</label>
                    <div class="relative bg-cyan-700 w-full">
                        <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                            <svg class="w-4 h-4 text-gray-500  dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                            </svg>
                        </div>
                        <input type="search" name="search" id="default-search" class="block max-w-full w-full p-4 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="إبحث بعنوان الإعلان/ التخصص"  />
                        <button type="submit"  class=" absolute end-2.5 bottom-2.5 focus:outline-none hover:bg-sky-700 text-gray-50 bg-sky-800 focus:ring-4 font-medium rounded-lg text-sm px-4 py-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">بحث</button>
                    </div>
                </form>

                  {{-- <input id="scrolll" type="text" class="hidden" value="{{$scrolll}}"> --}}
            <div id="sections" class="flex flex-wrap justify-center p-4 mt-3  bg-cyan-700 rounded-lg" dir="rtl">



                @foreach ($announcements as $announcement)
                        <div class=" bg-gray-50 p-3 flex flex-col gap-2 rounded-2xl w-full sm:w-1/2 md:w-1/4 lg:w-1/4 m-auto mb-7 mx-4" dir="rtl">
                            <div class="h-48 rounded-xl overflow-hidden">
                                @if($announcement->picture_path ==null )
                                <img class="h-full w-full object-cover" src="{{ asset('storage/uploads/pictures/no image.png') }}" alt="Default Image">
                                @else
                                <img class="h-full w-full object-cover" src="{{ asset('storage/' .$announcement->picture_path) }}" alt="Announcement Image">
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
                                <a href="{{ route('AnnouncementManagmentVisitor.more', $announcement->id) }}" class="hover:bg-sky-700 text-gray-50 bg-sky-800 py-2 font-bold rounded-md mt-2 text-center">المزيد...</a>
                            </div>
                        </div>
                @endforeach
            </div>

             <h6 class="  font-semibold text-xl bg-cyan-700 w-24 mx-auto px-4 mt-10 py-2 rounded-lg mb-4 text-white leading-tight flex justify-center" >
            من نحن             </h6>

            <div class="pt-5  shadow-sm sm:rounded-lg mt-2 h-screen bg-cyan-700" dir="rtl">
                <div class="flex flex-wrap justify-center p-4 mt-3  bg-cyan-700 rounded-lg" dir="rtl">
                      <p class="bg-white flex justify-center items-center rounded-lg font-bold text-4xl text-gray-700 leading-snug p-4">منصة تربط بين الباحثين عن وظيفة والشركات التي تبحث عن
                        موظفين مؤهلين<br> مما يساعد على اختصار  الوقت والجهد على الباحثين عن وظيفة والشركات <br>وتسمح للباحثين من انشاء إعلانات من اجل الحصول على الوظيفة المرغوبة <br>وكما تسمح للشركات من انشاء إعلانات من اجل الحصول على الموظف المطلوب<br>تسعى لتسهيل عبئ ومشقة عملية التوظيف بين الشركات والباحثين عن عمل
                        </p>
                </div>
            </div>
          </div>
        {{-- </div> --}}




</body>
</html>

{{-- <script>

    // function selectLink(selectedLink) {
    //     // إزالة الخط من جميع الروابط
    //     const links = document.querySelectorAll('a');
    //     links.forEach(link => link.style.textDecoration = 'none');

    //     // إضافة الخط للرابط المحدد
    //     selectedLink.style.textDecoration = 'underline';
    // }

    document.addEventListener('DOMContentLoaded', function () {
        // تمرير قيمة scrolll من PHP إلى جافاسكريبت بشكل مباشر
        var scrolll = @json($scrolll);

        const Sections = document.getElementById('sections');

        // التأكد من وجود العنصر قبل محاولة استخدامه
        if (scrolll === true && Sections) {
            const scrollToPosition = Sections.offsetTop;
            window.scrollTo({
                top: scrollToPosition,
                behavior: 'smooth'
            });
        }
    });

</script> --}}
