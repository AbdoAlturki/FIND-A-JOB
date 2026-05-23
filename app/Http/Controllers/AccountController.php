<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Company;
use App\Models\Job_sekeer;
use Illuminate\Http\Request;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;



class AccountController extends Controller
{
    
    public function index(){
        $user=User::where('id',Auth::user()->id)->first();
        return view('AccountManagment.index',compact('user'));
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
            $user->save();


           if(Auth::user()->role_id ==3){
            $request->validate([
                
                'health_status' => 'required',
            ], [
                'health_status.required' => 'يجب إختيار الحالة الصحية',
            ]);

            if($request->health_status==0){
                $request->validate([
                'disability_type' => 'required',
                
            ], [
                'disability_type.required' => 'يجب كتابة نوع الاعاقة',
            ]);
            
            }


            $job_sekeer = Job_sekeer::where('user_id', Auth::user()->id)->firstOrFail(); 
            $job_sekeer->health_status= $request->health_status;
            $job_sekeer->disability_type= $request->disability_type;
            $job_sekeer->save();

           }else{
           // dd($request->role_name);
            $request->validate([
                'company_domain' => 'required',
                'tax_number' => 'required',
                'commercial_registration_number' => 'required',
            ], [
                'company_domain.required' => 'يجب إدخال مجال أو تخصص الشركة',
                'tax_number.required' => 'يجب إدخال الرقم الضريبي للشركة',
                'commercial_registration_number.required' => 'يجب إدخال رقم السجل التجاري  للشركة',
            ]);
            //  dd($request->role_name);
            $company = Company::where('user_id', Auth::user()->id)->firstOrFail(); 
            $company->company_domain= $request->company_domain;
            $company->company_description= $request->company_description;
            $company->tax_number= $request->tax_number;
            $company->commercial_registration_number= $request->commercial_registration_number;
            $company->save();
          //  dd('Company saved'); // التحقق من حفظ الشركة بنجاح
           }
          // dd('Reached redirect');  
          
            $notifications = new Notification();
            $notifications->user_id = Auth::user()->id;
            $notifications->title = 'تعديل حسابي';
            $notifications->body = 'لقد قمت بتعديل معلوماتك الشخصية بنجاح';
            $notifications->save();

            return redirect()->route('AccountManagment.index')->with('success', 'تم تعديل الحساب بنجاح');
        
    }
    
    
    

}
