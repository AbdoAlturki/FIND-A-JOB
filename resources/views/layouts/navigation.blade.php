{{-- <script src="https://cdn.jsdelivr.net/npm/alpinejs@2.8.2/dist/alpine.min.js" defer></script> --}}

<nav x-data="{ open: false }" class="bg-white border-b border-gray-100" dir="rtl">
    <!-- القائمة الرئيسية -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between h-16">
            <!-- الجزء الخاص بالصورة -->
            <div class="flex items-center justify-center">
                <div class="shrink-0 flex items-center">
                    <img class="rounded-full w-20 h-15" src="{{ asset('assets/img/logo.ico') }}" alt="Logo">
                    <h6 class="ml-4 font-bold text-blue-900">منصة البحث عن عمل</h6>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 ">
        <div class="flex flex-col justify-between  h-16">
            <!-- الجزء الخاص بالروابط وأيقونة الإشعارات -->
            <div class="flex justify-between mt-4 ">
                <!-- الروابط -->
                <div class="flex justify-center space-x-4 flex-wrap w-full font-bold">


                    <x-nav-link :href="route('Dashboard.index')" :active="request()->routeIs('Dashboard.index')" style="font-size: 17px;" class=" px-4">
                        {{ __('الرئيسية') }}
                    </x-nav-link>

                    {{-- @if (Auth::user()->role_id == 3 || Auth::user()->role_id == 4)
                        <x-nav-link :href="route('AccountManagment.index')" :active="request()->routeIs('AccountManagment.index')" style="font-size: 17px;" >
                            {{ __('حسابي') }}
                        </x-nav-link>
                    @endif --}}

                    {{-- @if (Auth::user()->role_id == 1)
                        <x-nav-link :href="route('AccountManagmentAdmin.index')" :active="request()->routeIs('AccountManagmentAdmin.index')" style="font-size: 17px;">
                            {{ __('حسابي') }}
                        </x-nav-link>
                    @endif

                    @if (Auth::user()->role_id == 2)
                        <x-nav-link :href="route('AccountManagmentEmployees.index')" :active="request()->routeIs('AccountManagmentEmployees.index')" style="font-size: 17px;">
                            {{ __('حسابي') }}
                        </x-nav-link>
                    @endif --}}

                    @if (Auth::user()->role_id == 3 || Auth::user()->role_id == 4)
                        <x-nav-link :href="route('User.index')" :active="request()->routeIs('User.index')" style="font-size: 17px;"
                            style="font-size: 17px;">
                            {{ __('المستخدمين') }}
                        </x-nav-link>
                    @endif

                    @if (Auth::user()->role_id == 1)
                        <x-nav-link :href="route('UserAdmin.index')" :active="request()->routeIs('UserAdmin.index')" style="font-size: 17px;">
                            {{ __('إدارة المستخدمين ') }}
                        </x-nav-link>
                    @endif

                    @if (Auth::user()->role_id == 2)
                        <x-nav-link :href="route('UserEmployees.index')" :active="request()->routeIs('UserEmployees.index')" style="font-size: 17px;">
                            {{ __('إدارة المستخدمين ') }}
                        </x-nav-link>
                    @endif


                    @if (Auth::user()->role_id == 3 || Auth::user()->role_id == 4)
                        <x-nav-link :href="route('AnnouncementManagment.index')" :active="request()->routeIs('AnnouncementManagment.index')" style="font-size: 17px;">
                            {{ __('إدارة الإعلانات') }}
                        </x-nav-link>
                    @endif

                    @if (Auth::user()->role_id == 2)
                        <x-nav-link :href="route('AnnouncementManagmentEmployees.index')" :active="request()->routeIs('AnnouncementManagmentEmployees.index')" style="font-size: 17px;">
                            {{ __('إدارة الإعلانات ') }}
                        </x-nav-link>
                    @endif

                    @if (Auth::user()->role_id == 1)
                        <x-nav-link :href="route('AnnouncementManagmentAdmin.index')" :active="request()->routeIs('AnnouncementManagmentAdmin.index')" style="font-size: 17px;">
                            {{ __('إدارة الإعلانات ') }}
                        </x-nav-link>
                    @endif


                    @if (Auth::user()->role_id == 1 || Auth::user()->role_id == 2)
                        <x-nav-link :href="route('Specialization.index')" :active="request()->routeIs('Specialization.index')" style="font-size: 17px;">
                            {{ __('إدارة التخصصات') }}
                        </x-nav-link>
                    @endif



                    @if (Auth::user()->role_id == 3 || Auth::user()->role_id == 4)
                        <x-nav-link :href="route('OrderManagment.index')" :active="request()->routeIs('OrderManagment.index')" style="font-size: 17px;">
                            {{ __('إدارة الطلبات') }}
                        </x-nav-link>
                    @endif

                    <x-nav-link :href="route('CommunicationManagment.chat', Auth::user()->id)" :active="request()->routeIs('CommunicationManagment.chat', Auth::user()->id)" style="font-size: 17px;">
                        {{ __('إدارة التواصل') }}
                    </x-nav-link>

                </div>

                <!-- أيقونة الإشعارات -->
                <div class="flex items-center" x-data="{ hideNotification: false, open: false }">
                    {{-- <input type="text" id="menuShow" x-show="false" value="true"> --}}
                    <x-dropdown align="right" width="0" @click.away="open = false">
                        {{-- @click.away="fetch('{{ route('Notification.readed', 'all') }}', { method: 'PUT', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } }) --}}
                        {{-- .then(() => { window.location.href = '{{ route('Notification.readed', 'all') }}'; })"> --}}
                        {{-- @click.away=" window.location.href='{{ route('Notification.readed', '') }}'"> --}}

                        <x-slot name="trigger">
                            <button class="relative inline-flex items-center" id="notificationButton"
                                @click=" hideNotification=true ; open=open">

                                <svg class="h-5 w-8 text-blue-500" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
                                    <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                                </svg>

                                <!-- علامة الإشعارات -->
                                <span class="{{ $is_all_read != 0 ? 'ml-3 inline-block w-2 h-2 bg-cyan-700 rounded-full' : ''  }}"></span>

                            </button>
                        </x-slot>

                </div>
            </div>
        </div>
    </div>
    {{-- x-show="open === false" --}}




    <x-slot name="content" id="notificationMenu">
        {{-- <div class="w-64  bg-white border border-gray-300 rounded-lg shadow-lg"> --}}

        <div class=" text-white font-semibold hover:cursor-default" onclick="event.stopPropagation()">

            <p class="bg-cyan-700 w-20 mx-auto flex justify-center items-center py-2 h-5 mt-2 mb-3 rounded-lg">الإشعارات
            </p>
        </div>

        <div class="w-64 divide-y divide-gray-200 hover:cursor-default" onclick="event.stopPropagation()">
            <!-- Example Notifications -->
            @if($notification->isNotEmpty())
            @foreach ($notification as $notifition)
                <div class=" mr-2">
                    <a href="{{ route('Notification.read',$notifition->id) }}">
                        <div class="flex justify-between mt-2" dir="rtl">
                            <p class="w-full  font-medium  text-sky-800">{{ $notifition->title }}</p>

                            <form action="{{ route('Notification.delete', $notifition->id) }}" method="POST"
                                class="inline">
                                @csrf
                                @method('PUT')
                                <button title="حذف الاشعار" type="submit" style="border: none; background: transparent;">
                                    <svg class=" h-5 pl-2 text-red-500" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" cursor="pointer">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </div>

                        <p class="block px-5 py-2 text-sm  {{ $notifition->is_Read == 0 ? 'text-black': 'text-gray-500' }} ">
                            <p class=" {{ $notifition->is_Read == 0 ? 'text-black': 'text-gray-500' }} ">{!! $notifition->body !!}</p>
                        </p>
                        <div class="flex items-center justify-between ">
                            <p class="mt-2 mb-4 text-xs {{ $notifition->is_Read == 0 ? 'text-black': 'text-gray-500' }}">تاريخ العملية:
                                {{ $notifition->created_at->format('d-m-Y') }}</p>
                            <span class="{{ $notifition->is_Read == 0 ? 'ml-3 inline-block w-2 h-2 bg-cyan-700 rounded-full': '' }}"></span>
                        </div>
                    </a>



                    {{-- <p  class="mt-2 mb-4 text-xs text-gray-500">تاريخ العملية: {{ $notifition->created_at->format('d-m-Y') }}</p> --}}
                </div>
            @endforeach

            @else
            <p class="bg-cyan-700 w-60 text-2xl mx-auto  text-white flex justify-center items-center   mt-6 mb-3 rounded-lg">لا توجد اشعارات</p>

            @endif
        </div>

        @if($notification->isNotEmpty())
            <a href="{{ route('Notification.all', $user_id) }}"  class="font-semibold text-cyan-700 flex justify-center">
            <span class="{{ $is_all_read != 0 ? 'ml-3 inline-block w-2 h-2 bg-cyan-700 rounded-full' : ''  }}"></span>
            عرض الكل
            </a>
        @endif

    </x-slot>
    </x-dropdown>

    <form id="readNotificationForm" action="{{ route('Notification.readed', 'all') }}" method="POST" x-show="false">
        @csrf
        @method('PUT')
    </form>
    <!-- Settings Dropdown -->
    <x-dropdown align="right" width="48">
        <x-slot name="trigger">
            <button
                class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                <div class="w-12">{{ Auth::user()->name }}</div>

                <div class="ms-1">
                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                            clip-rule="evenodd" />
                    </svg>
                </div>
            </button>
        </x-slot>

        <x-slot name="content">
            {{-- <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link> --}}

            <!-- Authentication -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <x-dropdown-link :href="route('logout')"
                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                    <div class="font-medium">{{ __('تسجيل الخروج') }}</div>
                </x-dropdown-link>
            </form>
        </x-slot>
    </x-dropdown>
    </div>

    <!-- Hamburger -->
    <div class="-me-2 flex items-center sm:hidden">
        <button @click="open = ! open"
            class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round"
                    stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                    stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
    </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('Dashboard.index')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>

{{-- <script src="https://cdn.jsdelivr.net/npm/alpinejs@2.8.2/dist/alpine.min.js" defer></script> --}}
<script>
    // let openState = document.querySelector('[x-data]').__x.$data.open;

    // if (openState) {
    //     if (!event.target.closest('#notificationMenu') ) {

    //                     // تقديم النموذج إذا كانت القائمة مفتوحة
    //                     document.getElementById('readNotificationForm').submit();
    //                     // إخفاء القائمة

    //     }}

    // let notReadElement = document.getElementById('notRead');






    // الحصول على العنصر الذي يحتوي على x-data
    const notReadElement = document.getElementById('notRead');
    let hideNotificationValue = notReadElement.__x.$data.hideNotification;

    // عكس القيمة لأن x-show يستخدم !hideNotification
    let xShowValue = !hideNotificationValue;


    // الوصول إلى البيانات داخل x-data باستخدام __x.$data
    const showValue = notReadElement.__x.$data.show;
    // const hideNotificationValue = notReadElement.__x.$data.hideNotification;

    document.addEventListener('click', function(event) {
        if (showValue === true && hideNotificationValue === false) {
            // document.getElementById('readNotificationForm').submit();

        }
    });




    // تحقق من إذا كانت النقرات خارج القائمة أو زر الإشعارات
    // if (!event.target.closest('.dropdown') && !event.target.closest('#notificationButton')) {
    // تقديم النموذج بعد إغلاق القائمة
    // if ( notReadElement.display === 'none') {
    // document.getElementById('readNotificationForm').submit();}
    // window.location.href = '{{ route('Notification.readed', 'all') }}'; // إعادة التوجيه بعد تقديم النموذج










    // let notReadElement = document.getElementById('notRead');


    // public function submitForm() {
    // if (window.getComputedStyle(notReadElement).display === 'none') {
    //         document.getElementById('readNotificationForm').submit();
    //     } else {
    //         // console.log('العنصر مرئي');
    //     }}

    // document.addEventListener('click', function (event) {

    //     if (!event.target.closest('#notificationMenu') && !event.target.closest('#notificationButton') && menuShow.value == "true" ) {
    //         // if (xData.menu_show === true) {
    //                     // تقديم النموذج إذا كانت القائمة مفتوحة
    //                     document.getElementById('readNotificationForm').submit();
    //                     // إخفاء القائمة
    //                     xData.menu_show = false;
    //                 // }

    //     }


    // });

    //  function submitForm() {
    //     if (!notificationMenu.contains(event.target) && !notificationButton.contains(event.target) ) {
    //         if (xData.menu_show === true) {
    //                     // تقديم النموذج إذا كانت القائمة مفتوحة
    //                     document.getElementById('readNotificationForm').submit();
    //                     // إخفاء القائمة
    //                     xData.menu_show = false;
    //                 }

    //     }}

    //   const not_read_mark = document.getElementById('not_read');

    //     public function readed(){
    //         not_read_mark.classList.add('hidden');


    //    }


    // notificationButton.addEventListener("click", function (event) {

    //         let notificationButton = document.getElementById("notificationButton");
    //         let notificationMenu = document.getElementById("notificationMenu");
    //         let notReadIndicator = document.getElementById("notRead");
    //             عندما تختفي القائمة، نخفي العلامة الحمراء
    //             setTimeout(() => {
    //                 if (notificationMenu.classList.contains("hidden")) {
    //                     notReadIndicator.style.display = "none";
    //                 }
    //             }, 100); // تأخير بسيط لضمان تنفيذ الإغلاق أولًا


    //         // let observer = new MutationObserver(() => {
    //         //     // عندما يتم إخفاء القائمة، قم بإخفاء علامة الإشعار
    //         //     if (window.getComputedStyle(notificationMenu).display === "none") {
    //         //         notReadIndicator.style.display = "none";
    //         //     }
    //         // });

    //          });



    // document.addEventListener("DOMContentLoaded", function () {
    //         let notificationButton = document.getElementById("notificationButton");
    //         let notificationMenu = document.getElementById("notificationMenu");
    //         let notReadIndicator = document.getElementById("notRead");

    //         // إنشاء مراقب لمراقبة التغييرات على الـ notificationMenu
    //         let observer = new MutationObserver(() => {
    //             // إذا كانت القائمة مخفية
    //             if (notificationMenu.classList.contains("hidden")) {
    //                 notReadIndicator.style.display = "none"; // إخفاء علامة الإشعار
    //             }
    //         });

    //         // مراقبة تغييرات الكلاسات (مثل hidden) على الـ notificationMenu
    //         observer.observe(notificationMenu, {
    //             attributes: true, // التغيرات في الكلاسات
    //             childList: false,
    //             subtree: false
    //         });

    //         // عند النقر على زر الإشعارات، نعرض/نخفي القائمة
    //         notificationButton.addEventListener("click", function () {
    //             // إضافة أو إزالة الكلاس hidden
    //             notificationMenu.classList.toggle("hidden");

    //             // بعد فترة قصيرة للتأكد من أن القائمة تم إخفاؤها
    //             setTimeout(() => {
    //                 if (notificationMenu.classList.contains("hidden")) {
    //                     notReadIndicator.style.display = "none"; // إخفاء العلامة الحمراء عند الإغلاق
    //                 }
    //             }, 100); // تأخير بسيط لضمان الإغلاق أولا
    //         });

    //         // عند النقر خارج القائمة، نغلقها
    //         document.addEventListener("click", function (event) {
    //             if (!notificationMenu.contains(event.target) && !notificationButton.contains(event.target)) {
    //                 // إغلاق القائمة
    //                 notificationMenu.classList.add("hidden");
    //                 setTimeout(() => {
    //                     notReadIndicator.style.display = "none"; // إخفاء العلامة الحمراء
    //                 }, 100);
    //             }
    //         });
    //     });
    // let submited=  document.getElementById('readNotificationForm');
    // document.addEventListener('click', function(event) {
    //         // تحقق من إذا كانت النقرات خارج القائمة أو زر الإشعارات
    //         if (!event.target.closest('.dropdown') && !event.target.closest('#notificationButton')) {
    //             // تقديم النموذج بعد إغلاق القائمة
    //             document.getElementById('readNotificationForm').submit();
    //             window.location.href = '{{ route('Notification.readed', 'all') }}'; // إعادة التوجيه بعد تقديم النموذج
    //         }


    //     });

    // public function reader() {
    //           document.getElementById('readNotificationForm').submit();
    //         }
</script>
