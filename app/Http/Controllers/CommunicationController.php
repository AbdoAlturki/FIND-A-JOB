<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommunicationController extends Controller
{

    public function chat(Request $request,$id){

        if( Auth::user()->id !=$id){
           $selected_user_id=$id;
          $user_name_title=User::where('id',$selected_user_id)->value('user_name');
        }
         else{
          $selected_user_id=0;
          $user_name_title=null;
        }

      //  dd($user_name_title);
        if($request->input('search')){

          $users=User::where('user_name', 'like', '%' . $request->search . '%')
                      ->Where('account_status', '!=',  Auth::user()->id)
                      ->Where('id', '!=', '0')
          ->orderBy('id', 'ASC')
          ->get();
        //    dd($users);
         }
          else{

            //جلب معرفات المستخدمين الذين لديهم تواصل مع مستخدم الحالي
            $user_has_mesaages=Message::where(function($query) {
                    $query->where('sender_user_id', Auth::user()->id)
                          ->orWhere('receive_user_id', Auth::user()->id);
                })
                          ->where('message_status', '!=', 0)
                          ->orderBy('created_at', 'DESC')
                          ->orderBy('updated_at', 'DESC')
                          ->selectRaw('
                                     CASE
                                       WHEN sender_user_id != ? THEN sender_user_id
                                     ELSE receive_user_id
                                     END as id', [Auth::user()->id])

                          ->get()
                          ->pluck('id')
                          ->toArray(); // تحويل النتيجة إلى مصفوفة

            //جلب معرفات المستخدمين الذين لايوجد تواصل مع المستخدم الحالي
            $users_without_messages=User::whereNotIn('id', $user_has_mesaages)
                                         ->Where('account_status', '!=', '0')
                                         ->Where('id','!=',  Auth::user()->id)
                                         ->pluck('id')
                                         ->toArray();
            //ربط المعرفات المستخدمين الذين بتواصلون مع المستخدم مع لمستخدمين الذين لابتواصلون مع المستخدم
            $users_ids = array_merge($user_has_mesaages,$users_without_messages);

            //جلب باقي بيانات المستخدمين
            $users=User::whereIn('id', $users_ids)
                        ->Where('account_status', '!=', '0')
                        ->orderByRaw('FIELD(id, ' . implode(',', $users_ids) . ')')
                        ->get(['id','user_name','picture_path']);

        }

          $messages_user = Message::where(function($query) {
                                             $query->where('sender_user_id', Auth::user()->id)
                                           ->orWhere('receive_user_id', Auth::user()->id);
                                         })
                                    ->where('message_status', '!=', 0)
                                    ->orderBy('created_at', 'DESC')
                                    ->orderBy('updated_at', 'DESC')
                                    ->get();


          //dd($messages_user);
          return view('CommunicationManagment.chat',compact("users",'messages_user','selected_user_id','user_name_title'));
      }

    public function store(Request $request, $receive_user_id)
{
    $request->validate([
        'message_content' => 'required',
    ], [
        'message_content.required' => 'يجب كتابة محتوى الرسالة',
    ]);
    // dd($request->all());
    $message = new Message();
    $message->sender_user_id = Auth::user()->id;
    $message->receive_user_id = $receive_user_id;
    $message->message_content = $request->message_content;
    // $message->message_status = 1;
    $message->save();

    //"تخزين اسم مستقبل الرسالة باستخدام العلاقة "ريسيفر
    $received_name=Message::where('receive_user_id', $request->receive_user_id)
    ->first()->receiver->user_name;

    $notifications = new Notification();
    $notifications->user_id = Auth::user()->id;
    $notifications->title = 'ارسال رسالة';
    $notifications->body = 'لقد قمت بارسال الرسالة بنجاح '.'<h1>محتوى الرسالة : '.$request->message_content.'<br>مستقبل الرسالة: '. $received_name.'</h1>';
    $notifications->save();

    return redirect()->route('CommunicationManagment.chat', $receive_user_id);


    }

    public function update(Request $request, $id)
{
    $request->validate([
        'message_content' => 'required',
    ], [
        'message_content.required' => 'يجب كتابة محتوى الرسالة',
    ]);
     //dd( $request->all());

    $received_name=Message::where('receive_user_id', $request->receive_user_id)
    ->first()->receiver->user_name;

    //dd($received_name);
    $message=Message::findOrFail($id);
    //تخزين محتوى الرسالة قبل التعديل
    $Ex_message_content=$message->message_content;

    $message->message_content = $request->message_content;
    $message->save();



     $notifications = new Notification();
     $notifications->user_id = Auth::user()->id;
     $notifications->title = 'تعديل رسالة';
     $notifications->body = 'لقد قمت بتعديل الرسالة بنجاح '.'<h1>محتوى الرسالة السابق : '.$Ex_message_content.'<br>محتوى الرسالة الحالي: '.$request->message_content.'<br>مستقبل الرسالة: '. $received_name.'</h1>';
     $notifications->save();

    //لابد من ارسال الرقم المستلم لكي يتم عرض شاشة المحادثة
    return redirect()->route('CommunicationManagment.chat',  $message->receive_user_id);

    }


    public function delete($id)
   {

    // dd($receive_user_id, $request->all());

    // $received_name=Message::where('receive_user_id', $request->receive_user_id)
    // ->first()->receiver->user_name;

    $message=Message::findOrFail($id);
    $message->message_status =0;
    $message->save();


     $notifications = new Notification();
     $notifications->user_id = Auth::user()->id;
     $notifications->title = 'حذف رسالة';
     $notifications->body = 'لقد قمت بحذف الرسالة بنجاح '.'<h1>محتوى الرسالة المحذوفة: '.$message->message_content;
     $notifications->save();

    //لابد من ارسال الرقم المستلم لكي يتم عرض شاشة المحادثة
    return redirect()->route('CommunicationManagment.chat',  $message->receive_user_id);


    }

}



