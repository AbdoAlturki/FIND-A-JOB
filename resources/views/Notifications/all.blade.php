

<x-app-layout>
    <x-slot name="header">
        <h2 class="bg-cyan-700 w-44 mx-auto px-4 py-2 rounded-lg font-semibold text-xl text-white leading-tight flex justify-center" dir="rtl">
            جميع الاشعارات
        </h2>
    </x-slot>

    {{-- <div class=" text-white font-semibold hover:cursor-default" onclick="event.stopPropagation()">

        <p class="bg-cyan-700 w-20 mx-auto flex justify-center items-center py-2 h-5 mt-2 mb-3 rounded-lg">الإشعارات</p>
    </div> --}}

    @if (session('success'))

    <p id="success-message" class="bg-green-700 text-white text-center p-2 rounded-lg">
        {{ session('success') }}
    </p>

  @endif

    <div class=" min-h-screen bg-cyan-700 flex justify-center items-center ">
        <div class="mt-2 mb-2 divide-y divide-gray-200 w-96 bg-white rounded-lg shadow-lg p-4">

            <form action="{{ route('Notification.delete_all') }}" method="POST" class="inline">
                @csrf
                @method('PUT')

                @if($notifications->isNotEmpty())

                <button  type="submit" style="border: none; background: transparent;" class="text-red-600 mb-6 hover:text-red-300">
                    حذف جميع الاشعارات
                </button>

                @endif
            </form>

            <!-- Example Notifications -->
           @if($notifications->isNotEmpty())
            @foreach ($notifications as $notifition)
                <div class="p-4  bg-white rounded-lg shadow-sm mb-3"dir=rtl>
                    <div class="flex justify-between items-center" dir="rtl">
                        <p class="font-medium text-sky-800">{{ $notifition->title }}</p>

                        <form action="{{ route('Notification.delete', $notifition->id) }}" method="POST" class="inline">
                            @csrf
                            @method('PUT')

                            <button title="حذف الإشعار" type="submit" style="border: none; background: transparent;">
                                <svg class="h-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </form>
                    </div>

                    <p class=" px-5 py-2 text-sm text-gray-600">
                        {!! $notifition->body !!}
                    </p>
                    <p class="mt-2 text-xs text-gray-500">
                        تاريخ العملية: {{ $notifition->created_at->format('d-m-Y') }}
                    </p>
                </div>
            @endforeach

            @else

            <p class="bg-cyan-700 w-60 text-4xl mx-auto text-white flex justify-center items-center   mt-2 mb-3 rounded-lg">لا توجد اشعارات</p>
          @endif
        </div>
    </div>


</x-app-layout>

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
