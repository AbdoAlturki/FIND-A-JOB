

<x-app-layout>
    <x-slot name="header" >
        <h2 dir="rtl" class="bg-cyan-700 w-28 mx-auto px-4 py-2 rounded-lg font-semibold text-xl text-white leading-tight flex justify-center ">
            {{ __('التخصصات') }}
        </h2>
    </x-slot>


    <div class="py-12 bg-cyan-700 rounded-lg" >
    @if (session('success'))
        <p class="message bg-green-700 text-white text-center p-2 rounded-lg">
            {{ session('success') }}
        </p>
    @elseif (session('error'))
        <p class="message bg-red-700 text-white text-center p-2 rounded-lg">
            {{ session('error') }}
        </p>
    @endif

    <form class="w-full  mx-auto  mb-10" action="{{ route('Specialization.search') }}" method="POST" dir="rtl">  @csrf
        <label for="default-search" class="mb-2 text-sm font-medium text-gray-900 sr-only dark:text-white">البحث</label>
        <div class="relative">
            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                </svg>
            </div>
            <input type="search" name="search" id="default-search" class="block w-full p-4 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="إبحث بإسم التخصص"  />
            <button type="submit" class="absolute end-2.5 bottom-2.5 focus:outline-none hover:bg-sky-700 text-gray-50 bg-sky-800 focus:ring-4 font-medium rounded-lg text-sm px-4 py-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">بحث</button>
        </div>
    </form>

    {{-- <div class="ml-40 mb-2 " dir="ltr">
           <a href="#"  onclick="CreateSpecializationName()"
           class=" bg-green-700 text-white  hover:bg-blue-500 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5  mt-4  text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">إضافة  تخصص
          </a>
     </div> --}}


        <div class="max-w-7xl h-96 mx-auto sm:px-6 lg:px-8 bg-cyan-700 rounded-lg" dir="rtl">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900" >



                        <div class="relative overflow-x-auto shadow-md sm:rounded-lg mt-1.5">
                            <table class="w-full  text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                                <thead class=" bg-sky-800 text-white uppercase dark:text-gray-400 text-base">
                                    <tr>
                                        <th class="py-2 px-4 ">#</th>
                                        <th class="py-2 px-4 ">التخصص</th>
                                        <th class="py-2 px-4 ">العمليات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                   @foreach ($specializations as $specialization)
                                   <tr class="border-b border-gray-200 dark:border-gray-700">
                                    <td class="py-2 px-4  bg-gray-50 dark:bg-gray-800">{{ $specialization->id}}</td>
                                    <td class="py-2 px-4  ">{{ $specialization->specialization_name}}</td>



                                    <td class="py-2 px-4  bg-gray-50 dark:bg-gray-800">
                                      <div class=" flex justify-between w-1/4">

                                        <a href="#" id="openModal" onclick="UpdateSpecializationName({{$specialization->id}},{{json_encode($specialization->specialization_name)}})" class="text-blue-500 underline">
                                            <div x-show="pack === icon.pack || pack === 'all'" class="flex flex-grow-0 p-2 transition duration-150 ease-in-out transform dark:bg-gray-800 bg:rounded  hover:rounded hover:scale-125 ">
                                                <div class="w-8 h-8 mx-auto overflow-hidden" x-html="'<svg class=&quot;' + previewClasses + '&quot; ' + icon.svg" x-on:click="currentSVG = icon.svg;

                                                                                $refs.code.value =  needsWeight(classColor) ?
                                                                                    '<svg class=&quot;' + classSize + ' ' + classColor + classColorWeight + '&quot; ' + icon.svg :
                                                                                    '<svg class=&quot;' + classSize + ' ' + classColor +  '&quot; ' + icon.svg;

                                                                                $refs.code1.innerHTML  = $refs.code.value;

                                                                                currentName = icon.filename.charAt(0).toUpperCase() + icon.filename.slice(1).replace('.svg','')">
                                                                                <svg class="h-11 w-8 fill-stroke text-green-700 hover:text-blue-500" fill="none" viewBox="0 4 24 24" stroke="currentColor">
                                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                                                    <title>تعديل التخصص</title>
                                                                                  </svg></div>
                                             </div>

                                        </a>

                                        <a href="#"  onclick="deleteSpecialization({{$specialization->id}})" class="fill-stroke text-red-500 hover:text-blue-500 rounded-full " >
                                            <div x-show="pack === icon.pack || pack === 'all'" class="flex flex-grow-0 p-2 transition duration-150 ease-in-out transform dark:bg-gray-800 bg:rounded  hover:rounded hover:scale-125 ">
                                                <div class="w-8 h-8 mx-auto overflow-hidden" x-html="'<svg class=&quot;' + previewClasses + '&quot; ' + icon.svg" x-on:click="currentSVG = icon.svg;

                                                                                $refs.code.value =  needsWeight(classColor) ?
                                                                                    '<svg class=&quot;' + classSize + ' ' + classColor + classColorWeight + '&quot; ' + icon.svg :
                                                                                    '<svg class=&quot;' + classSize + ' ' + classColor +  '&quot; ' + icon.svg;

                                                                                $refs.code1.innerHTML  = $refs.code.value;

                                                                                currentName = icon.filename.charAt(0).toUpperCase() + icon.filename.slice(1).replace('.svg','')"><svg class="h-8 w-8 fill-stroke text-red-600 hover:text-blue-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                     <circle cx="12" cy="12" r="10"></circle>
                                                                                       <line x1="15" y1="9" x2="9" y2="15"></line>
                                                                                     <line x1="9" y1="9" x2="15" y2="15"></line>

                                                                                     <title>حذف التخصص</title>

                                                                                    </svg></div>
                                            </div>
                                        </a>
                                      </div>
                                    </td>
                                </tr>
                                   @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mb-2  flex justify-center items-center w-full mx-auto " dir="ltr">
                            <a href="#"  onclick="CreateSpecializationName()"
                            class=" bg-green-700 text-white  hover:bg-blue-500 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5  mt-4 w-full  text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">إضافة  تخصص
                           </a>
                      </div>
                    </div>

                </div>
            </div>
        </div>
    {{-- </div> --}}

    <div id="myModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden">
        <div class="bg-white p-5 rounded-lg shadow-lg w-1/3">
            <h6 class="font-medium flex justify-center mb-2">التخصص</h6>

            <form id="updateForm" dir="rtl" method="POST">
                @csrf
                {{-- @method('PUT') --}}
                <input type="hidden" id="methodField" name="_method" value="POST"> <!-- الحقل المخفي لتحديد طريقة الطلب -->
                <textarea oninvalid="this.setCustomValidity('الرجاء إدخال إسم التخصص ')"
                 oninput="this.setCustomValidity(''); if (!this.value) this.setCustomValidity('الرجاء إدخال إسم التخصص ');"
                 dir="rtl" id="specializationTextarea" name="specialization_name" class="w-full h-32 p-2 border rounded"
                 required></textarea>

                <div class="flex justify-center mt-2">
                    <button type="submit" id="confirm" class="font-medium bg-sky-800 dark:bg-gray-800 text-white px-4 py-2 rounded-lg hover:bg-blue-600 ml-2"></button>
                    <button type="button" id="closeModal" class="font-medium bg-red-700 text-white px-4 py-2 rounded-lg hover:bg-red-500">إغلاق</button>
                 </div>
            </form>
        </div>
    </div>

    {{-- <!-- Modal toggle -->
<div class="flex justify-center m-5">
    <button id="deleteButton" data-modal-target="deleteModal" data-modal-toggle="deleteModal" class="block text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800" type="button">
    Show delete confirmation
    </button>
</div> --}}

