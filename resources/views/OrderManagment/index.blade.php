<x-app-layout>

    @if (session('success'))
        <p id="message" class="bg-green-700 text-white text-center p-2 rounded-lg">
            {{ session('success') }}
        </p>

    @elseif(session('error'))
    <p id="message" class= " bg-red-700 text-white text-center p-2 rounded-lg">
        {{ session('error') }}
    </p>
    @endif

    @if ($role == true)


        <x-slot name="header">
            <h2 dir="rtl"
                class="bg-cyan-700 w-44 mx-auto px-4 py-2 rounded-lg font-semibold text-xl text-white leading-tight flex justify-center">
                الطلبات المقدمة
            </h2>
        </x-slot>


        @if ($user_type == 'job_sekeer')
             <div class="py-12 bg-cyan-700 h-screen rounded-lg">
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 " dir="rtl">

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg ">
                        <div class="p-6 text-gray-900">
                            @if ($no_orders == true)
                                <div class="flex justify-center items-center">
                                    <h6 dir="rtl"
                                        class="font-bold text-3xl text-center bg-cyan-700  inline rounded-lg  text-white leading-tight">
                                        لا توجد طلبات مقدمة</h6>
                                </div>
                            @else
                                <div class="relative overflow-x-auto shadow-md sm:rounded-lg ">

                                    <table
                                        class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                                        <thead class=" bg-sky-800 text-white uppercase dark:text-gray-400 text-base">
                                            <tr>
                                                <th scope="col" class="px-6 py-3  ">
                                                    إسم الاعلان
                                                </th>
                                                <th scope="col" class="px-6 py-3">
                                                    تاريخ التقديم
                                                </th>
                                                <th scope="col" class="px-6 py-3">
                                                    حالة الطلب
                                                </th>
                                                <th scope="col" class="px-6 py-3">
                                                    نوع المقابلة
                                                </th>
                                                <th scope="col" class="px-8 py-3 w-60">
                                                    العمليات
                                                </th>

                                            </tr>
                                        </thead>


                                        <tbody>
                                            @foreach ($orders as $order)
                                                {{-- @if ($order->is_active == 1) --}}
                                                    <tr class="border-b border-gray-200 dark:border-gray-700">
                                                        <th scope="row"
                                                            class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap bg-gray-50 dark:text-white dark:bg-gray-800">
                                                            {{ $order->announcement->announcement_name }}
                                                        </th>
                                                        <td class="px-6 py-4">
                                                            {{ $order->created_at->format('Y-m-d') }}
                                                        </td>
                                                        <td class="px-6 py-4 bg-gray-50 dark:bg-gray-800">
                                                            @if ($order->order_status == 3)
                                                                لم تحدد بعد
                                                            @elseif($order->order_status == 0)
                                                                رفض الطلب
                                                            @elseif($order->order_status == 1)
                                                                قبول مبدئي
                                                            @else
                                                                قبول نهائي
                                                            @endif
                                                        </td>
                                                        <td class="px-6 py-4">
                                                            @if ($order->order_status == 3)
                                                                لم تحدد بعد
                                                            @elseif($order->interview_type == 0)
                                                                عن بعد
                                                            @else
                                                                مقابلة شخصية
                                                            @endif
                                                        </td>

                                                        {{-- البداية --}}
                                                         <td class="px-6 py-4 bg-gray-50 dark:bg-gray-800 relative ">


                                                            <div class=" flex justify-between w-1/3">

                                                                <a href="#" id="openModal"
                                                                    @if ($order->order_status == 3) onclick="orderDetails({{ $order->id }},{{ json_encode($order->details) }},{{ $order->announcement->id }})" @endif
                                                                    class="text-blue-500 underline {{ $order->order_status != 3 ? 'cursor-not-allowed opacity-50' : '' }}">

                                                                   <div
                                                                        @if ($order->order_status == 3) x-show="pack === icon.pack || pack === 'all'"   class="flex flex-grow-0 p-2 transition duration-150 ease-in-out transform dark:bg-gray-800 bg:rounded  hover:rounded hover:scale-125 "@else class="mr-2.5 pl-1  mt-2" @endif>

                                                                        <div class="w-8 h-8 mx-auto overflow-hidden"
                                                                            x-html="'<svg class=&quot;' + previewClasses + '&quot; ' + icon.svg"
                                                                            x-on:click="currentSVG = icon.svg;

                                                                                        $refs.code.value =  needsWeight(classColor) ?
                                                                                            '<svg class=&quot;' + classSize + ' ' + classColor + classColorWeight + '&quot; ' + icon.svg :
                                                                                            '<svg class=&quot;' + classSize + ' ' + classColor +  '&quot; ' + icon.svg;

                                                                                        $refs.code1.innerHTML  = $refs.code.value;

                                                                                        currentName = icon.filename.charAt(0).toUpperCase() + icon.filename.slice(1).replace('.svg','')">
                                                                            <svg class="h-11 w-8 fill-stroke text-green-700 hover:text-blue-500"
                                                                                fill="none" viewBox="0 4 24 24"
                                                                                stroke="currentColor">
                                                                                <path stroke-linecap="round"
                                                                                    stroke-linejoin="round"
                                                                                    stroke-width="2"
                                                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                                                </path>
                                                                                @if ($order->order_status == 3)
                                                                                    <title>تعديل الطلب</title>
                                                                                @endif
                                                                            </svg>
                                                                        </div>
                                                                    </div>

                                                                </a>

                                                                <a href="#"
                                                                    onclick="deleteOrder({{ $order->id }})"
                                                                    class="fill-stroke text-red-500 hover:text-blue-500 rounded-full {{ $order->order_status != 3 ? 'cursor-not-allowed opacity-50' : '' }}">
                                                                    <div
                                                                        @if ($order->order_status == 3) x-show="pack === icon.pack || pack === 'all'" class="flex flex-grow-0 p-2 transition duration-150 ease-in-out transform dark:bg-gray-800 bg:rounded  hover:rounded hover:scale-125 " @else class="mr-2.5 pl-1.5 pr-0.5  mt-2" @endif>
                                                                        <div class="w-8 h-8 mx-auto overflow-hidden"
                                                                            x-html="'<svg class=&quot;' + previewClasses + '&quot; ' + icon.svg"
                                                                            x-on:click="currentSVG = icon.svg;

                                                                                    $refs.code.value =  needsWeight(classColor) ?
                                                                                        '<svg class=&quot;' + classSize + ' ' + classColor + classColorWeight + '&quot; ' + icon.svg :
                                                                                        '<svg class=&quot;' + classSize + ' ' + classColor +  '&quot; ' + icon.svg;

                                                                                    $refs.code1.innerHTML  = $refs.code.value;

                                                                                    currentName = icon.filename.charAt(0).toUpperCase() + icon.filename.slice(1).replace('.svg','')">
                                                                            <svg class="h-8 w-8 fill-stroke text-red-600 hover:text-blue-500"
                                                                                viewBox="0 0 24 24" fill="none"
                                                                                stroke="currentColor" stroke-width="2"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round">
                                                                                <circle cx="12" cy="12"
                                                                                    r="10"></circle>
                                                                                <line x1="15" y1="9"
                                                                                    x2="9" y2="15">
                                                                                </line>
                                                                                <line x1="9" y1="9"
                                                                                    x2="15" y2="15">
                                                                                </line>
                                                                                @if ($order->order_status == 3)
                                                                                    <title>حذف الطلب</title>
                                                                                @endif
                                                                            </svg></div>
                                                                    </div>
                                                                </a>



                                                                <a href="{{ route('OrderManagment.show', [$order->id, $order->job_sekeer->user->id]) }}"
                                                                    class="fill-stroke text-red-500 hover:text-blue-500 rounded-full ">
                                                                    <div x-show="pack === icon.pack || pack === 'all'"
                                                                        class="flex flex-grow-0 p-2 transition duration-150 ease-in-out transform dark:bg-gray-800 bg:rounded  hover:rounded hover:scale-125 ">
                                                                        <div class="w-8 h-8 mx-auto overflow-hidden"
                                                                            x-html="'<svg class=&quot;' + previewClasses + '&quot; ' + icon.svg"
                                                                            x-on:click="currentSVG = icon.svg;

                                                                                    $refs.code.value =  needsWeight(classColor) ?
                                                                                        '<svg class=&quot;' + classSize + ' ' + classColor + classColorWeight + '&quot; ' + icon.svg :
                                                                                        '<svg class=&quot;' + classSize + ' ' + classColor +  '&quot; ' + icon.svg;

                                                                                    $refs.code1.innerHTML  = $refs.code.value;

                                                                                    currentName = icon.filename.charAt(0).toUpperCase() + icon.filename.slice(1).replace('.svg','')">
                                                                            <svg class="h-8 w-8 fill-stroke text-sky-800  hover:text-blue-500"
                                                                                width="24" height="24"
                                                                                viewBox="0 0 24 24" stroke-width="2"
                                                                                stroke="currentColor" fill="none"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round">
                                                                                <path stroke="none" d="M0 0h24v24H0z">
                                                                                </path>
                                                                                <circle cx="5" cy="12"
                                                                                    r="1"></circle>
                                                                                <circle cx="12" cy="12"
                                                                                    r="1"></circle>
                                                                                <circle cx="19" cy="12"
                                                                                    r="1"></circle>
                                                                                <title>تفاصيل الطلب</title>
                                                                            </svg>
                                                                        </div>
                                                                    </div>
                                                                </a>

                                                            </div>


                                                        </td>







                                                    </tr>
                                                {{-- @endif --}}
                                            @endforeach
                                        </tbody>
                                    </table>

                                </div>

                            @endif

                        </div>

                    </div>

                </div>
            </div>




        <div id="myModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden">
            <div class="bg-white p-5 rounded-lg shadow-lg w-1/3">
                <h6 class="font-medium flex justify-center mb-2">التفاصيل</h6>
                <form id="updateForm" method="POST">
                    @csrf
                    @method('PUT')
                    <textarea dir="rtl" id="detailsTextarea" name="details" class="w-full h-32 p-2 border rounded"></textarea>
                    <div class="flex justify-center mt-2">
                        <button type="button" id="closeModal"
                            class="font-medium bg-red-700 text-white px-4 py-2 rounded-lg hover:bg-red-500">إغلاق</button>
                        <button type="submit"
                            class="font-medium bg-sky-800 dark:bg-gray-800 text-white px-4 py-2 rounded-lg hover:bg-blue-600 ml-2">تعديل</button>
                    </div>
                </form>
            </div>
        </div>

        <div id="deleteModal" tabindex="-1" aria-hidden="true"
            class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden">
            <div class="relative p-4 w-full max-w-md h-full md:h-auto">
                <!-- Modal content -->
                <div class="relative p-4 text-center bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                    {{-- <button type="button" class="text-gray-400 absolute top-2.5 right-2.5 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-toggle="deleteModal"> --}}

                    {{-- <span class="sr-only">Close modal</span>  --}}
                    {{-- </button> --}}
                     <svg class="text-gray-400 dark:text-gray-500 w-11 h-11 mb-3.5 mx-auto" aria-hidden="true"
                        fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <p class="mb-4 text-gray-500 dark:text-gray-300">هل تريد حذف هذا الطلب؟</p>

                    <form id="deleteForm" dir="rtl" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="flex justify-center items-center space-x-4">
                            <button type="submit" id="confirm"
                                class="font-medium bg-sky-800 dark:bg-gray-800 text-white px-4 py-2 rounded-lg hover:bg-blue-600 ml-2">تأكيد</button>
                            <button type="button" id="deleteModalButton"
                                class="font-medium bg-red-700 text-white px-4 py-2 rounded-lg hover:bg-red-500">إغلاق</button>
                        </div>

                </div>
            </div>
        </div>
