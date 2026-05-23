

<x-app-layout>


<div class="flex h-screen overflow-hidden" dir="rtl">

    <!-- Sidebar -->
    <div class="w-1/4 bg-white border-r border-gray-300 ">
      <!-- Sidebar Header -->
      <header class="p-4 border-b border-gray-300 bg-cyan-700 rounded-lg text-white">
        <h1 class="text-2xl  font-semibold flex justify-center  items-center">المستخدمين</h1>
      </header>

      <form class="max-w-md mx-auto" action="{{ route('CommunicationManagment.search',Auth::user()->id) }}" method="POST" dir="rtl">  @csrf
        <label for="default-search" class="mb-2 text-sm font-medium text-gray-900 sr-only dark:text-white">البحث</label>
        <div class="relative">
            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                </svg>
            </div>
            <input type="search" name="search" id="default-search" class="block w-full p-4 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="إبحث بإسم المستخدم"  />
            <button type="submit" class=" absolute end-2.5 bottom-2.5 focus:outline-none hover:bg-sky-700 text-gray-50 bg-sky-800 focus:ring-4 font-medium rounded-lg text-sm px-4 py-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">بحث</button>
        </div>
    </form>
    <a class="flex ml-1 text-blue-500 underline visited:text-purple-600 " dir="ltr"  href="https://workspace.google.com/products/meet/" target="_blank">Google Meet</a>

      <!-- Contact List -->
      <div class="overflow-y-auto h-screen p-3 mb-9 pb-20 ">
        @foreach ($users as $user)
            {{-- @if($user->account_status == 1 && $user->id != Auth::user()->id) --}}
                <form class="max-w-md mx-auto mb-4" action="{{ route('CommunicationManagment.chat', $user->id) }}" method="POST">
                    @csrf
                    @method("GET")
                    {{-- <input type="hidden" name="chat_content" value="chat_content"> --}}
                    <button type="submit" class="flex items-center mb-4 cursor-pointer hover:bg-gray-100 p-2 rounded-md w-full text-left">
                        <div class="w-12 h-12 bg-gray-300 rounded-full mr-1 ml-3 ">

                            @if($user->picture_path ==null )
                            <img src="https://placehold.co/200x/ffa8e4/ffffff.svg?text=ʕ•́ᴥ•̀ʔ&font=Lato" alt="User Avatar" class="w-12 h-12 rounded-full">
                            @else
                            <img class="w-12 h-12 rounded-full" src="{{ asset('storage/' .$user->picture_path) }}" alt="User Image">
                            @endif
                        </div>

                        <div class="flex-1 text-right">
                            <h2 class="text-lg font-semibold ">{{ $user->user_name }}</h2>
                            <p class="text-gray-600">
                                @php $message_found = false; @endphp

                                @foreach ($messages_user as $message)
                                    @if ( (($message->receive_user_id == $user->id && $message->sender_user_id == Auth::user()->id) ||
                                        ($message->sender_user_id == $user->id && $message->receive_user_id == Auth::user()->id)) && $message->message_status==1)

                                        @if(!$message_found)
                                            {{ $message->message_content }}
                                            @php $message_found = true; @endphp
                                        @endif
                                    @endif
                                @endforeach

                                @if(!$message_found)
                                    لا توجد رسائل مرسلة
                                @endif
                            </p>
                        </div>
                    </button>
                </form>
            {{-- @endif --}}
        @endforeach
    </div>



        <div class="overflow-y-auto h-screen p-3 mb-9 pb-20">


        </div>
      </div>

      <!-- Main Chat Area -->
      <div class="flex-1">
          <!-- Chat Header -->
          <header class="bg-white pt-4 pb-4 text-white  flex justify-center items-center rounded-lg" >
            @if($user_name_title)
               <h1 class=" text-2xl font-semibold  bg-cyan-700 rounded-lg text-center py-2 inline pr-2 pl-2">{{$user_name_title}}</h1>
            @endif

          </header>

          <!-- Chat Messages -->
          <div class="flex-1 h-screen overflow-y-auto p-4 " id="chatMessages">
            @php
                $messages_user = $messages_user->sortBy('created_at');
                $message_chat = false;
            @endphp

            @foreach ($messages_user as $message)
                @if( Auth::user()->id == $message->sender_user_id && $selected_user_id == $message->receive_user_id )
                    @php

                    $message_chat = true;

                    //$messageLength = strlen($message->message_content);
                    // $rightOffset = $messageLength > 50 ? 0 : 20; // قم بتحديد الإزاحة حسب طول النص
                    @endphp



                    <div class="flex justify-start mb-4 cursor-default relative">
                        <div class="w-9 h-9 rounded-full flex items-center justify-center ml-2">

                            <img class="w-8 h-8 rounded-full"
                            src="{{ optional($message->sender)->picture_path ? asset('storage/' . $message->sender->picture_path) : 'https://placehold.co/200x/b7a8ff/ffffff.svg?text=ʕ•́ᴥ•̀ʔ&font=Lato' }}"
                            alt="User Image">
                        </div>

                        <div class="flex max-w-96 bg-indigo-500 text-white rounded-lg p-3 gap-3 message-content "  data-message-id="{{ $message->id }}">
                            <p>{!!$message->message_content!!}</p>
                        </div>

                        <div class="message-options hidden absolute  bg-white rounded-lg shadow-lg p-2 font-medium"  data-message-id="{{ $message->id }}">

                           <form action="{{ route('CommunicationManagment.delete', $message->id) }}" method="POST" class="inline">
                              @csrf
                              @method('PUT')
                              <button type="submit" class="text-red-500 px-2 py-1 hover:bg-red-100 rounded-lg ">
                                حذف
                            </button>
                           </form>

                           <a class="text-blue-500 px-2 py-1 hover:bg-blue-100 rounded-lg w-full edit" onclick="editMessage({{$message->id}},{{json_encode($message->message_content)}})">تعديل</a>
                        </div>

                    </div>

                @elseif( $selected_user_id == $message->sender_user_id && Auth::user()->id == $message->receive_user_id)
                    @php $message_chat = true; @endphp
                    <div class="flex  justify-end mb-4 cursor-default relative">

                        <div class="flex max-w-96 bg-white rounded-lg p-3 gap-3 message-content" data-message-id="{{ $message->id }}">
                            <p class="text-gray-700">{!!$message->message_content!!}</p>
                        </div>

                       <div class="w-9 h-9 rounded-full flex items-center justify-center mr-2">

                            <img class="w-8 h-8 rounded-full"
                            src="{{ optional($message->sender)->picture_path ? asset('storage/' . $message->sender->picture_path) : 'https://placehold.co/200x/b7a8ff/ffffff.svg?text=ʕ•́ᴥ•̀ʔ&font=Lato' }}"
                            alt="User Image">
                        </div>
                    </div>
                @endif
            @endforeach

             @if($message_chat == false && $user_name_title !="")
             <div class=" overflow-hidden shadow-sm sm:rounded-lg">
              <div class="p-6 flex justify-center ">
                 <h6 dir="rtl" class="font-bold p-2 text-3xl text-center  bg-cyan-700 rounded-lg inline  text-white leading-tight">لا توجد رسائل مرسلة </h6>
              </div>
             </div>
             @endif

      </div>

   <footer dir="rtl" class="bg-white border-t border-gray-300 p-4 ">
    <form class="w-full mx-auto" id="form" action="{{ route('CommunicationManagment.store', $selected_user_id) }}" method="POST">
      @csrf
      <input type="hidden" name="_method" id="_method" value="">
      <input type="hidden" name="receive_user_id" value="{{$selected_user_id}}">
       @if($user_name_title != "")

              <div class="flex items-center">
                  <input type="text" id="message_contentText" name="message_content" placeholder="أكتب رسالة ..." class="mr-2 w-full p-2 rounded-md border border-gray-400 focus:outline-none focus:border-blue-500 message_content" autofocus>
                  <button type="submit" id="send_button" value="" class="mr-5 bg-blue-700 hover:bg-blue-800 text-white px-4 py-2 rounded-md cursor-pointer">إرسال</button>
              </div>

       @endif
   </form>
  </footer>

  </div>



  <head>
    <style>
        html, body {
            height: 100%;
            margin: 0;
        }

        .flex-1 {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        #chatMessages {
            flex-grow: 1;
            overflow-y: auto;
            padding-bottom: 1rem; /* لضمان وجود مساحة للفوتر */
        }

        footer {
            flex-shrink: 0;
        }
    </style>
