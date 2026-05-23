



<x-app-layout>


    <x-slot name="header" >
        <h2 dir="rtl" class="bg-cyan-700 w-36 mx-auto px-4 py-2 rounded-lg font-semibold text-white text-xl  leading-tight flex justify-center">
            تعديل الإعلان
        </h2>
    </x-slot>

   <div class="py-12 bg-cyan-700 rounded-lg" >
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 ">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 ">


                <form class="w-full mx-auto " dir="rtl"  action="{{ route('AnnouncementManagment.update',$announcement->id) }}" method="POST"  enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="flex">
                        <div class="mb-5 w-1/2 ml-10">
                            <label for="announcement_name"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">عنوان
                                الاعلان</label>
                            <input type="text" name="announcement_name" id="announcement_name" value="{{$announcement->announcement_name}}"
                                class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"
                                oninput="hideErrorMessage('announcement_name-error')"
                                />

                                @error('announcement_name')
                                <p id="announcement_name-error" class="text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-5 w-1/2 ">
                            <label for="specialization_id"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                التخصص</label>

                            <select id='specialization_id'  name="specialization_id" label="Select Version" class=" bg-gray-50 w-full rounded-md flex  border-gray-300  " >

                                  @foreach($specializations as $specialization)
                                    <Option value="{{ $specialization->id }}"  {{ $announcement->specialization_id ==  $specialization->id ? 'selected' : '' }}>{{$specialization->specialization_name}}</Option>
                                  @endforeach
                             </select>

                            @error('specialization_id')
                                <p class="text-red-600">{{ $message }}</p>
                            @enderror
                    </div>


                    </div>


                    <div class="flex">
                        <div class="mb-5 w-1/2 ml-10">
                            <label for="work_details"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">تفاصيل العمل
                        </label>

                        <textarea rows="4" id="work_details" name="work_details"
                            class="shadow-sm  bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"
                            placeholder="مثلا  مهندس بخبرة 5 سنين">{{$announcement->work_details}}</textarea>
                        </div>

                        <div class="mb-5 w-1/2">
                            <label for="skill_experience"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">المهارة والخبرة
                        </label>

                        <textarea rows="4" id="skill_experience" name="skill_experience"
                            class="shadow-sm  bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"
                            placeholder="كتابة المهارة والخبرة">{{$announcement->skill_experience}}</textarea>
                        </div>
                    </div>

                    <div class="flex">
                        <div class="mb-5 w-1/2 ml-10">
                            <label for="work_environment "
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">بيئة
                                العمل</label>

                            <Select id='work_environment'  name="work_environment" label="Select Version" class=" bg-gray-50 w-full rounded-md flex  border-gray-300  " oninput="hideErrorMessage('work_environment-error')"  onchange="update_work_place()">
                                <Option value="1" {{ $announcement->work_environment == 1 ? 'selected' : '' }}>مكتبي</Option>
                                <Option value="0" {{ $announcement->work_environment == 0 ?'selected' : '' }}>عن بعد</Option>
                                <Option value="2" {{ $announcement->work_environment == 2 ? 'selected' : '' }}>أيا كان</Option>
                             </Select>

                            @error('work_environment')
                            <p id="work_environment-error" class="text-red-600">{{ $message }}</p>
                        @enderror
                        </div>

                        <div class="mb-5 w-1/2 ">
                            <label for="work_place"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">مكان العمل
                           </label>

                           <input type="text" id="work_place" name="work_place" value="{{$announcement->work_place}}"
                            class=" shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-sky-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light"
                            oninput="hideErrorMessage('work_place-error')"
                            >

                            @error('work_place')
                              <p id="work_place-error" class="text-red-600">{{ $message }}</p>
                            @enderror



                        </div>
                </div>

                <div class="flex items-center justify-center w-full">
                    <label for="dropzone-file"
                        id="dropzone-label"
                        class="flex flex-col items-center justify-center w-full h-64 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50  dark:bg-gray-700 hover:bg-gray-200 dark:border-gray-600 dark:hover:border-gray-500 bg-cover bg-center"
                        data-loaded="{{ $announcement->picture_path ? asset('storage/'.$announcement->picture_path) : '' }}"
                        style="background-size: contain; background-repeat: no-repeat; background-position: center;">

                        <div class="w-full flex justify-between p-2 ">
                            <span></span> <!-- عنصر فارغ لدفع X إلى اليسار -->
                            <div id="remove-image" class=" cursor-pointer mb-56 hidden" onclick="removeImageIcon(event)">
                                <svg class="h-8 w-8 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>

                            </div>
                        </div>

                        <div id="placeholder" class="flex flex-col items-center justify-center pt-5 pb-6">
                            <svg class="w-20 h-20 mb-4 text-gray-500 dark:text-gray-400"
                                xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2" />
                            </svg>
                            <p class="mb-2 text-sm text-gray-500 dark:text-gray-400"><span class="font-semibold">إضغط لتحميل صورة الإعلان</span> أو إسحب الصورة وضعها هنا</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">...,PNG,JPG</p>
                        </div>

                        <input id="dropzone-file" type="file" name="picture" class="hidden" accept="image/*" onchange="previewImage(event)" >
                    </label>

                </div>
                    @error('picture')
                         <p id="picture-error" class="text-red-600 flex justify-center items-center">{{ $message }}</p>
                    @enderror

                    <div align="center">
                        <p id="picture-error-drop" class="text-red-600 " style="display: none;">يجب اختيار صورة فقط</p>
                    </div>

                    <button type="submit"
                        class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 mt-4 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">تعديل
                    </button>
                </form>
            </div>
        </div>
    </div>
 </div>
