<x-app-layout>
    <x-slot name="header">
        <h2 dir="rtl" class="bg-cyan-700 w-44 mx-auto px-4 py-2 rounded-lg font-semibold text-xl text-white leading-tight flex justify-center">
           المزيد عن الاعلان
        </h2>
 </x-slot>
    @if (session('success'))
    <p id="message" class=" bg-green-700 text-white text-center p-2 rounded-lg">
        {{ session('success') }}
    </p>

    @elseif (session('duplicate_order'))
    <p id="message" class=" bg-red-700 text-white text-center p-2 rounded-lg">
        {{ session('duplicate_order') }}
    </p>
    @endif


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
                                        @elseif($announcement->work_environment == 1)
                                            مكتبي
                                        @else
                                            أيا كان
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

                                 @if($announcement->announcement_status != 1)

                                <tr>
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
                                    <div class="flex">
                                        <div class="w-1/2">
                                            محذوف
                                        </div>

                                        <div class="w-1/2">
                                            <form action="{{ route('AnnouncementManagment.update', $announcement->id) }}" method="POST" class="inline-block">
                                                @csrf
                                                @method('PUT')
                                                 <input type="hidden" name="activation" value="1">

                                                <button type="submit"
                                                    class="w-fit mr-96 flex justify-end items-end px-8 py-1 text-white bg-sky-800 rounded-lg hover:bg-sky-700 focus:outline-none focus:ring-4 focus:ring-blue-300">
                                                    تفعيل
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                        @endif
                                    </th>
                                </tr>
                                @endif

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





         {{-- اذا كان المستخم باحث عن عمل تظهر له زر اضافة طلب --}}
        @if(!empty($job_sekeer) && $owner_announcement==false && $announcement_type=="company_type")
        <div dir="rtl" class="mt-14 mb-8">
          <a id="openModal" onclick="orderDetails()" class="mr-8 text-white  bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 mt-8 text-center dark:bg-blue-600 dark:hover:bg-blue-700 cursor-pointer">
            إضافة طلب
          </a>
          <a href="{{ route('AnnouncementManagment.owner_information',$announcement->id) }}" class="mr-3 text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 mt-8 text-center dark:bg-blue-600 dark:hover:bg-blue-700">
             مالك الاعلان
          </a>

          </div>
          <div id="myModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden">
            <div class="bg-white p-5 rounded-lg shadow-lg w-1/3">
                <h6 class="font-medium flex justify-center mb-2">التفاصيل</h6>
                <form id="updateForm" action="{{ route('OrderManagment.store', [$announcement->id, $job_sekeer]) }}" method="POST">
                    @csrf

                    <textarea dir="rtl" id="detailsTextarea" name="details" class="w-full h-32 p-2 border rounded"></textarea>
                    <div class="flex justify-center mt-2" dir="rtl">
                        <button type="submit" class="font-medium bg-sky-800 dark:bg-gray-800 text-white px-4 py-2 rounded-lg hover:bg-blue-600 ml-2">إضافة</button>
                        <button type="button" id="closeModal" class="font-medium bg-red-700 text-white px-4 py-2 rounded-lg hover:bg-red-500">إغلاق</button>
                    </div>
                </form>
            </div>
        </div>


       @elseif($owner_announcement==false)
       <div dir="rtl" class="mt-2 mr-3 mb-8">
        <a href="{{ route('AnnouncementManagment.owner_information',$announcement->id) }}" class="mr-8  text-white bg-sky-700 hover:bg-sky-600 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 mt-8 text-center  dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
            مالك الاعلان
        </a>
     </div>
      @endif


    </div>
</div>

</div>
    <script>
 document.addEventListener('DOMContentLoaded', function () {
        const messages = document.getElementById('message');

if (messages) {
    // إخفاء الرسالة بعد 5 ثوانٍ
    setTimeout(() => {
        messages.style.display = 'none';
    }, 5000);
}
});


    // الحصول على العناصر
    const modal = document.getElementById('myModal');
    const closeModal = document.getElementById('closeModal');
    const detailsTextarea = document.getElementById('detailsTextarea');
    //let updateForm = document.getElementById('updateForm');

    // فتح النافذة المنبثقة
    function orderDetails() {
       // updateForm.action = `/OrderManagment/update/${id}`;
       detailsTextarea.value = "";
        modal.classList.remove('hidden');
    }

    // إغلاق النافذة المنبثقة
    closeModal.addEventListener('click', () => {
        modal.classList.add('hidden');
    });

    // إغلاق النافذة عند النقر خارجها
    window.addEventListener('click', (e) => {
        if (e.target == modal) {
            modal.classList.add('hidden');
        }
    });




</script>
</x-app-layout>
