<x-app-layout>

<x-slot name="header">
        <h2 dir="rtl" class="bg-cyan-700 w-24 mx-auto px-4 py-2 rounded-lg font-semibold text-xl text-white leading-tight flex justify-center">
           الإعلانات
        </h2>
 </x-slot>

<div class="py-12  bg-cyan-700 rounded-lg" >
  @if (session('success'))
    <p  class="message bg-green-700 text-white text-center p-2 rounded-lg">
        {{ session('success') }}
    </p>
    @elseif(session('error'))
    <p  class= "message bg-red-700 text-white text-center p-2 rounded-lg">
        {{ session('error') }}
    </p>
 @endif

<form class="w-full mx-auto mb-10 " action="{{route('AnnouncementManagment.search')}}" method="POST" dir="rtl">  @csrf
    <label for="default-search" class="mb-2 text-sm font-medium text-gray-900 sr-only dark:text-white">Search</label>
    <div class="relative bg-cyan-700 w-full">
        <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
            <svg class="w-4 h-4 text-gray-500  dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
            </svg>
        </div>
        <input type="search" name="search" id="default-search" class="block max-w-full w-full p-4 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="إبحث بعنوان الإعلان/ التخصص"  />
        <button type="submit" class=" absolute end-2.5 bottom-2.5 focus:outline-none hover:bg-sky-700 text-gray-50 bg-sky-800 focus:ring-4 font-medium rounded-lg text-sm px-4 py-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">بحث</button>
    </div>
</form>




    <div class=" bg-white rounded-lg flex justify-center items-center gap-2 p-4 w-fit mx-auto" dir="rtl">
                <a href="{{ route('AnnouncementManagment.my_announcement') }}"
                    class=" focus:outline-none hover:bg-sky-700 text-gray-50 bg-sky-800 focus:ring-4 focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2  dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800">اعلاناتي</a>
                <a href="{{ route('AnnouncementManagment.create') }}"
                    class="focus:outline-none text-white  bg-green-700 hover:bg-green-800 focus:ring-4 focus:ring-green-300 font-medium rounded-lg text-sm px-5  py-2.5 dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800">
                    اضافة اعلان +
                </a>
    </div>


        <div class=" overflow-hidden shadow-sm sm:rounded-lg mt-2 bg-cyan-700" dir="rtl">
            <div class="bg-cyan-700 flex flex-wrap justify-center rounded-lg p-4 mr-20 ml-20 " dir="rtl">
                {{-- <div class="bg-white rounded-lg w-" > --}}
                @foreach ($announcements as $announcement)

                        <div class="   bg-white p-3 flex flex-col gap-2 rounded-2xl w-full sm:w-1/2 md:w-1/4 lg:w-1/4 m-auto mb-7 mx-4 " dir="rtl">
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



                                <a href="{{ route('AnnouncementManagment.more', $announcement->id) }}" class="hover:bg-sky-700 text-gray-50 font-medium bg-sky-800 py-2 rounded-md mt-2 text-center">المزيد...</a>
                            </div>
                        </div>
                @endforeach
            </div>
        </div>
    {{-- </div> --}}
       @section('js')
          <script src="{{asset('assets/js/java.js')}}"></script>
       @endsection


       <script>
        document.addEventListener('DOMContentLoaded', function () {
            const messages = document.querySelector('.message');

        if (messages) {
            setTimeout(() => {
            messages.style.display = 'none';
        }, 5000);
         }
        });
    </script>
</x-app-layout>
