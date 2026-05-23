<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\CommunicationController;
use App\Http\Controllers\OrderController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['guest'])->group(function () {
       //بداية ادارة الاعلانات زائر
       Route::get('/AnnouncementManagmentVisitor', [App\Http\Controllers\AnnouncementVisitorController::class, 'index'])->name('AnnouncementManagmentVisitor.index');
       Route::get('/AnnouncementManagmentVisitor/more/{id}', [App\Http\Controllers\AnnouncementVisitorController::class, 'more'])->name('AnnouncementManagmentVisitor.more');
       Route::get('/AnnouncementManagmentVisitor/owner_information/{id}', [App\Http\Controllers\AnnouncementVisitorController::class, 'owner_information'])->name('AnnouncementManagmentVisitor.owner_information');
       Route::post('/AnnouncementManagmentVisitor/index/search', [App\Http\Controllers\AnnouncementVisitorController::class, 'index'])->name('AnnouncementManagmentVisitor.search');
     //نهاية ادارة الاعلانات زائر

      //بداية المستخدمين زائر
    //  Route::get('/usersVisitor', [App\Http\Controllers\UserVisitorController::class, 'index'])->name('UserVisitor.index');
    //  Route::get('/usersVisitor/more/{id}', [App\Http\Controllers\UserVisitorController::class, 'more'])->name('UserVisitor.more');
    //نهاية المستخدمين زائر

    // بداية الصفحة الرئيسية زائر

   Route::get('/dashboardVisitor', [App\Http\Controllers\DashboardVisitorController::class, 'index'])->name('DashboardVisitor.index');
   Route::post('/dashboardVisitor/index/search', [App\Http\Controllers\DashboardVisitorController::class, 'index'])->name('DashboardVisitor.search');
  //نهاية الصفحة الرئيسية زائر
});



// بداية الصفحة الرئيسية

Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('Dashboard.index')
    ->middleware(['auth', 'verified']);

// })->middleware(['auth', 'verified'])->name('dashboard');

