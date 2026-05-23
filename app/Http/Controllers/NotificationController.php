<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Notification;

class NotificationController extends Controller
{

    public function delete($id){


                $notification = Notification::findOrFail($id);
                $notification->notification_status =0;
                $notification->save();

                // $notifications = new Notification();
                // $notifications->user_id = Auth::user()->id;
                // $notifications->title = 'حذف الاعلان';
                // $notifications->body = 'لقد قمت بحذف اعلانك  بنجاح'.'<h1>رقم الاعلان وعنوانه: '.$id.'- '.$announcement->announcement_name.'</h1>';
                // $notifications->save();

               return redirect()->back()->with('success', 'تم حذف الاشعار بنجاح');
}



public function delete_all(){


    $notification =Notification::where('user_id', Auth::user()->id)
    ->update(['notification_status' => 0]);




   return redirect()->back()->with('success', 'تم حذف جميع الاشعارات بنجاح');
}




  public function all($user_id){


      $notifications = Notification::where('user_id', Auth::user()->id)
      ->where('notification_status', 1)
      ->orderByDesc('created_at')
      ->get();

      $this->readAll();
       return view('Notifications.all',compact('notifications'));
   }

   public function readed($type){
// dd($type);
    if($type=='all'){


    }else{
        $notifications = Notification::where('user_id', Auth::user()->id)
       ->where('notification_status', 1)
       ->orderByDesc('created_at')
       ->limit(3)
       ->update(['is_Read' => 1]);
      }

     return view('dashboard',compact('notifications'));
 }


    public function read($id){
        $notifications = Notification::where('user_id', Auth::user()->id)
        ->where('notification_status', 1)
        ->orderByDesc('created_at')
        ->update(['is_Read' => 1]);
        return  redirect()->back();
    }

    public function readAll(){
        $notifications = Notification::where('user_id', Auth::user()->id)
        ->where('notification_status', 1)
        ->orderByDesc('created_at')
        ->update(['is_Read' => 1]);
        return  redirect()->back();
    }
}