@endif



        @if ($user_type == 'company')
        <div class="py-12 bg-cyan-700 h-screen rounded-lg">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8" dir="rtl">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        @if ($no_orders_company)
                            <div class="flex justify-center items-center">
                                <h6 dir="rtl" class="font-bold text-3xl text-center bg-cyan-700 inline rounded-lg text-white leading-tight">
                                    لا توجد طلبات مقدمة على إعلاناتك
                                </h6>
                            </div>
                        @else
                            <form action="{{ route('OrderManagment.update_company') }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                                    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                                        <thead class="bg-sky-800 text-white uppercase dark:text-gray-400 text-base">
                                            <tr>
                                                <th scope="col" class="px-6 py-3">إسم الإعلان</th>
                                                <th scope="col" class="px-6 py-3">تاريخ التقديم</th>
                                                <th scope="col" class="px-6 py-3">البريد الإلكتروني</th>
                                                <th scope="col" class="px-6 py-3">حالة الطلب</th>
                                                <th scope="col" class="px-6 py-3">نوع المقابلة</th>
                                                <th scope="col" class="px-8 py-3">العمليات</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($orders_company as $order)
                                                {{-- @if ($order->is_active == 1) --}}
                                                    <tr class="border-b border-gray-200 dark:border-gray-700">
                                                        <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap bg-gray-50 dark:text-white dark:bg-gray-800">
                                                            {{ $order->announcement->announcement_name }}
                                                        </td>
                                                        <td class="px-6 py-4">{{ $order->created_at->format('Y-m-d') }}</td>
                                                        <td class="px-6 py-4 bg-gray-50 dark:bg-gray-800">
                                                            {{ $order->job_sekeer->user->email }}
                                                        </td>
                                                        <td>
                                                            <select
                                                                name="orders[{{ $order->id }}][order_status]"
                                                                class="rounded-md border-sky-700"
                                                                onchange="updateOptions({{ $order->id }})"
                                                            >
                                                                <option value="3" disabled {{ $order->order_status == 3 ? 'selected' : '' }}>اختر</option>
                                                                <option value="1" {{ $order->order_status == 1 ? 'selected' : '' }}>قبول مبدئي</option>
                                                                <option value="2" {{ $order->order_status == 2 ? 'selected' : '' }}>قبول نهائي</option>
                                                                <option value="0" {{ $order->order_status == 0 ? 'selected' : '' }}>رفض الطلب</option>
                                                            </select>
                                                        </td>
                                                        <td class="px-6 py-4 bg-gray-50 dark:bg-gray-800">
                                                            <select
                                                                name="orders[{{ $order->id }}][interview_type]"
                                                                id="interview_type_{{ $order->id }}"
                                                                class="rounded-md border-sky-700"
                                                            >
                                                                <option  disabled selected>إختر</option>
                                                                <option value="0" {{ $order->interview_type == 0 ? 'selected' : '' }}>عن بعد</option>
                                                                <option value="1" {{ $order->interview_type == 1 ? 'selected' : '' }}>مقابلة شخصية</option>
                                                            </select>
                                                        </td>
                                                        <td class="px-6 py-4">
                                                            <div class="flex justify-between w-1/2">
                                                                <input
                                                                    type="checkbox"
                                                                    name="selected_orders[]"
                                                                    value="{{ $order->id }}"
                                                                    class="w-4 h-4 mt-2 mr-2 bg-sky-400 border-gray-300 rounded focus:ring-blue-500"
                                                                >
                                                                <a href="{{ route('OrderManagment.show', [$order->id, $order->job_sekeer->user->id]) }}"
                                                                    class="fill-stroke text-red-500 hover:text-blue-500 rounded-full mr-4">
                                                                    <svg class="h-8 w-8 fill-stroke text-sky-800 hover:text-blue-500"
                                                                        width="24" height="24" viewBox="0 0 24 24"
                                                                        stroke-width="2" stroke="currentColor" fill="none"
                                                                        stroke-linecap="round" stroke-linejoin="round">
                                                                        <path stroke="none" d="M0 0h24v24H0z"></path>
                                                                        <circle cx="5" cy="12" r="1"></circle>
                                                                        <circle cx="12" cy="12" r="1"></circle>
                                                                        <circle cx="19" cy="12" r="1"></circle>
                                                                        <title>تفاصيل الطلب</title>
                                                                    </svg>
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                {{-- @endif --}}
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="flex justify-end -ml-2">
                                    <button type="submit" class="focus:outline-none hover:bg-sky-700 text-gray-50 bg-sky-800 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2">
                                        تعديل الطلبات المختارة
                                    </button>
                                </div>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif


     @else
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-center">
            صلاحيات
        </h2>
    </x-slot>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900">
            <h6 dir="rtl" class="font-bold text-3xl text-center  text-blue-900 leading-tight">ليس لديك
                الصلاحية للدخول الى صفحة الطلبات</h6>
        </div>
    </div>
