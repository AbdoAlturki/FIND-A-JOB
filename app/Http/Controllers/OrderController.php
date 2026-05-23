<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Order;
use App\Models\Message;
use App\Models\Announcement;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;


class OrderController extends Controller
{
    public function index(){

    $user = Auth::user();
    $jobSeekerId=optional($user->job_sekeer)->id;

    if(Empty($jobSeekerId)){

        $user_type="company";
        //لتفادي مشكلة عدم تعريف هذا المتغير في حال كان المستخدم شركة
        $orders =null;
        $no_orders=null;
    }else{
       //الباحث عن عمل
        $user_type="job_sekeer";

        $orders = Order::where('job_seeker_id', $jobSeekerId)
        ->whereRelation('announcement', 'announcement_status', 1)
        ->whereHas('job_sekeer.user', fn($q) => $q->where('account_status', 1))
        ->with('announcement:id,announcement_name') // تحميل العلاقة مع الحقول المحددة
        ->where('is_active', 1)
        ->get();

        if($orders->isEmpty()){
        $no_orders=true;
       }else{
        $no_orders=false;
        }
    }


    //  dd($jobSeekerId);
 //dd($user_type);



       //الشركات
       $announcementIds = $user->announcements->pluck('id');

       // الحصول على الأوامر المتعلقة بهذه الإعلانات
       $orders_company = Order::whereIn('announcement_id', $announcementIds)
           ->whereRelation('announcement', 'announcement_status', 1)
           ->whereHas('job_sekeer.user', fn($q) => $q->where('account_status', 1))
           ->with('announcement:id,announcement_name', 'job_sekeer.user:id,email')
           ->where('is_active', 1)
           ->get();

           if($orders_company->isEmpty()){
            $no_orders_company=true;
           }else{
            $no_orders_company=false;
            }
        //  dd($no_orders_company);

        if (Auth::user()->role_id == 3 || Auth::user()->role_id == 4){
           $role=true;
        }else{
            $role=false;
        }

        return view('OrderManagment.index',compact('orders','orders_company','user_type','no_orders','no_orders_company','role'));
    }


    // public function edit($id){
    //     $order = Order::findOrFail($id);
    //     $user=User::where('id',Auth::user()->id)->first();
    //     return view('OrderManagment.edit',compact('user','order'));

    // }

    public function update(Request $request, $order_id,$announcement_id)
    {
        try {


            // العثور على الطلب بواسطة ID وإيجاد أو رمي خطأ إذا لم يكن موجوداً
            $order = Order::findOrFail($order_id);

            // تحديث حقل التفاصيل فقط
           // $order->update(['details' => $request->details]);

            $order->details = $request->details;

             //dd($request->all());
             // حفظ التغييرات في قاعدة البيانات

             $order->save();

             $announcement = Announcement::findOrFail($announcement_id);

             $notifications = new Notification();
             $notifications->user_id = Auth::user()->id;
             $notifications->title = 'تعديل الطلب';
             $notifications->body = 'لقد قمت بتعديل طلبك بنجاح'.'<h1>رقم الاعلان وعنوانه: '.$announcement_id.'- '.$announcement->announcement_name.'</h1>';
             $notifications->save();

            // إعادة التوجيه إلى صفحة إدارة الطلبات مع رسالة نجاح
            return redirect()->route('OrderManagment.index')->with('success', 'تم تعديل الطلب بنجاح');
        } catch (\Exception $ex) {
            // إعادة التوجيه إلى صفحة إدارة الطلبات مع رسالة خطأ
            return redirect()->route('OrderManagment.index')->with('error', 'error: ' . $ex->getMessage());
        }
    }

     public function delete($id){

        $order = Order::findOrFail($id);
        $order->is_active =0;
        $order->save();

        $notifications = new Notification();
        $notifications->user_id = Auth::user()->id;
        $notifications->title = 'حذف الطلب';
        $notifications->body = 'لقد قمت بحذف طلبك  بنجاح'.'<h1>رقم الاعلان وعنوانه: '.$order->announcement->id.'- '.$order->announcement->announcement_name.'</h1>';
        $notifications->save();

       return redirect()->route('OrderManagment.index')->with('success', 'تم حذف الطلب بنجاح');

     }




