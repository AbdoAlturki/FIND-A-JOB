<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Announcement;
use App\Models\Job_sekeer;
use App\Models\User;

class AnnouncementVisitorController extends Controller
{
    // public function index()
    // {

    //     $announcements = Announcement::where('announcement_status', 1)
    //                                  ->orderBy('created_at', 'desc')
    //                                  ->take(3)
    //                                  ->get()
    //                                  ->sortBy('created_at');

    //     return view('AnnouncementManagmentVisitor.index', compact('announcements'));
    // }

    public function more($id){
        $announcement = Announcement::findOrFail($id);
      //  dd( $announcement);

       //للتحقق من نوع الاعلان الذي دخل اليه المستخدم الان
       $announcement_user = Announcement::where('id', $id)
       ->value('user_id');

       $job_sekeer_user=Job_sekeer::where('user_id',$announcement_user)
                                ->pluck("user_id")->first();

      if($announcement_user == $job_sekeer_user) {
         $announcement_type="job_sekeer_type";
      }else{
         $announcement_type="company_type";
       }
        return view('AnnouncementManagmentVisitor.more',compact('announcement','announcement_type'));
    }

    public function owner_information($id){
        $announcement_user = Announcement::where('id', $id)->value('user_id');;

        $owner_information=User::where('id', $announcement_user)->get()->first();


        return view('AnnouncementManagmentVisitor.owner_information',compact('owner_information'));
    }
}
