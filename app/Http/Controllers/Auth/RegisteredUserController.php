<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Job_sekeer;
use App\Models\Company;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        //  dd( Hash::make('11111111'));
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        //  dd($request->role_id);
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed','min:8', Rules\Password::defaults()],
            'user_name' => 'required',
            'location' => 'required',
            'date' => 'required|date|before_or_equal:today',
            'role_id' => 'required',
        ], [
            'name.required' => 'يجب ادخال الاسم الشخصي',
            'user_name.required' => 'يجب ادخال اسم المستخدم',
            'user_name.unique' => 'اسم المستخدم موجود بالفعل',
            'email.required' => 'يجب ادخال البريد الالكتروني',
            'email.email' => 'صيغة البريد الالكتروني غير صحيحة',
            'email.unique' => 'البريد الالكتروني موجود بالفعل',
            'location.required' => 'يجب ادخال الموقع',
            'date.required' => 'يجب ادخال التاريخ',
            'date.date' => 'صيغة التاريخ غير صحيحة',
            'password.required' => 'ادخل كلمة المرور',
            'password.min' => 'كلمة المرور يجب ان تحتوي على الاقل 8 احرف',
            'password.confirmed' => 'عدم التطابق مع حقل تأكيد كلمة المرور',
            'date.before_or_equal' => 'لا يمكن إدخال تاريخ في المستقبل',
            'role_id.required' =>'يجب إختيار نوع المستخدم',
        ]);






        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'user_name' =>$request->user_name,
            'location'=>$request->location,
            'date'=>$request->date,
            'role_id'=>$request->role_id,

        ]);

        $new_user_id = User::where('email', $request->email)
                                      ->value('id');

        if($request->role_id=="3"){
            $job_sekeer=new Job_sekeer();
            $job_sekeer->user_id= $new_user_id;
            $job_sekeer->save();

        }else{
            $company=new Company();
            $company->user_id= $new_user_id;
            $company->save();
        }

        event(new Registered($user));

        Auth::login($user);

        return redirect(RouteServiceProvider::HOME);
    }
}
