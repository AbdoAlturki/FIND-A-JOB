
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


    
        
          
      
    
        <div class="py-10" >
            <h6 class="mb-2 font-semibold text-xl bg-white text-gray-600 leading-tight flex justify-center" >
               المستخدمين
            </h6>
           
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8" dir="rtl">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900" >
                        
                            <div class="relative overflow-x-auto shadow-md sm:rounded-lg mt-1.5">
                                <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                                    <thead class=" bg-sky-800 text-white uppercase dark:text-gray-400 text-base">
                                        <tr>
                                            <th class="py-2 px-4 ">#</th>
                                            <th class="py-2 px-4 ">الاسم</th>
                                            <th class="py-2 px-4 ">اسم المستخدم</th>
                                            <th class="py-2 px-4 ">البريد الإلكتروني</th>
                                            <th class="py-2 px-4 ">الموقع</th>
                                            <th class="py-2 px-4 ">رقم الهاتف</th>
                                            <th class="py-2 px-4 ">التاريخ</th>
                                            <th class="py-2 px-4 ">الحالة</th>
                                            <th class="py-2 px-4 ">العمليات</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                       @foreach ($users as $user)
                                       <tr class="border-b border-gray-200 dark:border-gray-700">
                                        <td class="py-2 px-4   bg-gray-50 dark:bg-gray-800">{{ $user->id }}</td>
                                        <td class="py-2 px-4  "> {{ $user->name }}</td>
                                        <td class="py-2 px-4  bg-gray-50 dark:bg-gray-800 ">{{ $user->user_name }}</td>
                                        <td class="py-2 px-4">{{ $user->email }}</td>
                                        <td class="py-2 px-4  bg-gray-50 dark:bg-gray-800">{{ $user->location }}</td>
                                        <td class="py-2 px-4 b">
                                            @if($user->phone_number == "") لايوجد رقم هاتف @else  {{ $user->phone_number }} @endif
                                           
                                        </td>
                                        <td class="py-2 px-4  bg-gray-50 dark:bg-gray-800">{{ $user->date }}</td>
                                        <td class="py-2 px-4 ">
                                            @if($user->account_status == 1) مفعل @else غير مفعل @endif
                                        </td>
                                        <td class="py-2 px-4 bg-gray-50 dark:bg-gray-800">
                                            <a href="{{ route('UserVisitor.more',$user->id) }}" id=""  class="text-blue-500 underline">
                                                <div x-show="pack === icon.pack || pack === 'all'" class="flex flex-grow-0 p-2 transition duration-150 ease-in-out transform dark:bg-gray-800 bg:rounded  hover:rounded hover:scale-125 ">
                                                    <div class="w-8 h-8 mx-auto overflow-hidden" x-html="'<svg class=&quot;' + previewClasses + '&quot; ' + icon.svg" x-on:click="currentSVG = icon.svg;
                                                
                                                                                    $refs.code.value =  needsWeight(classColor) ? 
                                                                                        '<svg class=&quot;' + classSize + ' ' + classColor + classColorWeight + '&quot; ' + icon.svg : 
                                                                                        '<svg class=&quot;' + classSize + ' ' + classColor +  '&quot; ' + icon.svg;
                                            
                                                                                    $refs.code1.innerHTML  = $refs.code.value;
                                                                                    
                                                                                    currentName = icon.filename.charAt(0).toUpperCase() + icon.filename.slice(1).replace('.svg','')">
                                                                                    <svg class="h-8 w-8 fill-stroke text-sky-800  hover:text-blue-500" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"> 
                                                                                     <path stroke="none" d="M0 0h24v24H0z"></path>  <circle cx="5" cy="12" r="1"></circle> 
                                                                                    <circle cx="12" cy="12" r="1"></circle>  <circle cx="19" cy="12" r="1"></circle>
                                                                                    <title>تفاصيل الحساب</title>
                                                                                    </svg></div>
                                                </div>
    
                                            </a>
                                        </td>
                                    </tr>
                                       @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
    
                    </div>
                </div>
            </div>
        

    
</body>
</html>

