
<x-app-layout>
    <x-slot name="header">
        <h2 class="bg-cyan-700 w-40 mx-auto px-4 py-2 rounded-lg font-semibold text-xl text-white leading-tight flex justify-center">
            تفاصيل الطلب
        </h2>
    </x-slot>



{{-- <div class="bg-cyan-700"> --}}
<div class="py-12 min-h-screen bg-cyan-700 rounded-lg">
    <div class="max-w-7xl  mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 ">



                    <div class="w-full mx-auto " dir="rtl">
                     @if($user_type=="company")

                     <div class="flex">
                        <div class="mb-5 w-1/2 ml-10">
                            <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">الإسم الشخصي</label>
                            <input type="text" name="name" id="name" value="{{ $user->name }}" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"  disabled>

                        </div>

                        <div class="mb-5 w-1/2">
                            <label for="user_name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">اسم المستخدم</label>
                            <input type="text" name="user_name" id="user_name" value="{{ $user->user_name }}" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"  disabled>

                        </div>
                    </div>

                    <div class="flex">
                        <div class="mb-5 w-1/2 ml-10 ">
                            <label for="address"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">العنوان</label>
                            <input type="text" id="address" value="{{$user->location}}"
                                class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"
                                 disabled >
                        </div>

                        <div class="mb-5 w-1/2">
                            <label for="phone"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">رقم
                                الهاتف</label>
                            <input type="text" id="phone" value="{{$user->phone_number}}"
                                class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"
                                disabled>
                        </div>

                    </div>



                    <div class="flex">

                        <div class="mb-5 w-1/2 ml-10">
                            <label for="birthdate"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">تاريخ
                                الميلاد</label>
                            <input type="text" id="birthdate" value="{{$user->date}}"
                                class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"
                                placeholder="2024/2/7" disabled >
                        </div>

                        <div class="mb-5 w-1/2">
                            <label for="email" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">البريد الإلكتروني</label>
                            <input type="email" name="email" id="email" value="{{ $user->email }}" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" placeholder="m@gmail.com"disabled >

                        </div>

                    </div>

                    {{-- <div class="flex">

                        <div class="mb-5 w-1/2 ml-10">
                            <label for="created_at"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">تاريخ
                                إنشاء الطلب</label>
                            <input type="text" id="created_at" value="{{ $user->created_at->format('Y-m-d')}}"
                                class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"
                                disabled />
                        </div>

                        <div class="mb-5 w-1/2">
                            <label for="updated_at"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">تاريخ
                                تعديل الطلب</label>
                            <input type="text" id="updated_at" value="{{$user->updated_at ? $user->updated_at->format('Y-m-d') : ''}}"
                                class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"
                                 disabled />
                        </div>
                    </div> --}}
            </div>


            {{-- <div class="mb-5 flex flex-col items-end">
                <div class="w-full text-right mb-2">
                    <label for="CV" class="block text-sm font-medium text-gray-900 dark:text-white">
                        السيرة الذاتية
                    </label>
                </div>
                <div class="file-input-container w-full flex justify-end">
                    <input class="file-input-sm w-full max-w-xs text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400"
                           id="CV"
                           type="file"  disabled>
                </div>
            </div> --}}
        @endif


                 <div class="w-full mx-auto" dir="rtl">
                    <label for="details" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">التفاصيل</label>

                    <textarea id="details" name="details"
                              class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"
                              rows="5" disabled>{{$order->details}}</textarea>


                    <br>

                 @if($user_type=="company")
                    <a href="{{ route('CommunicationManagment.chat', $user->id) }}"
                    class=" text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5  ml-2 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                     تواصل معه
                    </a>

                    <a id="file_link" href="{{ $user->file_path ? asset('storage/'.$user->file_path) : '#' }}" target="_blank"  class="{{ $user->file_path ? '' : 'hidden' }} mr-2  text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5  ml-2 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800" >
                        السيرة الذاتية
                   </a>
                 @endif

                    <a href="{{ route('OrderManagment.index') }}"
                       class="mr-2 text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5  ml-2 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                        الرجوع
                    </a>
                </div>
            </div>
        </div>
    </div>
{{-- </div> --}}

                </x-app-layout>
