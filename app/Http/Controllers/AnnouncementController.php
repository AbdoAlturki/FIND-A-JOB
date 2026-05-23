<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Announcement;
use App\Models\User;
use App\Models\Specialization;
use App\Models\Order;
use App\Models\Job_sekeer;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class AnnouncementController extends Controller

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
            ->with('specialization:id,specialization_name')
            ->where('announcement_status', 1)
            ->whereHas('user', fn($q) => $q->where('account_status', 1))
            ->get();
           }
            else{
                $announcements = Announcement::with('specialization:id,specialization_name')
                                              ->where('announcement_status', 1)
                                              ->whereHas('user', fn($q) => $q->where('account_status', 1))
                                              ->orderBy('created_at', 'desc')
                                              ->get()
                                              ->sortBy('created_at');
            }



        return view('AnnouncementManagment.index', compact('announcements'));
    }



    public function my_announcement(Request $request){

        if($request->input('search')){
            $specialization_search=Specialization::where('specialization_name', 'like', '%' . $request->search . '%')->value('id');

            $announcements = Announcement::where('announcement_name', 'like', '%' . $request->search . '%') ->orWhere(function ($query) use ($specialization_search) {
                // تحقق من أن $specialization_search ليس null قبل استخدامه في الاستعلام
                if ($specialization_search !== null) {
                    $query->where('specialization_id',  $specialization_search);
                }
            })
            ->where('user_id', Auth::user()->id)
            // ->where('announcement_status', 1)
            ->get();
           }
            else{
                $announcements = Announcement::where('user_id', Auth::user()->id)
                                            //  ->where('announcement_status', 1)
                                             ->get();
            }


        return view('AnnouncementManagment.my_announcement',compact('announcements'));
    }

    public function create(){
      $specializations = Specialization::all();

        return view('AnnouncementManagment.create', compact('specializations'));


    }

    public function store(Request $request){
        //dd($request->all);
         $request->validate([
             'announcement_name' => 'required',
             'work_environment' => 'required',
             'work_place' => 'required_if:work_environment,1,2',
             'specialization_id' => 'required' ,
             'picture'=> 'nullable|image' ,

         ], [
             'announcement_name.required' => 'يجب ادخال إسم لإعلانك',
             'work_environment.required' => 'يجب إختيار بيئة العمل',
             'work_place.required' => 'يجب كتابة مكان العمل',
             'specialization_id.required' => 'يجب إختيار التخصص',
             'picture.image' => 'يجب اختيار صورة فقط',

         ]);
         //         والاسم لايتكرر
         $existing_announcement_name = Announcement::where('announcement_name', $request->announcement_name)
                                                    ->where('user_id', Auth::user()->id)
                                                    ->value('announcement_name');

         $existing_specialization_id = Announcement::where('specialization_id', $request->specialization_id)
                                                    ->where('user_id', Auth::user()->id)
                                                    ->value('specialization_id');

         $check_other_specialization=  Specialization::where('id', $request->specialization_id)
                                                ->value('specialization_name');

//لضمان ان لايكرر نفس الاعلان تماما ولكن اختلاف في القسم بحيث يكون القسم="اخرى"ب
         if($check_other_specialization=="أخرى"){

            if(!empty($existing_announcement_name)){
                //dd($existing_announcement_name);
                return redirect()->route('AnnouncementManagment.index')->with('error', 'الإعلان موجود مسبقا');
            }

         }else{
           // مثال المستخدم خبير في هندسة برمجيات في قسم تقنية المعلومات اعلان 1 ---- وخيبر في الشبكات في قسم تقنية المعلومات اعلان 2  ونفس الشي للشركات
            if( !empty($existing_specialization_id)&& !empty($existing_announcement_name )){
               //dd($existing_announcement_name);
                return redirect()->route('AnnouncementManagment.index')->with('error', 'البيانات متشابهة مع إعلان أخر');
             }
         }
         $announcement = new Announcement();
         $announcement->user_id = Auth::user()->id;
         $announcement->announcement_name = $request->announcement_name;
         $announcement->work_environment = $request->work_environment;
         $announcement->work_place = $request->work_place;
         $announcement->work_details = $request->work_details;
         $announcement->skill_experience = $request->skill_experience;
         $announcement->specialization_id = $request->specialization_id;
         //dd($request->specialization_id);


         if ($request->hasFile('picture')) {
            $file = $request->file('picture');
             $ex = $file->getClientOriginalExtension();
             $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME); // الحصول على اسم الملف بدون الامتداد

            $fileName = $originalName . '_' . time() . '.' . $ex; // إنشاء اسم فريد للملف
            $file->storeAs('uploads/pictures', $fileName, 'public');
            $announcement->picture_path = 'uploads/pictures/' . $fileName; // حفظ مسار الصورة في قاعدة البيانات

        }