</head>

<script>
   const message_contentText = document.getElementById('message_contentText');
   const sendButton = document.getElementById('send_button');
   let form = document.getElementById('form');
   const methodField = document.getElementById('_method');


//    if(editMessages==true){
//     document.addEventListener('click', function (event) {
//         console.log('تم النقر خارج النص والزر');
//     // التحقق إذا كان النقر ليس على الصندوق النصي أو الزر
//     if (!message_contentText.contains(event.target) && !sendButton.contains(event.target)) {

//        resetForm();
//     }
//     });}

    function editMessage(id,message_content) {

        message_contentText.value = message_content;
        message_contentText.focus();
        sendButton.textContent="تعديل";
        form.action = `/CommunicationManagment/update/${id}`;
        methodField.value = "PUT";

        //لاخفاء القائمة عند ضغط على تعديل
         const optionsMenu = document.querySelector(`.message-options[data-message-id="${id}"]`);
         optionsMenu.classList.add('hidden');



    }



   // وظيفة لإعادة تعيين الحقول
   function resetForm() {
      message_contentText.value = "";
      sendButton.textContent = "إرسال";
    }

    // إظهار القائمة عند النقر على الرسالة
     document.addEventListener('DOMContentLoaded', function () {
     document.querySelectorAll('.message-content').forEach(message => {
        message.addEventListener('click', function () {
            // البحث عن قائمة الخيارات التابعة لهذه الرسالة
            const messageId = this.getAttribute('data-message-id');
            const optionsMenu = document.querySelector(`.message-options[data-message-id="${messageId}"]`);

            if (optionsMenu) {
                // إخفاء جميع القوائم الأخرى
                document.querySelectorAll('.message-options').forEach(menu => {
                    menu.classList.add('hidden');
                });

                // إظهار القائمة الحالية
                optionsMenu.classList.toggle('hidden');

            }

        });
    //     message.addEventListener('mouseenter', () => {
    //     const messageRect = message.getBoundingClientRect();

    //     const messageId = this.getAttribute('data-message-id');
    //     const optionsMenu = document.querySelector(`.message-options[data-message-id="${messageId}"]`);
    //     // ضبط الموضع بناءً على عرض الرسالة
    //     optionsMenu.style.left = `${messageRect.width}px`; // يظهر القائمة بجانب نهاية الرسالة من اليسار
    //     optionsMenu.style.top = `0px`; // يظهر القائمة أسفل الرسالة
    //     optionsMenu.classList.remove('hidden');
    // });
    });

    // إخفاء القوائم عند النقر خارجها
    document.addEventListener('click', function (event) {

    // التحقق إذا كان النقر خارج الرسالة أو القائمة
    if (!event.target.closest('.message-content') && !event.target.closest('.message-options')) {
        // إخفاء جميع قوائم الخيارات
        document.querySelectorAll('.message-options').forEach(menu => {
            menu.classList.add('hidden');
        });
    }

    // التحقق إذا كان النقر خارج الصندوق النصي وزر الإرسال
     if (!event.target.closest('#message_contentText') && !event.target.closest('#send_button') && !event.target.closest('.message-options')) {

           resetForm(); // إعادة تعيين النصوص والحالة

    }
   });
});
    </script>
</x-app-layout>