//نهاية الصفحة الرئيسية

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');









    //بداية ادارة الاعلانات الموظفين
    Route::get('/AnnouncementManagmentEmployees', [App\Http\Controllers\AnnouncementEmployeesController::class, 'index'])->name('AnnouncementManagmentEmployees.index');
    Route::get('/AnnouncementManagmentEmployees/edit/{id}', [App\Http\Controllers\AnnouncementEmployeesController::class, 'edit'])->name('AnnouncementManagmentEmployees.edit');
    Route::put('/AnnouncementManagmentEmployees/update/{id}', [App\Http\Controllers\AnnouncementEmployeesController::class, 'update'])->name('AnnouncementManagmentEmployees.update');
    Route::post('/AnnouncementManagmentEmployees/index/search', [App\Http\Controllers\AnnouncementEmployeesController::class, 'index'])->name('AnnouncementManagmentEmployees.search');
    //نهاية ادارة الاعلانات الموظفين

    //بداية ادارة التخصصات
    Route::get('/specialization', [App\Http\Controllers\SpecializationController::class, 'index'])->name('Specialization.index');
    Route::put('/specialization/update/{id}', [App\Http\Controllers\SpecializationController::class, 'update'])->name('Specialization.update');
    Route::post('/specialization/store', [App\Http\Controllers\SpecializationController::class, 'store'])->name('Specialization.store');
    Route::put('/specialization/delete/{id}', [App\Http\Controllers\SpecializationController::class, 'delete'])->name('Specialization.delete');
    Route::post('/specialization/index/search', [App\Http\Controllers\SpecializationController::class, 'index'])->name('Specialization.search');

    //نهاية إدارة التخصصات

   //بداية المستخدمين أدمن
     Route::get('/usersAdmin', [App\Http\Controllers\UserAdminController::class, 'index'])->name('UserAdmin.index');
    Route::get('/usersAdmin/create', [App\Http\Controllers\UserAdminController::class, 'create'])->name('UserAdmin.create');
    Route::post('/usersAdmin/store', [App\Http\Controllers\UserAdminController::class, 'store'])->name('UserAdmin.store');
    Route::get('/usersAdmin/edit/{id}', [App\Http\Controllers\UserAdminController::class, 'edit'])->name('UserAdmin.edit');
    Route::put('/usersAdmin/update/{id}', [App\Http\Controllers\UserAdminController::class, 'update'])->name('UserAdmin.update');
    Route::put('/usersAdmin/update_my_information/{id}', [App\Http\Controllers\UserAdminController::class, 'update_my_information'])->name('UserAdmin.update_my_information');
    Route::post('/usersAdmin/search', [App\Http\Controllers\UserAdminController::class, 'index'])->name('UserAdmin.search');
   //نهاية المستخدمين أدمن

   //بداية المستخدمين موظفين
   Route::get('/usersEmployees', [App\Http\Controllers\UserEmployeesController::class, 'index'])->name('UserEmployees.index');
   Route::get('/usersEmployees/more/{id}', [App\Http\Controllers\UserEmployeesController::class, 'more'])->name('UserEmployees.more');
   Route::post('/usersEmployees/index/search', [App\Http\Controllers\UserEmployeesController::class, 'index'])->name('UserEmployees.search');
   Route::put('/usersEmployees/update_my_information/{id}', [App\Http\Controllers\UserEmployeesController::class, 'update_my_information'])->name('UserEmployees.update_my_information');
   //نهاية المستخدمين موظفين

    // بداية المستخدمين
    Route::get('/users', [UserController::class, 'index'])->name('User.index');
    Route::put('/users/update/{id}', [UserController::class, 'update'])->name('User.update');
    // Route::get('/users/more/{id}', [UserController::class, 'more'])->name('User.more');
    // Route::post('/users/index/search', [UserController::class, 'index'])->name('User.search');

    // نهاية المستخدمين

    //بداية ادارة الاعلانات أدمن
    Route::get('/AnnouncementManagmentAdmin', [App\Http\Controllers\AnnouncementAdminController::class, 'index'])->name('AnnouncementManagmentAdmin.index');
    Route::get('/AnnouncementManagmentAdmin/edit/{id}', [App\Http\Controllers\AnnouncementAdminController::class, 'edit'])->name('AnnouncementManagmentAdmin.edit');
    Route::put('/AnnouncementManagmentAdmin/update/{id}', [App\Http\Controllers\AnnouncementAdminController::class, 'update'])->name('AnnouncementManagmentAdmin.update');
    Route::post('/AnnouncementManagmentAdmin/index/search', [App\Http\Controllers\AnnouncementAdminController::class, 'index'])->name('AnnouncementManagmentAdmin.search');
    //نهاية ادارة الاعلانات أدمن


   // بداية حسابي أدمن
//    Route::get('/AccountManagmentAdmin', [App\Http\Controllers\AccountAdminController::class, 'index'])->name('AccountManagmentAdmin.index');
//    Route::put('/AccountManagmentAdmin/update/{id}', [App\Http\Controllers\AccountAdminController::class, 'update'])->name('AccountManagmentAdmin.update');
   // نهاية حسابي أدمن

   // بداية حسابي موظفيين