// dd($request->picture);
         $announcement->save();

         $notifications = new Notification();
         $notifications->user_id = Auth::user()->id;
         $notifications->title = 'اضافة الاعلان';
         $notifications->body = 'لقد قمت باضافة الاعلان في انتظار موافقة المسؤول';
         $notifications->save();

         return redirect()->route('AnnouncementManagment.index')->with('success', 'تم إضافة الإعلان في إنتظار موافقة المسؤول');

     }

     public function edit($id){
        $announcement = Announcement::findOrFail($id);
        $specializations = Specialization::all();
        return view('AnnouncementManagment.edit',compact('announcement','specializations'));
    }

     public function update(Request $request, $id){

        if($request->activation){
            //dd($request->activation);
            Announcement::where('id', $id)->update(['announcement_status' => 0]);

            $notifications = new Notification();
                $notifications->user_id = Auth::user()->id;
                $notifications->title = 'اعادة تفعيل الاعلان';
                $notifications->body = 'لقد قمت باعادة تفعيل اعلانك في انتظار موافقة المسؤول';
                $notifications->save();

               return redirect()->route('AnnouncementManagment.more',$id)->with('success', ' تم اعادة تفعيل اعلانك  في انتظار موافقة المسؤول');

        }else{

        $request->validate([
            'announcement_name' => 'required',
            'work_environment' => 'required',
            'work_place' => 'required_if:work_environment,1,2',
            'specialization_id' => 'required' ,
            'picture'=> 'nullable|image' ,

        ], [
            'announcement_name.required' => 'يجب ادخال إسم لإعلانك',
            'work_environment.required' => 'يجب إختيار بيئة العمل',
            'work_place.required' => 'يجب كتابة مكان العمل',
            // 'specialization_id.required' => 'يجب إختيار التخصص',
            'picture.image' => 'يجب اختيار صورة فقط',
        ]);


        $existing_announcement_name = Announcement::where('announcement_name', $request->announcement_name)
                                                  ->where('user_id', Auth::user()->id)
                                                  ->where('id', '!=', $id)
                                                  ->where('announcement_status' , 1)
                                                  ->value('announcement_name');

       $existing_specialization_id = Announcement::where('specialization_id', $request->specialization_id)
                                                 ->where('user_id', Auth::user()->id)
                                                 ->where('id', '!=', $id)
                                                 ->where('announcement_status' , 1)
                                                 ->value('specialization_id');

      $check_other_specialization=  Specialization::where('id', $request->specialization_id)
                                                   ->value('specialization_name');

     //لضمان ان لايكرر نفس الاعلان تماما ولكن اختلاف في القسم بحيث يكون القسم="اخرى"ب
       if($check_other_specialization=="أخرى"){

      if(!empty($existing_announcement_name)){
       //dd($existing_announcement_name);
      //  return redirect()->route('AnnouncementManagment.my_announcement')->with('error', 'البيانات متشابهة مع إعلان أخر');
       }

    }else{
       // مثال المستخدم خبير في هندسة برمجيات في قسم تقنية المعلومات اعلان 1 ---- وخيبر في الشبكات في قسم تقنية المعلومات اعلان 2  ونفس الشي للشركات
      if( !empty($existing_specialization_id)&& !empty($existing_announcement_name )){
       //dd($existing_announcement_name);
       //return redirect()->route('AnnouncementManagment.my_announcement')->with('error', 'البيانات متشابهة مع إعلان أخر');
     }
  }

                $announcement = Announcement::findOrFail($id);
                $announcement->user_id = Auth::user()->id;
                $announcement->announcement_name = $request->announcement_name;
                $announcement->work_environment = $request->work_environment;
                $announcement->work_place = $request->work_place;
                $announcement->work_details = $request->work_details;
                $announcement->skill_experience = $request->skill_experience;
                $announcement->announcement_status = 0;

                if ($request->hasFile('picture')) {
                    $file = $request->file('picture');
                     $ex = $file->getClientOriginalExtension();
                     $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME); // الحصول على اسم الملف بدون الامتداد

                    $fileName = $originalName . '_' . time() . '.' . $ex; // إنشاء اسم فريد للملف
                    $file->storeAs('uploads/pictures', $fileName, 'public');
                    $announcement->picture_path = 'uploads/pictures/' . $fileName; // حفظ مسار الصورة في قاعدة البيانات

                }else if(!$request->hasFile('picture') && $announcement->picture_path){
                  Storage::delete('public/' . $announcement->picture_path);
                  $announcement->update(['picture_path' => null]);

                }


                $announcement->save();

                $notifications = new Notification();
                $notifications->user_id = Auth::user()->id;
                $notifications->title = 'تعديل الاعلان';
                $notifications->body = 'لقد قمت بتعديل اعلانك في انتظار موافقة المسؤول';
                $notifications->save();

               return redirect()->route('AnnouncementManagment.my_announcement')->with('success', ' تم تعديل الإعلان بنجاح في انتظار موافقة المسؤول');
       }
    }

    public function delete($id){

                $announcement = Announcement::findOrFail($id);
                $announcement->announcement_status =3;
                $announcement->save();

                if($announcement->user->role_id == '4'){
                    Order::where('announcement_id', $id)->update(['is_active' => 0]);
                }

                $notifications = new Notification();
                $notifications->user_id = Auth::user()->id;
                $notifications->title = 'حذف الاعلان';
                $notifications->body = 'لقد قمت بحذف اعلانك  بنجاح'.'<h1>رقم الاعلان وعنوانه: '.$id.'- '.$announcement->announcement_name.'</h1>';
                $notifications->save();

               return redirect()->route('AnnouncementManagment.my_announcement')->with('success', 'تم حذف الإعلان بنجاح');

    }
    public function more($id){
        $announcement = Announcement::findOrFail($id);
        //للتحقق من المستخدم هل هو باحث عن عمل
        $job_sekeer=Job_sekeer::where('user_id',Auth::user()->id)->pluck("id")->first();
        //dd($job_sekeer);
        //للتحقق من المستخدم هل هو صاحب الاعلان المدخل الان
        $announcement_owner=Announcement::where('user_id',Auth::user()->id)
                                ->where('id', $id)
                                ->first();
       if ($announcement_owner) {
                 $owner_announcement = true;
       } else {
                 $owner_announcement = false;
      }
       //للتحقق من نوع الاعلان الذي دخل اليه المستخدم الان
      $announcement_user = Announcement::where('id', $id)
                                      ->value('user_id');
      //dd($announcement_user);
      $job_sekeer_user=Job_sekeer::where('user_id',$announcement_user)
                                 ->pluck("user_id")->first();
       // dd($job_sekeer_user);
       // dd($owner_announcement);
         if($announcement_user == $job_sekeer_user) {
            $announcement_type="job_sekeer_type";
         }else{
            $announcement_type="company_type";
         }
        //  dd($announcement_type);
        return view('AnnouncementManagment.more',compact('announcement','job_sekeer','owner_announcement','announcement_type'));
    }

    public function owner_information($id){
        $announcement_user = Announcement::where('id', $id)->value('user_id');;
        //dd($announcement_user);
        $owner_information=User::where('id', $announcement_user)->get()->first();
        //dd($owner_information);


        return view('AnnouncementManagment.owner_information',compact('owner_information'));
    }


}
