<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    <!-- Styles -->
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
<body dir="rtl" class="bg-white border-b border-gray-100">
    <!-- القائمة الرئيسية -->
    <div class="auth-links ">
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

    <div class="navbar max-w-7xl mx-auto">
        <!-- الجزء الخاص بالصورة والنص -->
        <div class="logo-container ">
            <!-- الصورة -->
            <img src="{{ asset('assets/img/logo.ico') }}" alt="Logo" >
            <!-- النص بجانب الصورة -->
            <h6 class="">FIND JOB</h6>
        </div>



        <!-- الروابط -->
        <div class="nav-links">


            <a href="{{ route('DashboardVisitor.index') }}" id="auto-click-link">
                الرئيسية
            </a>

            {{-- <a href="{{ route('AnnouncementManagmentVisitor.index') }}">
                 الإعلانات زائر
            </a>

            <a href="{{ route('UserVisitor.index') }}"  >
                المستخدمين زائر
            </a> --}}
        </div>

    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.getElementById("auto-click-link").click();
        });
    </script>
</body>
</html>
