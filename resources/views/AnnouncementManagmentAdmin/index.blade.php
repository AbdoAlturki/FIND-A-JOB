



<x-app-layout>
    <x-slot name="header" >
        <h2 dir="rtl" class="bg-cyan-700 w-24 mx-auto px-4 py-2 rounded-lg font-semibold text-xl text-white leading-tight flex justify-center ">
            {{ __('الإعلانات') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-cyan-700 rounded-lg " >
        @if (session('success'))
        <p id="success-message" class="bg-green-700 text-white text-center p-2 rounded-lg">
            {{ session('success') }}
        </p>
    @endif

    <form class="w-full mx-auto mb-10" action="{{ route('AnnouncementManagmentAdmin.search') }}" method="POST" dir="rtl">  @csrf
        <label for="default-search" class="mb-2 text-sm font-medium text-gray-900 sr-only dark:text-white">البحث</label>
        <div class="relative">
            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                </svg>
            </div>
            <input type="search" name="search" id="default-search" class="block w-full p-4 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="إبحث بعنوان الإعلان/ التخصص"  />
            <button type="submit" class=" absolute end-2.5 bottom-2.5 focus:outline-none hover:bg-sky-700 text-gray-50 bg-sky-800 focus:ring-4 font-medium rounded-lg text-sm px-4 py-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">بحث</button>
        </div>
    </form>

      {{-- <div class="ml-40 mb-2" dir="ltr">
                        <a href="{{ route('Specialization.index') }}"
                        class=" bg-green-700 text-white  hover:bg-blue-500 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5  mt-4  text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">التخصصات
                        </a>
      </div> --}}

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8" dir="rtl">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900" >

                        <div class="relative overflow-x-auto shadow-md sm:rounded-lg mt-1.5">
                            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                                <thead class=" bg-sky-800 text-white uppercase dark:text-gray-400 text-base">
                                    <tr>
                                        <th class="py-2 px-4 ">#</th>
                                        <th class="py-2 px-4 ">عنوان الإعلان</th>
                                        <th class="py-2 px-4 ">صاحب الإعلان</th>
                                        <th class="py-2 px-4 ">بيئة العمل</th>
                                        <th class="py-2 px-4 ">مكان العمل</th>
                                        <th class="py-2 px-4 ">التخصص</th>
                                        <th class="py-2 px-4 ">حالة الإعلان</th>
                                        <th class="py-2 px-4 ">العمليات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                   @foreach ($announcements as $announcement)
                                   <tr class="border-b border-gray-200 dark:border-gray-700">
                                    <td class="py-2 px-4  bg-gray-50 dark:bg-gray-800">{{ $announcement->id}}</td>
                                    <td class="py-2 px-4  ">{{ $announcement->announcement_name}}</td>
                                    <td class="py-2 px-4   bg-gray-50 dark:bg-gray-800">{{ $announcement->user->user_name}} </td>
                                    <td class="py-2 px-4  ">
                                        @if($announcement->work_environment == 0) عن بعد @elseif($announcement->work_environment == 1)  مكتبي  @else أيا كان @endif
                                    </td>

                                    <td class="py-2 px-4  bg-gray-50 dark:bg-gray-800">{{  $announcement->work_place !=null ? $announcement->work_place : 'غير محدد' }}</td>
                                    <td class="py-2 px-4  ">{{ $announcement->specialization->specialization_name}}</td>
                                    <td class="py-2 px-4  bg-gray-50 dark:bg-gray-800">
                                        @if($announcement->announcement_status == 0) معلق
                                        @elseif($announcement->announcement_status == 1)مفعل
                                        @elseif($announcement->announcement_status == 2)مرفوض
                                        @elseif($announcement->announcement_status == 3)محذوف
                                        @endif
                                    </td>


                                    <td class="py-2 px-4">
                                        <a href="{{ route('AnnouncementManagmentAdmin.edit',$announcement->id) }}"   class="text-blue-500 underline">
                                            <div x-show="pack === icon.pack || pack === 'all'" class="flex flex-grow-0 p-2 transition duration-150 ease-in-out transform dark:bg-gray-800 bg:rounded  hover:rounded hover:scale-125 ">
                                                <div class="w-8 h-8 mx-auto overflow-hidden" x-html="'<svg class=&quot;' + previewClasses + '&quot; ' + icon.svg" x-on:click="currentSVG = icon.svg;

                                                                                $refs.code.value =  needsWeight(classColor) ?
                                                                                    '<svg class=&quot;' + classSize + ' ' + classColor + classColorWeight + '&quot; ' + icon.svg :
                                                                                    '<svg class=&quot;' + classSize + ' ' + classColor +  '&quot; ' + icon.svg;

                                                                                $refs.code1.innerHTML  = $refs.code.value;

                                                                                currentName = icon.filename.charAt(0).toUpperCase() + icon.filename.slice(1).replace('.svg','')">
                                                                                <svg class="h-11 w-8 fill-stroke text-green-700 hover:text-blue-500" fill="none" viewBox="0 4 24 24" stroke="currentColor">
                                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                                                    <title>تعديل الإعلان</title>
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
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // الحصول على الرسالة باستخدام الـ ID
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
