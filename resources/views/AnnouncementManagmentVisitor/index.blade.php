<!DOCTYPE html>
<html lang="en">
<head>
    {{-- <meta charset="UTF-8"> --}}
    {{-- <meta name="viewport" content="width=device-width, initial-scale=1.0"> --}}
    {{-- <meta http-equiv="X-UA-Compatible" content="ie=edge"> --}}
    {{-- <title>Document</title> --}}
    {{-- @vite('resources/css/app.css') --}}
    {{-- <style>
        body {
            font-family: 'Tajawal', sans-serif;
        }
        .navbar {

            display: flex;
            flex-direction: column;
            align-items: center;
            /* padding: 10px 20px; */
        }
        .logo-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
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
    </style> --}}
</head>
<body>
    {{-- <div class="auth-links " dir="ltr">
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
        <div class="logo-container ">
            <!-- الصورة -->
            <img  width="300" height="400" src="{{ asset('assets/img/logo.ico') }}" alt="Logo" >
            <!-- النص بجانب الصورة -->
            <h6 class=" pb-24 -mt-16">منصة البحث عن العمل</h6>
        </div>



        <!-- الروابط -->
        <div class="nav-links" dir="rtl">

            <a href="{{ route('DashboardVisitor.index') }}" >
                الرئيسية
            </a>

            {{-- <a href="{{ route('AnnouncementManagmentVisitor.index') }}" class="active">
                 الإعلانات زائر
            </a> --}}

            {{-- <a href="{{ route('UserVisitor.index') }}" >
                المستخدمين زائر
            </a> --}}
        {{-- </div>

    </div>

    <div class="py-12 h-screen" >
    <h6 class="py-2  font-semibold text-xl bg-cyan-700 w-60 mx-auto px-4  rounded-lg mb-4 text-white leading-tight flex justify-center" >
        اخر الاعلانات التي تم اضافتها
     </h6>

  <div class="pt-5 overflow-hidden shadow-sm sm:rounded-lg mt-2 h-screen bg-cyan-700" dir="rtl">
    <div class="flex flex-wrap justify-center p-4 mt-3  bg-cyan-700 rounded-lg" dir="rtl">

        @foreach ($announcements as $announcement)
                <div class="h-80 bg-gray-50 p-3 flex flex-col gap-2 rounded-2xl w-full sm:w-1/2 md:w-1/4 lg:w-1/4 m-auto mb-7 mx-4" dir="rtl">
                    <div class="h-48 bg-gray-700 rounded-xl"></div>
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
                        <a href="{{ route('AnnouncementManagmentVisitor.more', $announcement->id) }}" class="hover:bg-sky-700 text-gray-50 bg-sky-800 py-2 rounded-md mt-2 text-center">المزيد...</a>
                    </div>
                </div>
        @endforeach
    </div>
  </div> --}}
</div>
</body>
</html>
