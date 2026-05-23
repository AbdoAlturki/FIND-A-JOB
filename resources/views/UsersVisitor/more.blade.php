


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
            /* padding: 10px 20px; */
        }
        .logo-container {
            display: flex;
            align-items: center;
        }
        .logo-container img {
            height: 100px; /* زيادة حجم الصورة */
            margin-right: 10px;
        }
        .logo-container h6 {
            font-size: 15px; /* زيادة حجم الخط للنص */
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
    </style>
</head>
<body>
    <div class="auth-links " dir="rtl">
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
            <img src="{{ asset('assets/img/logo.ico') }}" alt="Logo" >
            <!-- النص بجانب الصورة -->
            <h6 class="">FIND JOB</h6>
        </div>
        
 

        <!-- الروابط -->
        <div class="nav-links" dir="rtl">
            
            <a href="{{ route('DashboardVisitor.index') }}" >
                الرئيسية
            </a>
            <a href="{{ route('AnnouncementManagmentVisitor.index') }}">
                 الإعلانات زائر
            </a>
            <a href="{{ route('UserVisitor.index') }}" >
                المستخدمين زائر
            </a>
        </div>
    
    </div>

    

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-8">
            <div class="p-6 text-gray-900 w-full mx-auto " dir="rtl">
                <h6 class="mb-2 font-semibold text-xl bg-white text-gray-600 leading-tight flex justify-center" >
                 معلومات عن الحساب
                </h6> 

                <div class="mb-5">
                    <label for="date" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">تاريخ الميلاد</label>
                    <input type="text" dir="rtl" id="date" value="{{ $user->date }}" disabled name="date" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500  w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light">
                    
                </div>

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

</body>
</html>

