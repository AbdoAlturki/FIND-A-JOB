<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;
use App\Models\Role;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserAdminController extends Controller
{
    public function index(Request $request){

        if($request->input('search')){
            $role_search=Role::where('name', 'like', '%' . $request->search . '%')->value('id');

            $users = User::Where('id','!=', Auth::user()->id)->where('user_name', 'like', '%' . $request->search . '%') ->orWhere(function ($query) use ($role_search) {
                // تحقق من أن $role_search ليس null قبل استخدامه في الاستعلام
                if ($role_search !== null) {
                    $query->where('role_id', $role_search);
                }
            })
            ->with('role')
            ->orderBy('name', 'ASC')
            ->get();
           }
            else{
             $users=User::Where('id', '!=', Auth::user()->id)->with('role')->orderBy('name','ASC')->get();
            }

            $my_information=User::where('id',Auth::user()->id)->first();

       // dd($role_search);
         return view('UsersAdmin.index',compact("users",'my_information'));
     }


     public function create(){
         $roles=Role::all();
         return view('UsersAdmin.create',compact("roles"));
     }

     public function store(Request $request){
        //dd($request->all());
         $request->validate([
             'name' => 'required',
             'user_name' => 'required|unique:users,user_name',
             'email' => 'required|email|unique:users,email' ,
             'location' => 'required',
             'phone_number' => 'nullable|regex:/^09[1-5][0-9]{7}$/',
             'date' => 'required|date|before_or_equal:today',
             'account_status' => 'required',
             'role_id' => 'required',
             'password' => ['required','min:8', Rules\Password::defaults()],
         ], [
             'name.required' => 'يجب ادخال الاسم الشخصي',
             'user_name.required' => 'يجب ادخال اسم المستخدم',
             'email.required' => 'يجب ادخال البريد الالكتروني',
             'user_name.unique' => 'إسم المستخدم موجود بالفعل',
             'email.email' => 'صيغة البريد الالكتروني غير صحيحة',
             'email.unique' => 'البريد الالكتروني موجود بالفعل',
             'location.required' => 'يجب ادخال الموقع',
             'phone_number.regex' => 'صيغة الهاتف غير صحيحة',
             'date.required' => 'يجب ادخال التاريخ',
             'date.date' => 'صيغة التاريخ غير صحيحة',
             'date.before_or_equal' => 'لا يمكن إدخال تاريخ في المستقبل',
             'account_status.required' => 'يجب إختيار حالة الحساب ',
             'password.required' => 'يجب ادخال كلمة المرور',
             'password.min' => 'كلمة المرور يجب ان تحتوي على الاقل 8 احرف',
             'role_id.required' =>'يجب إختيار صلاحية المستخدم'
         ]);


         $user = new User();
         $user->name = $request->name;
         $user->user_name = $request->user_name;
         $user->email = $request->email;
         $user->location = $request->location;
         $user->phone_number = $request->phone_number;
         $user->date = $request->date;
         $user->account_status =$request->account_status;
         $user->password = Hash::make($request->password);
         $user->role_id =$request->role_id;
         $user->save();

         $notifications = new Notification();
         $notifications->user_id = Auth::user()->id;
         $notifications->title = 'اضافة مستخدم';
         $notifications->body = 'لقد قمت باضافة مستخدم جديد بنجاح' .'<h1>المستخدم المضاف: '.   $request->name.'</h1>';
         $notifications->save();

         return redirect()->route('UserAdmin.index')->with('success', 'تم إضافة المستخدم بنجاح');

     }

     public function edit($id){
        $user = User::with('role')->findOrFail($id);
         return view('UsersAdmin.edit',compact('user'));
     }

     public function update(Request $request, $id) {
// dd($request->all());

             $request->validate([
                 'name' => 'required',
                 'user_name' => 'required|unique:users,user_name,' . $id ,
                 'email' => 'required|email|unique:users,email,' . $id,
                 'location' => 'required',
                 'phone_number' => 'nullable|regex:/^09[1-5][0-9]{7}$/',
                 'date' => 'required|date|before_or_equal:today',
                 'password' => $request->password != ""
                 ? ['required', 'min:8', Rules\Password::defaults()]
                 : [],
                 'picture'=> 'nullable|image' ,
                 'cv' => 'nullable|file|not_in:xlsx,xls'

             ], [
                 'name.required' => 'يجب ادخال الاسم الشخصي',
                 'user_name.required' => 'يجب ادخال اسم المستخدم',
                 'user_name.unique' => ' إسم المستخدم موجود بالفعل',
                 'email.required' => 'يجب ادخال البريد الالكتروني',
                 'email.email' => 'صيغة البريد الالكتروني غير صحيحة',
                 'email.unique' => 'البريد الالكتروني موجود بالفعل',
                 'location.required' => 'يجب ادخال الموقع',
                 'phone_number.regex' => 'صيغة الهاتف غير صحيحة',
                 'date.required' => 'يجب ادخال التاريخ',
                 'date.date' => 'صيغة التاريخ غير صحيحة',
                 'date.before_or_equal' => 'لا يمكن إدخال تاريخ في المستقبل',
                 'password.required' => 'يجب ادخال كلمة المرور',
                 'password.min' => 'كلمة المرور يجب ان تحتوي على الاقل 8 احرف',
                 'cv.file' => 'يجب اختيار ملف فقط وليس صورة او ملف Excel',
                 'cv.not_in' => 'يجب اختيار ملف فقط وليس صورة او ملف Excel',

             ]);

             $user = User::findOrFail($id);
             $user->name = $request->name;
             $user->user_name = $request->user_name;
             $user->email = $request->email;
             $user->location = $request->location;
             $user->phone_number = $request->phone_number;
             $user->date = $request->date;
             $user->account_status =$request->account_status;
             $user->password = Hash::make($request->password);

             if ($request->hasFile('picture')) {

                $file = $request->file('picture');
                 $ex = $file->getClientOriginalExtension();
                 $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME); // الحصول على اسم الملف بدون الامتداد

                $fileName = $originalName . '_' . time() . '.' . $ex; // إنشاء اسم فريد للملف
                $file->storeAs('uploads/pictures', $fileName, 'public');
                $user->picture_path = 'uploads/pictures/' . $fileName; // حفظ مسار الصورة في قاعدة البيانات
                $user->save();

            }else if(!$request->existing_picture && $user->picture_path ){

              Storage::delete('public/' . $user->picture_path);
              $user->update(['picture_path' => null]);
              $user->save();

            }


            if ($request->hasFile('cv')) {
                $file = $request->file('cv');
                 $ex = $file->getClientOriginalExtension();
                 $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME); // الحصول على اسم الملف بدون الامتداد

                $fileName = $originalName . '_' . time() . '.' . $ex; // إنشاء اسم فريد للملف
                $file->storeAs('uploads/files', $fileName, 'public');
                $user->file_path = 'uploads/files/' . $fileName; // حفظ مسار الصورة في قاعدة البيانات
                $user->save();

            }else if(!$request->existing_cv && $user->file_path){

              Storage::delete('public/' . $user->file_path);
              $user->file_path = null;
              $user->save();
            // $user->update(['file_path' => null]);
            // Storage::disk('public')->delete($user->file_path); // حذف الملف من مجلد التخزين
            // $user->update(['file_path' => null]); // تحديث قاعدة البيانات

            }
            // $user->save();


             $notifications = new Notification();
             $notifications->user_id = Auth::user()->id;
             $notifications->title = 'تعديل مستخدم';
             $notifications->body = 'لقد قمت بتعديل بيانات المستخدم بنجاح '.'<h1>اسم المستخدم المعدل: '.$request->user_name.'</h1>';
             $notifications->save();

             return redirect()->route('UserAdmin.edit',$id)->with('success', 'تم تعديل بيانات المستخدم بنجاح');

     }

     public function update_my_information(Request $request, $id) {


        $request->validate([
            'name' => 'required',
            'user_name' => 'required|unique:users,user_name,'. $id,
            'email' => 'required|email|unique:users,email,' . $id,
            'location' => 'required',
            'phone_number' => 'nullable|regex:/^09[1-5][0-9]{7}$/',
            'date' => 'required|date|before_or_equal:today',
            'password' => $request->password != ""
             ? ['required', 'min:8',Password::defaults()]
             : [],
             'picture'=> 'nullable|image' ,
             'cv' => 'nullable|file|not_in:xlsx,xls'
        ], [
            'name.required' => 'يجب ادخال الاسم الشخصي',
            'user_name.required' => 'يجب ادخال اسم المستخدم',
            'user_name.unique' => ' اسم المستخدم موجود بالفعل',
            'email.required' => 'يجب ادخال البريد الالكتروني',
            'email.email' => 'صيغة البريد الالكتروني غير صحيحة',
            'email.unique' => 'البريد الالكتروني موجود بالفعل',
            'location.required' => 'يجب ادخال الموقع',
            'phone_number.regex' => 'صيغة الهاتف غير صحيحة',
            'date.required' => 'يجب ادخال التاريخ',
            'date.date' => 'صيغة التاريخ غير صحيحة',
            'date.before_or_equal' => 'لا يمكن إدخال تاريخ في المستقبل',
            'password.required' => 'يجب ادخال كلمة المرور',
            'password.min' => 'كلمة المرور يجب ان تحتوي على الاقل 8 احرف',
            'cv.file' => 'يجب اختيار ملف فقط وليس صورة او ملف Excel',
            'cv.not_in' => 'يجب اختيار ملف فقط وليس صورة او ملف Excel',
        ]);

        $user = User::findOrFail($id);
        $user->name = $request->name;
        $user->user_name = $request->user_name;
        $user->email = $request->email;
        $user->location = $request->location;
        $user->phone_number = $request->phone_number;
        $user->date = $request->date;
        $user->password = Hash::make($request->password);

        if ($request->hasFile('picture')) {

                    $file = $request->file('picture');
                     $ex = $file->getClientOriginalExtension();
                     $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME); // الحصول على اسم الملف بدون الامتداد

                    $fileName = $originalName . '_' . time() . '.' . $ex; // إنشاء اسم فريد للملف
                    $file->storeAs('uploads/pictures', $fileName, 'public');
                    $user->picture_path = 'uploads/pictures/' . $fileName; // حفظ مسار الصورة في قاعدة البيانات
                    $user->save();

                }else if(!$request->existing_picture && $user->picture_path ){

                  Storage::delete('public/' . $user->picture_path);
                  $user->update(['picture_path' => null]);
                  $user->save();

                }


                if ($request->hasFile('cv')) {
                    $file = $request->file('cv');
                     $ex = $file->getClientOriginalExtension();
                     $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME); // الحصول على اسم الملف بدون الامتداد

                    $fileName = $originalName . '_' . time() . '.' . $ex; // إنشاء اسم فريد للملف
                    $file->storeAs('uploads/files', $fileName, 'public');
                    $user->file_path = 'uploads/files/' . $fileName; // حفظ مسار الصورة في قاعدة البيانات
                    $user->save();

                }else if(!$request->existing_cv && $user->file_path){

                  Storage::delete('public/' . $user->file_path);
                  $user->file_path = null;
                  $user->save();
                // $user->update(['file_path' => null]);
                // Storage::disk('public')->delete($user->file_path); // حذف الملف من مجلد التخزين
                // $user->update(['file_path' => null]); // تحديث قاعدة البيانات

                }
                // $user->save();

        $notifications = new Notification();
        $notifications->user_id = Auth::user()->id;
        $notifications->title = 'تعديل حسابي';
        $notifications->body = 'لقد قمت بتعديل معلوماتك الشخصية بنجاح';
        $notifications->save();

        return redirect()->route('UserAdmin.index')->with('success_mine', 'تم تعديل معلوماتك بنجاح');
    }
}
