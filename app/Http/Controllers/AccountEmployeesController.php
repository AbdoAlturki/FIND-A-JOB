<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Http\Request;

class AccountEmployeesController extends Controller
{
    public function index(){
        $user=User::where('id',Auth::user()->id)->first();
        return view('AccountManagmentEmployees.index',compact('user'));
    }

    public function update(Request $request, $id) {
       
    
            $request->validate([
                'name' => 'required',
                'user_name' => 'required|unique:users,user_name,'. $id,
                'email' => 'required|email|unique:users,email,' . $id,
                'location' => 'required',
                'phone_number' => 'nullable|regex:/^09[1-5][0-9]{7}$/',
                'date' => 'required|date|before_or_equal:today',
                'password' => $request->password != "" 
                 ? ['required', 'min:8', Rules\Password::defaults()]
                 : [],
            ], [
                'name.required' => 'يجب ادخال الاسم الشخصي',
                'user_name.required' => 'يجب ادخال اسم المستخدم',
                'user_name.unique' => 'اسم المستخدم موجود بالفعل',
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
            ]);

            $user = User::findOrFail($id);
            $user->name = $request->name;
            $user->user_name = $request->user_name;
            $user->email = $request->email;
            $user->location = $request->location;
            $user->phone_number = $request->phone_number;
            $user->date = $request->date;
            $user->password = Hash::make($request->password);
            $user->save();

            $notifications = new Notification();
            $notifications->user_id = Auth::user()->id;
            $notifications->title = 'تعديل حسابي';
            $notifications->body = 'لقد قمت بتعديل معلوماتك الشخصية بنجاح';
            $notifications->save();
    
            return redirect()->route('AccountManagmentEmployees.index')->with('success', 'تم تعديل الحساب بنجاح');
        }
}
