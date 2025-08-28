<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HrdController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\UserController;

Route::middleware(\App\Http\Middleware\LogoutAuth::class)->group(function (){
    Route::get('/', function () {
        return view('content.login');
    });
    Route::post('/login', [AuthController::class, 'act_login']);
});
Route::middleware(\App\Http\Middleware\LoginAuth::class)->group(function (){

    //  MODUL HRD
    Route::get('/dashboard', [HrdController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard/profile', [HrdController::class, 'profile'])->name('dashboard.profile');
    Route::post('/dashboard/profile/update', [HrdController::class, 'profile_update'])->name('dashboard.profile.update');

    Route::get('/dashboard/profile/contact', [HrdController::class, 'profile_contact'])->name('dashboard.profile.contact');
    Route::post('/dashboard/profile/add-contact', [HrdController::class, 'profile_contact_add'])->name('dashboard.profile.contact.add');
    Route::get('/dashboard/profile/data-contact', [HrdController::class, 'profile_contact_data'])->name('dashboard.profile.contact.data');
    Route::get('/dashboard/profile/delete-contact/{id}', [HrdController::class, 'profile_contact_delete'])->name('dashboard.profile.contact.delete');

    Route::get('/dashboard/profile/education/{id}', [HrdController::class, 'profile_education'])->name('dashboard.profile.education');
    Route::post('/dashboard/profile/education-add', [HrdController::class, 'profile_education_add'])->name('dashboard.profile.education.add');
    Route::get('/dashboard/profile/delete-education/{id}', [HrdController::class, 'profile_education_delete'])->name('dashboard.profile.education.delete');

    Route::get('/dashboard/profile/work', [HrdController::class, 'profile_work'])->name('dashboard.profile.work');
    Route::post('/dashboard/profile/work-add', [HrdController::class, 'profile_work_add'])->name('dashboard.profile.work.add');
    Route::get('/dashboard/profile/delete-work/{id}', [HrdController::class, 'profile_work_delete'])->name('dashboard.profile.work.delete');
    
    Route::get('/dashboard/profile/change-password', [HrdController::class, 'change_password'])->name('dashboard.profile.change_password');
    Route::post('/dashboard/profile/act-change-password', [HrdController::class, 'act_change_password'])->name('dashboard.profile.act_change_password');
    
    Route::get('/dashboard/profile/document/{id}', [HrdController::class, 'profile_document'])->name('dashboard.profile.document');
    Route::post('/dashboard/profile/document-add', [HrdController::class, 'profile_document_add'])->name('dashboard.profile.document.add');
    Route::get('/dashboard/profile/delete-document/{id}', [HrdController::class, 'profile_document_delete'])->name('dashboard.profile.document.delete');

    Route::get('/dashboard/employee', [HrdController::class, 'employee'])->name('dashboard.employee');
    Route::post('/dashboard/employee/add', [HrdController::class, 'employee_add'])->name('dashboard.employee.add');
    Route::get('/dashboard/employee/data', [HrdController::class, 'employee_data'])->name('dashboard.employee.data');
    Route::get('/dashboard/employee/edit/{id}', [HrdController::class, 'employee_edit'])->name('dashboard.employee.edit');
    Route::get('/dashboard/employee/resign/{id}', [HrdController::class, 'employee_resign'])->name('dashboard.employee.resign');
    Route::post('/dashboard/employee/act-edit', [HrdController::class, 'employee_act_edit'])->name('dashboard.employee.act_edit');
    Route::post('/dashboard/employee/act-resign', [HrdController::class, 'employee_act_resign'])->name('dashboard.employee.act_resign');
    Route::get('/dashboard/employee/pid/{id}', [HrdController::class, 'employee_pid'])->name('dashboard.employee.pid');
    Route::post('/dashboard/employee/pid-add', [HrdController::class, 'employee_pid_add'])->name('dashboard.employee.pid.add');
    Route::get('/dashboard/employee/pid-data', [HrdController::class, 'employee_pid_data'])->name('dashboard.employee.pid.data');
    Route::get('/dashboard/employee/pid-delete/{id}', [HrdController::class, 'employee_pid_delete'])->name('dashboard.employee.pid.delete');
    Route::get('/dashboard/employee/dependent/{id}', [HrdController::class, 'employee_dependent'])->name('dashboard.employee.dependent');
    Route::post('/dashboard/employee/dependent-add', [HrdController::class, 'employee_dependent_add'])->name('dashboard.employee.dependent.add');
    Route::get('/dashboard/employee/dependent-delete/{id}', [HrdController::class, 'employee_dependent_delete'])->name('dashboard.employee.dependent.delete');
    Route::get('/dashboard/employee/promotion/{id}', [HrdController::class, 'employee_promotion'])->name('dashboard.employee.promotion');
    Route::post('/dashboard/employee/promotion-add', [HrdController::class, 'employee_promotion_add'])->name('dashboard.employee.promotion.add');
    Route::get('/dashboard/employee/promotion/{id}', [HrdController::class, 'employee_promotion'])->name('dashboard.employee.promotion');
    Route::get('/dashboard/employee/mutation/{id}', [HrdController::class, 'employee_mutation'])->name('dashboard.employee.mutation');
    Route::post('/dashboard/employee/mutation-add', [HrdController::class, 'employee_mutation_add'])->name('dashboard.employee.mutation.add');
    Route::get('/dashboard/employee/mutation-delete/{id}', [HrdController::class, 'employee_mutation_delete'])->name('dashboard.employee.mutation.delete');
    
    Route::get('/dashboard/presency', [HrdController::class, 'presency'])->name('dashboard.presency');
    Route::post('/dashboard/presency/add', [HrdController::class, 'presency_add'])->name('dashboard.presency.add');
    Route::get('/dashboard/presency/data', [HrdController::class, 'presency_data'])->name('dashboard.presency.data');
    Route::get('/dashboard/presency/delete/{id}', [HrdController::class, 'presency_delete'])->name('dashboard.presency.delete');

    Route::get('/dashboard/leave', [HrdController::class, 'leave'])->name('dashboard.leave');
    Route::post('/dashboard/leave/add', [HrdController::class, 'leave_add'])->name('dashboard.leave.add');
    Route::get('/dashboard/leave/delete/{id}', [HrdController::class, 'leave_delete'])->name('dashboard.leave.delete');
    
    Route::get('/dashboard/tam', [HrdController::class, 'tam'])->name('dashboard.tam');
    Route::get('/dashboard/tam/data', [HrdController::class, 'tam_data'])->name('dashboard.tam.data');
    Route::get('/dashboard/tam/presency/{id}', [HrdController::class, 'tam_presency'])->name('dashboard.tam.presency');
    Route::get('/dashboard/tam/leave/{id}', [HrdController::class, 'tam_leave'])->name('dashboard.tam.leave');
    Route::get('/dashboard/tam/presency-data', [HrdController::class, 'tam_presency_data'])->name('dashboard.tam.presency.data');
    Route::get('/dashboard/tam/leave-data', [HrdController::class, 'tam_leave_data'])->name('dashboard.tam.leave.data');
    Route::get('/dashboard/tam/presency-emp/{id}', [HrdController::class, 'tam_presency_emp'])->name('dashboard.tam.presency.emp');
    
    Route::get('/dashboard/it-request', [HrdController::class, 'it_request'])->name('dashboard.it_request');
    Route::post('/dashboard/it-request/add', [HrdController::class, 'it_request_add'])->name('dashboard.it_request.add');
    Route::get('/dashboard/it-request/delete/{id}', [HrdController::class, 'it_request_delete'])->name('dashboard.it_request.delete');
    Route::get('/dashboard/it-request/edit/{id}', [HrdController::class, 'it_request_edit'])->name('dashboard.it_request.edit');
    Route::post('/dashboard/it-request/act-edit', [HrdController::class, 'it_request_act_edit'])->name('dashboard.it_request.act_edit');
    
    Route::get('/dashboard/approval', [HrdController::class, 'approval'])->name('dashboard.approval');
    Route::get('/dashboard/approval/data', [HrdController::class, 'approval_data'])->name('dashboard.approval.data');
    Route::get('/dashboard/approval/accept/{id}', [HrdController::class, 'approval_accept'])->name('dashboard.approval.accept');
    Route::get('/dashboard/approval/reject/{id}', [HrdController::class, 'approval_reject'])->name('dashboard.approval.reject');
    Route::post('/dashboard/approval/act-accept', [HrdController::class, 'approval_act_accept'])->name('dashboard.approval.act.accept');
    Route::post('/dashboard/approval/act-reject', [HrdController::class, 'approval_act_reject'])->name('dashboard.approval.act.reject');
    
    Route::get('/dashboard/report', [HrdController::class, 'report'])->name('dashboard.report');
    Route::post('/dashboard/report/print', [HrdController::class, 'report_print'])->name('dashboard.report.print');

    // MASTER DATA    
    Route::get('/dashboard/master', [MasterController::class, 'master'])->name('dashboard.master');
    Route::post('/dashboard/master/add', [MasterController::class, 'master_add'])->name('dashboard.master.add');
    Route::get('/dashboard/master/delete/{id}', [MasterController::class, 'master_delete'])->name('dashboard.master.delete');

    Route::get('/dashboard/parent', [MasterController::class, 'parent'])->name('dashboard.parent');
    Route::post('/dashboard/parent/add', [MasterController::class, 'parent_add'])->name('dashboard.parent.add');
    Route::get('/dashboard/parent/delete/{id}', [MasterController::class, 'parent_delete'])->name('dashboard.parent.delete');

    Route::get('/dashboard/item', [MasterController::class, 'item'])->name('dashboard.item');
    Route::post('/dashboard/item/add', [MasterController::class, 'item_add'])->name('dashboard.item.add');
    Route::get('/dashboard/item/delete/{id}', [MasterController::class, 'item_delete'])->name('dashboard.item.delete');

    Route::get('/dashboard/asset', [MasterController::class, 'asset'])->name('dashboard.asset');
    Route::post('/dashboard/asset/add', [MasterController::class, 'asset_add'])->name('dashboard.asset.add');
    Route::get('/dashboard/asset/delete/{id}', [MasterController::class, 'asset_delete'])->name('dashboard.asset.delete');
    
    Route::get('/dashboard/company', [MasterController::class, 'company'])->name('dashboard.company');
    Route::post('/dashboard/company/add', [MasterController::class, 'company_add'])->name('dashboard.company.add');
    Route::get('/dashboard/company/delete/{id}', [MasterController::class, 'company_delete'])->name('dashboard.company.delete');
    
    Route::get('/dashboard/notif', [MasterController::class, 'notif'])->name('dashboard.notif');
    Route::post('/dashboard/notif/add', [MasterController::class, 'notif_add'])->name('dashboard.notif.add');
    Route::get('/dashboard/notif/delete/{id}', [MasterController::class, 'notif_delete'])->name('dashboard.notif.delete');
    
    // PAYROLL
    Route::get('/dashboard/payroll', [PayrollController::class, 'payroll'])->name('dashboard.payroll');
    Route::get('/dashboard/payroll/data', [PayrollController::class, 'payroll_data'])->name('dashboard.payroll.data');

    Route::get('/dashboard/payroll-trans', [PayrollController::class, 'payroll_trans'])->name('dashboard.payroll.trans');

    //MODUL USER
    Route::get('/user', [UserController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/user/profile', [HrdController::class, 'profile'])->name('user.profile');
    Route::get('/user/profile/contact', [HrdController::class, 'profile_contact'])->name('user.profile.contact');
    Route::get('/user/profile/work', [HrdController::class, 'profile_work'])->name('user.profile.work');
    Route::get('/user/profile/education/{id}', [HrdController::class, 'profile_education'])->name('user.profile.education');
    Route::get('/user/profile/change-password', [HrdController::class, 'change_password'])->name('user.profile.change_password');
    Route::get('/user/profile/document/{id}', [HrdController::class, 'profile_document'])->name('user.profile.document');

    Route::get('/user/employee/pid/{id}', [HrdController::class, 'employee_pid'])->name('user.employee.pid');
    Route::get('/user/employee/slip/{id}', [UserController::class, 'slip'])->name('user.slip');

    Route::get('/user/presency', [HrdController::class, 'presency'])->name('user.presency');
    Route::get('/user/leave', [HrdController::class, 'leave'])->name('user.leave');
    Route::get('/user/tam', [UserController::class, 'tam'])->name('user.tam');
    
    Route::get('/user/tam/presency/{id}', [HrdController::class, 'tam_presency'])->name('user.tam.presency');
    Route::get('/user/tam/leave/{id}', [HrdController::class, 'tam_leave'])->name('user.tam.leave');
    Route::get('/user/tam/presency-emp/{id}', [HrdController::class, 'tam_presency_emp'])->name('user.tam.presency.emp');
    
    Route::get('/user/sppd', [UserController::class, 'sppd'])->name('user.sppd');
    Route::post('/user/sppd/add', [UserController::class, 'sppd_add'])->name('user.sppd.add');
    Route::get('/user/sppd/delete/{id}', [UserController::class, 'sppd_delete'])->name('user.sppd.delete');

    Route::get('/user/car', [UserController::class, 'car'])->name('user.car');
    Route::post('/user/car/add', [UserController::class, 'car_add'])->name('user.car.add');
    Route::get('/user/car/delete/{id}', [UserController::class, 'car_delete'])->name('user.car.delete');

    Route::get('/user/purchase', [UserController::class, 'purchase'])->name('user.purchase');
    Route::post('/user/purchase/add', [UserController::class, 'purchase_add'])->name('user.purchase.add');
    Route::get('/user/purchase/delete/{id}', [UserController::class, 'purchase_delete'])->name('user.purchase.delete');

    Route::get('/user/it-request', [HrdController::class, 'it_request'])->name('user.it_request');
    Route::get('/user/it-request/edit/{id}', [HrdController::class, 'it_request_edit'])->name('dashboard.it_request.edit');
    
    Route::get('/user/approval', [UserController::class, 'approval'])->name('user.approval');
    Route::get('/user/approval/data', [UserController::class, 'approval_data'])->name('user.approval.data');
    // Route::get('/user/approval/accept/{id}', [HrdController::class, 'approval_accept'])->name('user.approval.accept');
    // Route::get('/user/approval/reject/{id}', [HrdController::class, 'approval_reject'])->name('user.approval.reject');
    
    Route::get('/user/help', [UserController::class, 'help'])->name('user.help');

    Route::get('/user/comment', [UserController::class, 'comment'])->name('user.comment');
    Route::post('/user/comment/add', [UserController::class, 'comment_add'])->name('user.comment.add');
    
    Route::get('/user/report', [HrdController::class, 'report'])->name('user.report');
    Route::post('/user/report/print', [HrdController::class, 'report_print'])->name('user.report.print');

    Route::get('/logout', [AuthController::class, 'logout']);
});