//    Route::get('/AccountManagmentEmployees', [App\Http\Controllers\AccountEmployeesController::class, 'index'])->name('AccountManagmentEmployees.index');
//    Route::put('/AccountManagmentEmployees/update/{id}', [App\Http\Controllers\AccountEmployeesController::class, 'update'])->name('AccountManagmentEmployees.update');
   // نهاية حسابي موظفيين

   // بداية حسابي
    // Route::get('/AccountManagment', [AccountController::class, 'index'])->name('AccountManagment.index');
    // Route::put('/AccountManagment/update/{id}', [AccountController::class, 'update'])->name('AccountManagment.update');
    // نهاية حسابي

    // بداية إدارة الإعلانات
    Route::get('/AnnouncementManagment', [AnnouncementController::class, 'index'])->name('AnnouncementManagment.index');
    Route::get('/AnnouncementManagment/my_announcement', [AnnouncementController::class, 'my_announcement'])->name('AnnouncementManagment.my_announcement');
    Route::post('/AnnouncementManagment/my_announcement/search', [AnnouncementController::class, 'my_announcement'])->name('AnnouncementManagment.my_announcement_search');
    Route::get('/AnnouncementManagment/create', [AnnouncementController::class, 'create'])->name('AnnouncementManagment.create');
    Route::post('/AnnouncementManagment/store', [AnnouncementController::class, 'store'])->name('AnnouncementManagment.store');
    Route::get('/AnnouncementManagment/edit/{id}', [AnnouncementController::class, 'edit'])->name('AnnouncementManagment.edit');
    Route::put('/AnnouncementManagment/update/{id}', [AnnouncementController::class, 'update'])->name('AnnouncementManagment.update');
    Route::put('/AnnouncementManagment/delete/{id}', [AnnouncementController::class, 'delete'])->name('AnnouncementManagment.delete');
    Route::get('/AnnouncementManagment/more/{id}', [AnnouncementController::class, 'more'])->name('AnnouncementManagment.more');
    Route::get('/AnnouncementManagment/owner_information/{id}', [AnnouncementController::class, 'owner_information'])->name('AnnouncementManagment.owner_information');
    Route::post('/AnnouncementManagment/index/search', [AnnouncementController::class, 'index'])->name('AnnouncementManagment.search');
    // نهاية إدارة الإعلانات

    // بداية إدارة التواصل
    Route::get('/CommunicationManagment/chat/{id}', [CommunicationController::class, 'chat'])->name('CommunicationManagment.chat');

    Route::post('/CommunicationManagment/store/{receive_user_id}', [CommunicationController::class, 'store'])->name('CommunicationManagment.store');
    Route::post('/CommunicationManagment/chat/{id}/search', [CommunicationController::class, 'chat'])->name('CommunicationManagment.search');
    Route::put('/CommunicationManagment/update/{id}', [CommunicationController::class, 'update'])->name('CommunicationManagment.update');
    Route::put('/CommunicationManagment/delete/{id}', [CommunicationController::class, 'delete'])->name('CommunicationManagment.delete');
    // نهاية إدارة التواصل

    // بداية إدارة الطلبات
    Route::match(['get', 'PUT'], '/OrderManagment', [OrderController::class, 'index'])->name('OrderManagment.index');
    // Route::get('/OrderManagment', [OrderController::class, 'index'])->name('OrderManagment.index');
    // Route::get('/OrderManagment/edit/{id}', [OrderController::class, 'edit'])->name('OrderManagment.edit');
    Route::put('/OrderManagment/update_company', [OrderController::class, 'update_company'])->name('OrderManagment.update_company');

    Route::put('/OrderManagment/update/{order_id}/{announcement_id}', [OrderController::class, 'update'])->name('OrderManagment.update');
    Route::put('/OrderManagment/delete/{id}', [OrderController::class, 'delete'])->name('OrderManagment.delete');
    Route::get('/OrderManagment/show/{order_id}/{user_id}', [OrderController::class, 'show'])->name('OrderManagment.show');
    Route::post('/OrderManagment/store/{announcement_id}/{job_sekeer_id}', [OrderController::class, 'store'])->name('OrderManagment.store');
    // نهاية إدارة الطلبات

    // بداية الاشعارات
       Route::put('/Notification/delete/{id}', [App\Http\Controllers\NotificationController::class, 'delete'])->name('Notification.delete');
       Route::get('/Notification/readed/{id}', [App\Http\Controllers\NotificationController::class, 'read'])->name('Notification.read');
       Route::get('/Notification/{user_id}', [App\Http\Controllers\NotificationController::class, 'all'])->name('Notification.all');
       Route::put('/Notification/readed/{type}', [App\Http\Controllers\NotificationController::class, 'readed'])->name('Notification.readed');
       Route::put('/Notification/read-all', [App\Http\Controllers\NotificationController::class, 'readAll'])->name('Notification.readAll');
       Route::put('/Notification/delete_all', [App\Http\Controllers\NotificationController::class, 'delete_all'])->name('Notification.delete_all');
     // نهاية الاشعارات


});

require __DIR__.'/auth.php';