<!-- Main modal -->
<div id="deleteModal" tabindex="-1" aria-hidden="true" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden">
    <div class="relative p-4 w-full max-w-md h-full md:h-auto">
        <!-- Modal content -->
        <div class="relative p-4 text-center bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
            {{-- <button type="button" class="text-gray-400 absolute top-2.5 right-2.5 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-toggle="deleteModal"> --}}

                {{-- <span class="sr-only">Close modal</span> --}}
            {{-- </button> --}}
            <svg class="text-gray-400 dark:text-gray-500 w-11 h-11 mb-3.5 mx-auto" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
            <p class="mb-4 text-gray-500 dark:text-gray-300">هل أنت متأكد من حذفك لهذا التخصص؟</p>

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



    <script>
        // الحصول على العناصر
        const modal = document.getElementById('myModal');
        const closeModal = document.getElementById('closeModal');
        const confirm = document.getElementById('confirm');
        const specializationTextarea = document.getElementById('specializationTextarea');
        let updateForm = document.getElementById('updateForm');

        // فتح النافذة المنبثقة
        function UpdateSpecializationName(id, specialization) {
            updateForm.action = `/specialization/update/${id}`;
            specializationTextarea.value = specialization;
            methodField.value = 'PUT';
            confirm.innerText ='تعديل';
            modal.classList.remove('hidden');
        }

        function CreateSpecializationName(){
            updateForm.action = `/specialization/store`;
            specializationTextarea.value = '';
            methodField.value = 'POST';
            confirm.innerText ='إضافة';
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

        function deleteSpecialization(id) {
            deleteForm.action = `/specialization/delete/${id}`;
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

        document.addEventListener('DOMContentLoaded', function () {
            const message = document.querySelector('.message');

        if (message) {
            setTimeout(() => {
            message.style.display = 'none';
        }, 5000);
         }
        });
    </script>


</x-app-layout>
