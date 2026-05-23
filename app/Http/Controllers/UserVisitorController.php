<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserVisitorController extends Controller
{
    public function index(){
        $users=User::orderBy('id','ASC')->get();
         return view('UsersVisitor.index',compact("users"));
     }

     public function more($id){
        $user = User::findOrFail($id);
        return view('UsersVisitor.more',compact('user'));
    }
}
