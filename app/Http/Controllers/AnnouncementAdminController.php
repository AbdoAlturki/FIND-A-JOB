<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\Announcement;
use App\Models\Notification;
use App\Models\Specialization;
use Illuminate\Http\Request;

class AnnouncementAdminController extends Controller
{
    public function index(Request $request)
    {


      if($request->input('search')){
        $specialization_search=Specialization::where('specialization_name', 'like', '%' . $request->search . '%')->value('id');

        $announcements = Announcement::where('announcement_name', 'like', '%' . $request->search . '%') ->orWhere(function ($query) use ($specialization_search) {
            // تحقق من أن $specialization_search ليس null قبل استخدامه في الاستعلام
            if ($specialization_search !== null) {
                $query->where('specialization_id',  $specialization_search);
            }
        })
        ->with('user:id,user_name,account_status')
        ->orderBy('id', 'ASC')
        ->get();
       }
        else{
          $announcements = Announcement::with('user:id,user_name,account_status')
                                  ->orderBy('id', 'ASC')
                                  ->get();
        }

    return view('AnnouncementManagmentAdmin.index', compact('announcements'));
    }

    public function edit($id){

        $announcement = Announcement::with('specialization')->findOrFail($id);
       // dd($announcement);
        return view('AnnouncementManagmentAdmin.edit',compact('announcement'));
    }

    public function update(Request $request, $id){

            $announcement = Announcement::findOrFail($id);
            $announcement->announcement_status = $request->announcement_status;
            $announcement->save();

            if($request->announcement_status== 2 && $announcement->user->role_id == '4'){
                Order::where('announcement_id', $id)->update(['is_active' => 0]);
            }


            //dd($request->announcement_status);

            $announcement_status_text="";
            switch ($request->announcement_status) {
              case '0':
                  $announcement_status_text = 'معلق';
                  break;
              case '1':
                  $announcement_status_text = 'مفعل';
                  break;
              case '2':
                  $announcement_status_text = 'مرفوض';
                  break;
              case '3':
                  $announcement_status_text = 'محذوف';
                  break;
              }
            $notifications = new Notification();
            $notifications->user_id = Auth::user()->id;
            $notifications->title = 'تعديل حالة الاعلان';
            $notifications->body = 'لقد قمت بتعديل حالة الاعلان بنجاح '.'<h1>رقم الاعلان وعنوانه: '.$id.'- '.$request->announcement_name.'</h1><br><h1>حالة الاعلان: '. $announcement_status_text.'</h1>';
            $notifications->save();



            //تخزين اشعار يظهر لصاحب الاعلان
            $notifications = new Notification();
            $notifications->user_id =$announcement->user_id;

            if( $announcement_status_text == 'مفعل'){
                $notifications->title = 'قبول الاعلان';
                $notifications->body =  'تم تفعيل اعلانك بنجاح'.'<h1>رقم الاعلان وعنوانه: '.$id.'- '.$request->announcement_name.'</h1>';

            }else if($announcement_status_text == 'مرفوض'){
                $notifications->title = 'رفض الاعلان';
                $notifications->body =  'تم رفض اعلانك '.'<h1>رقم الاعلان وعنوانه: '.$id.'- '.$request->announcement_name.'<br><h1> منفذ العملية: '.Auth::user()->user_name.'</h1>';
            }

            $notifications->save();

          return redirect()->route('AnnouncementManagmentAdmin.index')->with('success', 'تم تعديل حالة الإعلان بنجاح');
        }
}