</div>

<script>

function update_work_place() {
            const workEnvironment = document.getElementById('work_environment').value;
            const workPlace = document.getElementById('work_place');

            if (workEnvironment === '0') {
                     workPlace.disabled = true;
                     workPlace.value = '';
            } else {
                     workPlace.disabled = false;
            }
        }

    function hideErrorMessage(errorId) {
          const errorElement = document.getElementById(errorId);
          if (errorElement) {
              errorElement.style.display = 'none'; // إخفاء الرسالة
          }}

   function showErrorMessageOfPic() {
         const errorElement = document.getElementById('picture-error-drop');

         errorElement.style.display = 'block'; // إظهار الرسالة

         setTimeout(() => {
             errorElement.style.display = 'none';
          }, 5000);}


const dropzoneLabel = document.getElementById('dropzone-label');
const dropzoneInput = document.getElementById('dropzone-file');
const placeholder = document.getElementById('placeholder');
// const imagePreview = document.getElementById('image-preview');
const removeImage = document.getElementById('remove-image');


function displayImage(imageSrc){

if(imageSrc){
    dropzoneLabel.style.backgroundImage = `url(${imageSrc})`;
}else{

    dropzoneLabel.style.backgroundImage = `url('${loadedImage}')`;
}

    placeholder.style.display = 'none'; // إخفاء النصوص الافتراضية
     removeImage.classList.remove('hidden');
     hideErrorMessage('picture-error-drop');
}

window.onload = function() {
    const loadedImage = dropzoneLabel.getAttribute('data-loaded');
    if (loadedImage) {
        displayImage();
    }
};

// عرض الصورة عند اختيارها بالنقر
function previewImage(event) {
    const file = event.target.files[0];
    if (file && file.type.startsWith('image/')) {
        const reader = new FileReader();
        reader.onload = function (e) {
            displayImage(e.target.result);

        };
        reader.readAsDataURL(file);
    }else{
        showErrorMessageOfPic();
    }
}

// إضافة تأثير عند السحب
dropzoneLabel.addEventListener('dragover', (e) => {
    e.preventDefault(); // منع السلوك الافتراضي
    dropzoneLabel.style.borderColor = '#3b82f6'; // تغيير لون الحدود إلى الأزرق
    dropzoneLabel.style.backgroundColor = '#dbeafe'; // تغيير لون الخلفية إلى الأزرق الفاتح
});

dropzoneLabel.addEventListener('dragleave', () => {
    dropzoneLabel.style.borderColor = '#d1d5db'; // إعادة لون الحدود إلى الرمادي
    dropzoneLabel.style.backgroundColor = ''; // إعادة لون الخلفية الافتراضي
});

// معالجة الصورة عند الإفلات
dropzoneLabel.addEventListener('drop', (e) => {


    e.preventDefault(); // منع السلوك الافتراضي
    dropzoneLabel.style.borderColor = '#d1d5db'; // إعادة لون الحدود إلى الرمادي
    dropzoneLabel.style.backgroundColor = ''; // إعادة لون الخلفية الافتراضي

    const file = e.dataTransfer.files[0]; // الحصول على الملف المسحوب
    if (file && file.type.startsWith('image/')) {
        // تعيين الملف إلى حقل الإدخال المخفي
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(file);
        dropzoneInput.files = dataTransfer.files;

        // عرض الصورة في منطقة الإسقاط
        const reader = new FileReader();
        reader.onload = function (e) {
            displayImage(e.target.result);

        };
        reader.readAsDataURL(file);
    }else{
        showErrorMessageOfPic();
    }
});

function removeImageIcon(event) {
    // event.stopPropagation(); // منع تأثير النقر على منطقة التحميل
    event.preventDefault();

    dropzoneLabel.style.backgroundImage = 'none';
    placeholder.style.display = 'flex';
    dropzoneInput.value = '';
    removeImage.classList.add('hidden');
}
  </script>

</x-app-layout>

