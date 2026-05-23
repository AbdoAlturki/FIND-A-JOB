




<x-app-layout>
    <x-slot name="header">
        <h2 class="bg-cyan-700 w-44 mx-auto px-4 py-2 rounded-lg font-semibold text-xl text-white leading-tight flex justify-center" dir="rtl">
            المزيد عن الإعلان
        </h2>
    </x-slot>

    <div class="py-12  bg-cyan-700 rounded-lg" >

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 ">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-6   rounded-lg">
                <div class="p-6 text-gray-900   rounded-lg">
                <div class="w-full mx-auto  rounded-lg" dir="rtl">


                        <div class="flex">
                            <div class="mb-5 w-1/2 ml-10">
                                <label for="Work_details"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">تفاصيل العمل
                            </label>

                            <textarea rows="4" id="work_details" name="work_details"
                                class="shadow-sm mb-2 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"
                              disabled >{{  $announcement->work_details }}</textarea>
                            </div>

                            <div class="mb-5 w-1/2">
                                <label for="skill_experience"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">المهارة والخبرة
                               </label>

                            <textarea rows="4" id="skill_experience" name="skill_experience"
                                class="shadow-sm mb-2 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"
                                disabled >{{$announcement->skill_experience }}</textarea>
                            </div>
                          </div>

                          <div class="flex">
                            <div class="mb-5 w-1/2 ml-10">
                                <label for="created_at" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">تاريخ إنشاء الاعلان</label>
                                <input type="text" id="created_at" value="{{  $announcement->created_at->format('Y-m-d') }}" name="created_at" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" disabled>
                            </div>

                            <div class="mb-5 w-1/2">
                                <label for="updated_at" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">تاريخ تعديل الاعلان</label>
                                <input type="text" id="updated_at" value="{{  $announcement->updated_at ? $announcement->updated_at->format('Y-m-d') : '' }}" name="updated_at" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" disabled>
                            </div>
                        </div>






                        <div class="flex items-center justify-center w-full mt-3 mb-5">
                            <label for="dropzone-file" class="flex flex-col items-center justify-center w-full h-64 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 dark:hover:bg-gray-800 dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                    <svg class="w-60 h-20 mb-4 text-gray-500 dark:text-gray-400 pl-20" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 2 40 10" width="50" height="50">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2"/>
                                    </svg>
                                    <p class="mb-2 text-sm text-gray-500 dark:text-gray-400"><span class="font-semibold">إضغط لتحميل السيرة الذاتية</span> أو إسحب الملف وضعه هنا</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">PNG, JPG, PDF</p>
                                </div>
                                <input id="dropzone-file" type="file" name="resume" class="hidden" disabled>
                            </label>
                        </div>

                        <form class="w-full mx-auto" dir="rtl" action="{{ route('AnnouncementManagmentEmployees.update', $announcement->id) }}" method="POST" >
                            @csrf
                            @method('PUT')


                        <div class="flex -mb-4">
                            <div class="mb-5 w-1/2 ml-10">
                                <label for="specialization" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">التخصص</label>
                                <input type="text" name="specialization" id="specialization" value="{{ $announcement->specialization->specialization_name }}" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" disabled>

                            </div>

                            <div class="mb-5 w-1/2 ">
                                <label for="announcement_status" class=" block mb-2 text-sm font-medium text-gray-900 dark:text-white">حالة الإعلان</label>
                                <Select id='announcement_status'  {{ $announcement->announcement_status == 3 ? 'disabled' : '' }}  name="announcement_status" label="Select Version" class=" bg-gray-50 w-full rounded-md flex  border-gray-300  " >

                                    <Option value="0"  class="hidden" {{ $announcement->announcement_status == 0 ? 'selected' : '' }}>معلق</Option>
                                    <Option value="1" {{ $announcement->announcement_status == 1 ? 'selected' : '' }}>مفعل</Option>
                                    <Option value="2" {{ $announcement->announcement_status == 2 ? 'selected' : '' }}>مرفوض</Option>
                                    <Option value="3" class="hidden" {{ $announcement->announcement_status == 3 ? 'selected' : '' }}>محذوف</Option>

                                </Select>
                            </div>
                        </div>
                        <input type="hidden" name="announcement_name" value="{{ $announcement->announcement_name}}">
                        <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 mt-4 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">تعديل</button>
                    </form>




                </div>
            </div>
        </div>
    </div>
</div>
</x-app-layout>
