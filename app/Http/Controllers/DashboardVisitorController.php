<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Order;
use App\Models\Company;
use App\Models\Message;
use App\Models\Job_sekeer;
use App\Models\Announcement;
use Illuminate\Http\Request;
use App\Models\Specialization;

class DashboardVisitorController extends Controller
{
    public function index(Request $request){

        $job_sekeer_count=Job_sekeer::count();
        $company_count=Company::count();
        $user_count=User::count();
        $announcement_count=Announcement::count();
        $order_count=Order::count();
        $message_count=Message::count();

        if($request->input('search')){
            $specialization_search=Specialization::where('specialization_name', 'like', '%' . $request->search . '%')->value('id');

            $announcements = Announcement::where('announcement_name', 'like', '%' . $request->search . '%') ->orWhere(function ($query) use ($specialization_search) {
                // تحقق من أن $specialization_search ليس null قبل استخدامه في الاستعلام
                if ($specialization_search !== null) {
                    $query->where('specialization_id',  $specialization_search);
                }
            })
            ->with('specialization:id,specialization_name')
            ->where('announcement_status', 1)
            ->whereHas('user', fn($q) => $q->where('account_status', 1))
            ->get();

            $scrolll=true;
           }
            else{
                $announcements = Announcement::with('specialization:id,specialization_name')
                                              ->where('announcement_status', 1)
                                              ->whereHas('user', fn($q) => $q->where('account_status', 1))
                                              ->orderBy('created_at', 'desc')
                                              ->get()
                                              ->sortBy('created_at');
                  $scrolll=false;
            }

        // $announcements = Announcement::where('announcement_status', 1)
        //                 ->whereHas('user', fn($q) => $q->where('account_status', 1))
        //                 ->orderBy('created_at', 'desc')
        //                 ->get()
        //                 ->sortBy('created_at');

        return view('dashboardVisitor',compact('job_sekeer_count','user_count','company_count','announcement_count','order_count','message_count','announcements','scrolll'));
    }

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
