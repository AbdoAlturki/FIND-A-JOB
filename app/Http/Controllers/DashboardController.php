<?php

namespace App\Http\Controllers;
use App\Models\Job_sekeer;
use App\Models\Company;
use App\Models\User;
use App\Models\Announcement;
use App\Models\Order;
use App\Models\Message;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(){

        $job_sekeer_count=Job_sekeer::count();
        $company_count=Company::count();
        $user_count=User::count();
        $announcement_count=Announcement::count();
        $order_count=Order::count();
        $message_count=Message::count();

        $announcements = Announcement::where('announcement_status', 1)
                                     ->whereHas('user', fn($q) => $q->where('account_status', 1))
                                     ->orderBy('created_at', 'desc')
                                     ->take(3)
                                     ->get()
                                     ->sortBy('created_at');
                                     
        return view('dashboard',compact('job_sekeer_count','user_count','company_count','announcement_count','order_count','message_count','announcements'));
    }
}