     public function update_company(Request $request)
     {



         if(empty($request->input('selected_orders', []))){
//  dd( $request->all());
            return redirect()->route('OrderManagment.index')->with('error', 'لا توجد اي طلبات مختارة');
         }

         try {
             $selectedOrders = $request->input('selected_orders', []);
             $orders = $request->input('orders', []);

             foreach ($selectedOrders as $orderId) {
                 if (isset($orders[$orderId])) {
                     $orderData = $orders[$orderId];
                     $order = Order::findOrFail($orderId);

                     if (isset($orderData['order_status'])) {
                         $order->order_status = $orderData['order_status'];
                     }

                     if (isset($orderData['interview_type'])) {
                         $order->interview_type = $orderData['interview_type'];
                     }

                     $order->save();

                    if($orderData['order_status'] == 1){

                       $order_status="قبول مبدئي";

                       if($orderData['interview_type']== 0){
                           $interview_type=" - عن بعد";

                       }else{
                           $interview_type=" - مقابلة شخصية";
                       }

                    }else if($orderData['order_status'] == 2){
                        $order_status="قبول نهائي";
                        $interview_type="";

                    }else if($orderData['order_status'] == 0){
                        $order_status="رفض الطلب";
                    }


                     if ($orderData['order_status'] != 3) {
                         $notifications = new Notification();
                         $notifications->user_id = Auth::id();

                         $message = new Message();
                         $message->sender_user_id = Auth::id();
                         $message->receive_user_id = $order->job_sekeer->user_id;

                        //  dd($interview_type);
                         if ($orderData['order_status'] == 2 || $orderData['order_status'] == 1) {
                             $notifications->title = 'قبول الطلب';
                             $notifications->body = 'لقد قمت بقبول طلب التوظيف بنجاح. رقم الإعلان وعنوانه: ' .
                                 $order->announcement_id . '- ' . $order->announcement->announcement_name .
                                 '<br>حالة الطلب: ' . $order_status .  $interview_type;



                             $message->message_content ='لقد تم قبول طلب توظيفك بنجاح.<br><br> رقم الإعلان وعنوانه: ' .
                                 $order->announcement_id . '- ' . $order->announcement->announcement_name .
                                 '<br>حالة الطلب: ' . $order_status .  $interview_type;


                         } else {
                             $notifications->title = 'رفض الطلب';
                             $notifications->body = 'لقد قمت برفض طلب التوظيف. رقم الإعلان وعنوانه: ' .
                                 $order->announcement_id . '- ' . $order->announcement->announcement_name .
                                 '<br>حالة الطلب: ' .  $order_status;

                                 $message->message_content ='لقد تم رفض طلب توظيفك.<br><br> رقم الإعلان وعنوانه: ' .
                                 $order->announcement_id . '- ' . $order->announcement->announcement_name .
                                 '<br>حالة الطلب: ' .  $order_status;




                         }
                         $notifications->save();
                         $message->save();
                     }
                 }
             }

             return redirect()->route('OrderManagment.index')->with('success', 'تم تعديل الطلبات المختارة بنجاح');
         } catch (\Exception $ex) {
             return redirect()->route('OrderManagment.index')->with('error', 'حدث خطأ: ' . $ex->getMessage());
         }
     }


        public function show($order_id,$user_id){
           $order = Order::findOrFail($order_id);
           $user=User::where('id',$user_id)->first();

           $role_id=User::where('id',Auth::user()->id)
           ->value('role_id');

          if($role_id == 3){
             $user_type="job_sekeer";
          }else{
             $user_type="company";
          }

        //    dd($user_id);
            return view('OrderManagment.show',compact('user','order','user_type'));

    }

    public function store(Request $request, $announcement_id,$job_sekeer_id){
        //dd($job_sekeer_id);

        $existing_order = Order::where('job_seeker_id', $job_sekeer_id)
                              ->where('announcement_id', $announcement_id)
                              ->where('is_active', 1)
                              ->first();

        if ($existing_order) {

            return redirect()->route('AnnouncementManagment.more',$announcement_id)->with('duplicate_order', 'لقد قمت بإضافة طلب مسبقًا لهذه الوظيفة.');
        }

         $order = new Order();
         $order->job_seeker_id =$job_sekeer_id;
         $order->announcement_id =$announcement_id;
         //حالة الطلب سوف تدخل 3 ونوع المقابلة فاضية

         $order->details = $request->details;
         $order->save();

         $announcement = Announcement::findOrFail($announcement_id);

         $notifications = new Notification();
         $notifications->user_id = Auth::user()->id;
         $notifications->title = 'اضافة طلب';
         $notifications->body = 'لقد قمت باضافة طلب للاعلان بنجاح'.'<h1>رقم الاعلان وعنوانه: '.$announcement_id.'- '.$announcement->announcement_name.'</h1>';
         $notifications->save();

         return redirect()->route('AnnouncementManagment.more',$announcement_id)->with('success', 'تم إضافة الطلب بنجاح');

     }

}