@endif


    @section('js')
    <script>
        function updateOptions(orderId) {
            const orderStatus = document.querySelector(`select[name="orders[${orderId}][order_status]"]`).value;
            const interviewType = document.querySelector(`#interview_type_${orderId}`);

            if (orderStatus === '0' || orderStatus === '2') {
                interviewType.disabled = true;
                interviewType.value = '';
            } else {
                interviewType.disabled = false;
            }
        }

        // Initialize on page load
        document.querySelectorAll('[name^="orders["][name$="[order_status]"]').forEach(select => {
            const orderId = select.name.match(/\[(.*?)\]\[/)[1];
            updateOptions(orderId);
        });
    </script>
    @endsection

<script>
const Messages = document.getElementById('message');

if (Messages) {
    // إخفاء الرسالة بعد 5 ثوانٍ
    setTimeout(() => {
        Messages.style.display = 'none';
    }, 5000);
}

  // الحصول على العناصر
  const modal = document.getElementById('myModal');
            const closeModal = document.getElementById('closeModal');
            const detailsTextarea = document.getElementById('detailsTextarea');
            const updateForm = document.getElementById('updateForm');

            // فتح النافذة المنبثقة
            function orderDetails(order_id, details, announcement_id) {
                updateForm.action = `/OrderManagment/update/${order_id}/${announcement_id}`;
                detailsTextarea.value = details;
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


            //جزئية نموذج الحذف
            const deleteModal = document.getElementById('deleteModal');
            const closeModalButton = document.getElementById('deleteModalButton');
            let deleteForm = document.getElementById('deleteForm');

            function deleteOrder(id) {
                deleteForm.action = `/OrderManagment/delete/${id}`;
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
                }
            });

    </script>

</x-app-layout>
