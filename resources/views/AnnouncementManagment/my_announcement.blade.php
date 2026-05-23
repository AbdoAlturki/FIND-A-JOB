<x-app-layout>
    <x-slot name="header">
        <h2 dir="rtl" class="bg-cyan-700 w-24 mx-auto px-4 py-2 rounded-lg font-semibold text-xl text-white leading-tight flex justify-center">
           اعلاناتي
        </h2>
 </x-slot>

  <div class="py-12 bg-cyan-700 rounded-lg " >

    @if (session('success'))
        <p id="message" class=" bg-green-700 text-white text-center p-2 rounded-lg">
            {{ session('success') }}
        </p>
        @elseif(session('error'))
      <p   id="message" class=" bg-red-700 text-white text-center p-2 rounded-lg">
        {{ session('error') }}
     </p>
    @endif


    <form class="w-full mx-auto  mb-10" action="{{route('AnnouncementManagment.my_announcement_search')}}" method="POST" dir="rtl">  @csrf
        <label for="default-search" class="mb-2 text-sm font-medium text-gray-900 sr-only dark:text-white">Search</label>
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



    <div dir="rtl" class="bg-white rounded-lg flex justify-center items-center gap-2  p-4 w-fit mx-auto">
            <a href="{{ route('AnnouncementManagment.index') }}"
               class=" hover:bg-sky-700 text-gray-50 bg-sky-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mr-1 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">جميع الاعلانات</a>
    </div>

    <div class="bg-cyan-700 overflow-hidden shadow-sm sm:rounded-lg   pb-4" dir="rtl">

        <div class="flex flex-wrap justify-center p-4 " dir="rtl">
            @foreach ($announcements as $announcement)
                <div class=" bg-gray-50 p-3 flex flex-col gap-2 rounded-2xl w-full sm:w-1/2 md:w-1/4 lg:w-1/4 m-auto mb-7 mx-4" dir="rtl">
                    <div class="h-48 rounded-xl overflow-hidden">
                        @if($announcement->picture_path ==null )
                        <img class="h-full w-full object-cover" src="{{ asset('storage/uploads/pictures/no image.png') }}" alt="Default Image">
                        @else
                        <img class="h-full w-full object-cover" src="{{ asset('storage/' .$announcement->picture_path) }}" alt="Announcement Image">
                        @endif
                    </div>
                    <div class="flex flex-col gap-4 mt-2">
                        <div class="flex flex-row justify-between items-center">
                            <div class="flex flex-col">
                                <span class="text-xl font-bold">{{ $announcement->announcement_name }}</span>
                                <p class="text-xs text-gray-700">{{ $announcement->work_place }}</p>
                            </div>
                            <span>
                                @if ($announcement->work_environment == 0)
                                    <p class="mb-2 flex justify-end">عن بعد </p>
                                @elseif($announcement->work_environment == 1)
                                    <p class="mb-2 flex justify-end">مكتبي</p>
                                @else
                                    <p class="mb-2 flex justify-end">أيا كان</p>
                                @endif
                                {{ $announcement->specialization->specialization_name }}
                            </span>
                        </div>

                    <div class="flex justify-center items-center font-medium ">
                       <div class="w-16 bg-red-700 rounded-lg flex justify-center items-center text-white ">

                       @if ($announcement->announcement_status == 0)
                         معلق
                       @elseif ($announcement->announcement_status == 1)
                         <p class="w-16 bg-green-700 rounded-lg flex justify-center items-center" >مفعل</p>
                       @elseif ($announcement->announcement_status == 2)
                         مرفوض
                       @else
                         محذوف
                       @endif

                       </div>

                    </div>
                        <div class="flex justify-between mt-2">
                            <a href="{{ route('AnnouncementManagment.edit',$announcement->id) }}"
                                class="flex justify-center items-center focus:outline-none text-white bg-green-700 hover:bg-green-800 focus:ring-4 focus:ring-green-300 font-medium rounded-lg text-sm  px-5 py-2.5 w-[45%] dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800   {{ $announcement->announcement_status == 3 || $announcement->announcement_status == 2  ? 'opacity-50 pointer-events-none' : '' }}">تعديل</a>
                            <a href="#"
                            onclick="{{ $announcement->announcement_status == 3 ? 'return false;' : 'deleteAnnouncement('.$announcement->id.')' }}"   class="flex justify-center items-center focus:outline-none text-white bg-red-700 hover:bg-red-800 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 w-[45%] dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-900  {{ $announcement->announcement_status == 3 || $announcement->announcement_status == 2  ? 'opacity-50 pointer-events-none' : '' }}">حذف</a>
                        </div>
                        <a href="{{ route('AnnouncementManagment.more',$announcement->id) }}" class="hover:bg-sky-700 text-gray-50 font-medium bg-sky-800 py-2 rounded-md mt-2 text-center">المزيد ...</a>
                    </div>
                </div>

            @endforeach
        </div>
    </div>
</div>
    <div id="deleteModal" tabindex="-1" aria-hidden="true" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden">
        <div class="relative p-4 w-full max-w-md h-full md:h-auto">
            <!-- Modal content -->
            <div class="relative p-4 text-center bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                {{-- <button type="button" class="text-gray-400 absolute top-2.5 right-2.5 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-toggle="deleteModal"> --}}

                    {{-- <span class="sr-only">Close modal</span> --}}
                {{-- </button> --}}
                <svg class="text-gray-400 dark:text-gray-500 w-11 h-11 mb-3.5 mx-auto" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                <p class="mb-4 text-gray-500 dark:text-gray-300">هل تريد حذف هذا الاعلان؟</p>

            <form id="deleteForm"  dir="rtl" method="POST">
                 @csrf
                 @method('PUT')
                <div class="flex justify-center items-center space-x-4">
                    <button type="submit" id="confirm" class="font-medium bg-sky-800 dark:bg-gray-800 text-white px-4 py-2 rounded-lg hover:bg-blue-600 ml-2">تأكيد</button>
                    <button type="button" id="deleteModalButton" class="font-medium bg-red-700 text-white px-4 py-2 rounded-lg hover:bg-red-500">إغلاق</button>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>

<script>
//جزئية نموذج الحذف
const deleteModal = document.getElementById('deleteModal');
const closeModalButton = document.getElementById('deleteModalButton');
let deleteForm = document.getElementById('deleteForm');

function deleteAnnouncement(id) {
    deleteForm.action = `/AnnouncementManagment/delete/${id}`;
    deleteModal.classList.remove('hidden');
}

 // إغلاق النافذة المنبثقة
 closeModalButton.addEventListener('click', () => {
    deleteModal.classList.add('hidden');
});

// إغلاق النافذة عند النقر خارجها
window.addEventListener('click', (e) => {
    if (e.target == deleteModal) {
        deleteModal.classList.add('hidden');
    }});

    document.addEventListener('DOMContentLoaded', function () {
        const messages = document.getElementById('message');

        if (messages) {
            // إخفاء الرسالة بعد 5 ثوانٍ
            setTimeout(() => {
                messages.style.display = 'none';
            }, 5000);
        }
        });

</script>
