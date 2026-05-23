<?php

namespace App\Http\Controllers;
use App\Models\Specialization;
use Illuminate\Http\Request;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class SpecializationController extends Controller
{
    public function index(Request $request)
    {
        if($request->input('search')){

            $specializations = Specialization::where('specialization_name', 'like', '%' . $request->search . '%')

            ->where("specialization_status", 1)
            ->orderBy('specialization_name', 'ASC')
            ->get();
           }
            else{
               $specializations = Specialization::where("specialization_status", 1)->orderBy('specialization_name', 'ASC')->get();
            }


        return view('Specialization.index', compact('specializations'));
    }

    public function update(Request $request, $id){

        // $request->validate([
        //     'specialization_name' => 'required',
        // ], [
        //     'specialization_name.required' => 'يجب ادخال إسم التخصص',
        // ]);

        $existing_specialization=Specialization::where('specialization_name',$request->specialization_name)->value('id');

        if(empty($existing_specialization)){

        $specialization = Specialization::findOrFail($id);
        //هذا السطر لاضافة الاسم القديم للتخصص
        $old_specialization_name=$specialization->specialization_name;

        $specialization->specialization_name = $request->specialization_name;
        $specialization->save();

        $notifications = new Notification();
        $notifications->user_id = Auth::user()->id;
        $notifications->title = 'تعديل التخصص';
        $notifications->body = 'لقد قمت بتعديل اسم التخصص بنجاح '.'<h1>الاسم السابق: '.$old_specialization_name.'</h1><br><h1>الاسم الحالي: '.$request->specialization_name.'</h1>';
        $notifications->save();

      return redirect()->route('Specialization.index')->with('success', 'تم تعديل إسم التخصص بنجاح');
      }else{
       return redirect()->route('Specialization.index')->with('error', 'إسم التخصص الذي أدخلته موجود مسبقا');

    }
    }

    public function store(Request $request){

        $existing_specialization =Specialization::where('specialization_name',$request->specialization_name)->value('id');

        if(empty($existing_specialization)){

        $specialization = new Specialization();

        $specialization->specialization_name = $request->specialization_name;
        $specialization->save();

        $notifications = new Notification();
        $notifications->user_id = Auth::user()->id;
        $notifications->title = 'إضافة التخصص';
        $notifications->body = 'لقد قمت باضافة التخصص بنجاح '.'<h1>إسم التخصص: '.$request->specialization_name.'</h1>';
        $notifications->save();

      return redirect()->route('Specialization.index')->with('success', 'تم إضافة التخصص بنجاح');
      }else{
       return redirect()->route('Specialization.index')->with('error', 'إسم التخصص الذي أدخلته موجود مسبقا');

    }
}


    public function delete($id){

        $specialization = Specialization::findOrFail($id);

        $specialization->specialization_status =0;
        $specialization->save();
        // dd($request->all());

        $notifications = new Notification();
        $notifications->user_id = Auth::user()->id;
        $notifications->title = 'حذف التخصص';
        $notifications->body = 'لقد قمت بحذف التخصص بنجاح '.'<h1>اسم التخصص: '.$specialization->specialization_name.'</h1>';
        $notifications->save();

      return redirect()->route('Specialization.index')->with('success', 'تم حذف التخصص بنجاح');


    }
    }


