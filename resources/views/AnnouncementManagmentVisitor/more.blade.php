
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

            <a href="{{ route('DashboardVisitor.index') }}"  >
                الرئيسية
            </a>
            {{-- <a href="{{ route('AnnouncementManagmentVisitor.index') }}" class="active">
                 الإعلانات زائر
            </a> --}}
            {{-- <a href="{{ route('UserVisitor.index') }}" >
                المستخدمين زائر
            </a> --}}
        </div>

    </div>


    <h6 class="mt-12 py-2  font-semibold text-xl bg-cyan-700 w-40 mx-auto px-4  rounded-lg mb-4 text-white leading-tight flex justify-center" >
        المزيد عن الاعلان
    </h6>

    <div class="py-12 bg-cyan-700 rounded-lg">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8" dir="rtl">


            @if($announcement->picture_path ==null )
               <img class="rounded-full w-96 h-96 mr-[34%] mb-6 " src="{{ asset('storage/uploads/pictures/no image.png') }}" alt="Default Image">
            @else
               <img class="rounded-full w-96 h-96 mr-[34%] mb-6 "  src="{{ asset('storage/' .$announcement->picture_path)}}" alt="Announcement Image">
            @endif


            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">

                <div class="p-6 text-gray-900">
                    <div class="relative overflow-x-auto shadow-md sm:rounded-lg" dir="rtl">

                        <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                            <tbody>
                                <tr>
                                    <th scope="col"
                                        class="px-6 py-3 bg-sky-800 text-white uppercase dark:text-gray-400 text-base w-36 dark:bg-gray-800">
                                        عنوان الاعلان
                                    </th>
                                    <th scope="col" class="px-8 py-3">
                                        {{ $announcement->announcement_name }}
                                    </th>
                                </tr>
                                <tr>
                                    <th scope="col"
                                        class="px-6 py-3 bg-sky-800 text-white uppercase dark:text-gray-400 text-base dark:bg-gray-800">
                                        نوع الإعلان
                                    </th>
                                    <th scope="col" class="px-8 py-3">
                                    @if ( $announcement_type == "job_sekeer_type")
                                        باحث عن عمل
                                    @else
                                        وظيفة شاغرة
                                    @endif
                                    </th>
                                </tr>
                                <tr>
                                    <th scope="col"
                                        class="px-6 py-3 bg-sky-800 text-white uppercase dark:text-gray-400 text-base dark:bg-gray-800">
                                        بيئة العمل
                                    </th>
                                    <th scope="col" class="px-8 py-3">
                                        @if ($announcement->work_environment == 0)
                                            عن بعد
                                        @else
                                            مكتبي
                                        @endif
                                    </th>
                                </tr>

                                @if($announcement->work_place !=null)
                                <tr>
                                    <th scope="col"
                                        class="px-6 py-3 bg-sky-800 text-white uppercase dark:text-gray-400 text-base dark:bg-gray-800">
                                        مكان العمل
                                    </th>
                                    <th scope="col" class="px-8 py-3">
                                        {{ $announcement->work_place }}
                                    </th>
                                </tr>
                                @endif

                                <tr>
                                    <th scope="col"
                                        class="px-6 py-3 bg-sky-800 text-white uppercase dark:text-gray-400 text-base dark:bg-gray-800">
                                        التخصص
                                    </th>
                                    <th scope="col" class="px-8 py-3">
                                        {{ $announcement->specialization->specialization_name }}
                                    </th>
                                </tr>
                                {{-- <tr>
                                    <th scope="col"
                                        class="px-6 py-3 bg-sky-800 text-white uppercase dark:text-gray-400 text-base dark:bg-gray-800">
                                        حالة الاعلان
                                    </th>
                                    <th scope="col" class="px-8 py-3">
                                        @if ($announcement->announcement_status == 0)
                                            معلق
                                        @elseif ($announcement->announcement_status == 1)
                                            مفعل
                                        @elseif ($announcement->announcement_status == 2)
                                            مرفوض
                                        @else
                                            محذوف
                                        @endif
                                    </th>
                                </tr> --}}
                            </tbody>
                        </table>
                    </div>

                </div>
                <div class="mb-10 mr-7 mt-10 ">
                    <label for="Work_details" class=" bg-sky-800 text-white uppercase dark:text-gray-400 text-base dark:bg-gray-800 p-2 sm:rounded-lg font-bold">تفاصيل العمل</label>
                    <p class="pr-5 mt-4 ">
                        @if ($announcement->work_details == "")
                        <p class="text-gray-400 mr-4"> هذه الجزئية فارغة </p>
                        @else
                            {{ $announcement->work_details }}
                        @endif
                    </p>
                </div>
                <div class="mb-5 mr-7">
                    <label for="skill_experience" class=" bg-sky-800 text-white uppercase dark:text-gray-400 text-base dark:bg-gray-800 p-2 sm:rounded-lg font-bold">المهارة والخبرة</label>
                    <p class="pr-5 mt-4">
                        @if ($announcement->skill_experience == "")
                        <p class="text-gray-400 mr-4"> هذه الجزئية فارغة </p>
                        @else
                            {{ $announcement->skill_experience }}
                        @endif
                    </p>

                </div>


         <div dir="rtl" class="mt-2 mr-3 mb-8">
           <a href="{{ route('AnnouncementManagmentVisitor.owner_information',$announcement->id) }}" class="mr-8 text-white bg-sky-700 hover:bg-sky-600 focus:ring-4 focus:outline-none focus:ring-blue-300 font-semibold rounded-lg text-base px-5 py-2.5 mt-8 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
            مالك الاعلان
           </a>
         </div>

            </div>

        </div>


    </div>



</body>
</html>


