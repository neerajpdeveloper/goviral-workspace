<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AttendanceLeaveController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DesignationController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Middleware\CheckRole;
use App\Http\Middleware\CheckUserStatus;
use App\Http\Middleware\CheckManageEmployees;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\ChatMessengerController;
use App\Http\Controllers\WhatsAppController;


/*
|--------------------------------------------------------------------------
| Guest / Authentication Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.perform');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Protected Routes (Auth & Active User Check)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', CheckUserStatus::class])->group(function () {


Route::prefix('mail')->name('mail.')->group(function () {
    Route::get('/inbox', [MailController::class, 'inbox'])->name('inbox');
    Route::get('/sent', [MailController::class, 'sent'])->name('sent');
    Route::get('/compose', [MailController::class, 'compose'])->name('compose');
    Route::post('/send', [MailController::class, 'store'])->name('store');
    Route::get('/{id}', [MailController::class, 'show'])->name('show');
});

Route::prefix('chat')->name('chat.')->group(function () {
Route::get('/', function () {
        return view('chat.index');
    })->name('index');
Route::get('/conversations', [ChatMessengerController::class, 'getChatConversations'])->name('conversations');
Route::get('/messages/{receiverId}', [ChatMessengerController::class, 'getChatMessages'])->name('messages');
Route::post('/send', [ChatMessengerController::class, 'sendChatMessage'])->name('send');
});


Route::get('/whatsapp/send', [WhatsAppController::class, 'sendWhatsAppMessage']);
// Route::get('/whatsapp/webhook', [WhatsAppController::class, 'verifyWebhook']);
// Route::post('/whatsapp/webhook', [WhatsAppController::class, 'receiveWebhook']);


    Route::get('/api/calendar/attendance', [EmployeeController::class, 'getAttendanceEvents'])->name('api.calendar.attendance');
    // Dashboard
    Route::get('/', [DashboardController::class, 'index']);
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/api/holidays/{year}', [DashboardController::class, 'getHolidays'])->name('api.holidays');

    Route::get('/calendar', function () {
    return view('calendar');
    })->name('calendar.index');

    // Attendance & Leave Dashboard
    Route::get('/attendance', [AttendanceLeaveController::class, 'index'])->name('attendance.index');
    Route::post('/attendance/clock-in', [AttendanceLeaveController::class, 'clockIn'])->name('attendance.clockIn');
    Route::post('/attendance/clock-out', [AttendanceLeaveController::class, 'clockOut'])->name('attendance.clockOut');
    Route::post('/portal/attendance/toggle', [AttendanceLeaveController::class, 'toggle'])->name('portal.attendance.toggle');

    // Leave Routes
    Route::post('/leave/store', [AttendanceLeaveController::class, 'storeLeave'])->name('leave.store');
    Route::get('/my-profile', [EmployeeController::class, 'profile'])->name('employee.my-profile');

Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::post('/projects/{project}/comments', [ProjectController::class, 'addComment'])->name('projects.addComment');
Route::post('/projects/{id}/update-status', [ProjectController::class, 'updateStatus'])->name('projects.updateStatus');

Route::get('/milestones', [ProjectController::class, 'milestonesIndex'])->name('milestones.index');
Route::post('/milestones', [ProjectController::class, 'storeMilestone'])->name('milestones.store');
Route::put('/milestones/{milestone}', [ProjectController::class, 'updateMilestone'])->name('milestones.update');
Route::delete('/milestones/{milestone}', [ProjectController::class, 'deleteMilestone'])->name('milestones.destroy');
Route::patch('/milestones/{id}/assignee', [ProjectController::class, 'updateAssignee'])->name('milestones.updateAssignee');
Route::patch('/milestones/{id}/status', [ProjectController::class, 'updateStatusMilestone'])->name('milestones.updateStatus');
Route::post('/milestones/{id}/comment', [ProjectController::class, 'addCommentMilestone'])->name('milestones.addComment');

    // Employees Resource Routes (Protected with CheckManageEmployees middleware)
    Route::middleware([CheckManageEmployees::class])->group(function () {
        Route::resource('employees', EmployeeController::class);
            Route::get('/employees/{id}/view-data', [EmployeeController::class, 'getViewData'])->name('employees.view-data');
        Route::get('/employees/{id}/edit-data', [EmployeeController::class, 'getEditData'])->name('employees.edit-data');

        Route::get('employees/{employee}/documents', [EmployeeController::class, 'documentIndex'])->name('employees.documents.index');
        Route::post('employees/{employee}/documents', [EmployeeController::class, 'documentStore'])->name('employees.documents.store');
        Route::delete('employee-documents/{document}', [EmployeeController::class, 'documentDestroy'])->name('employees.documents.destroy');
    });

    /*
    |--------------------------------------------------------------------------
    | Admin & HR Only Protected Routes (Custom Role Middleware)
    |--------------------------------------------------------------------------
    */
    Route::middleware([CheckRole::class . ':admin,hr'])->group(function () {
        Route::get('/admin/employee-record/{id}', [AttendanceLeaveController::class, 'getEmployeeRecord']);
        // Roles & Permissions Route
        Route::get('/admin/roles', [RolePermissionController::class, 'index'])->name('roles.index');
        Route::post('/admin/roles', [RolePermissionController::class, 'storeRole'])->name('roles.store');
        Route::put('/admin/roles/{role}/permissions', [RolePermissionController::class, 'updateRolePermissions'])->name('roles.update');
        Route::post('/permissions', [RolePermissionController::class, 'storePermission'])->name('permissions.store');
        Route::put('/permissions/{permission}', [RolePermissionController::class, 'updatePermission'])->name('permissions.update');
        Route::delete('/permissions/{permission}', [RolePermissionController::class, 'destroyPermission'])->name('permissions.destroy');
        
        // Leave Status Approval
        Route::post('/leave/{leave}/status', [AttendanceLeaveController::class, 'updateLeaveStatus'])->name('leave.updateStatus');

        // Designations Management
       Route::resource('designations', DesignationController::class)->except(['show', 'create', 'edit']);
      // Departments Routes (Store, Update, Delete)
       Route::post('/departments', [DesignationController::class, 'storeDepartment'])->name('departments.store');
       Route::put('/departments/{department}', [DesignationController::class, 'updateDepartment'])->name('departments.update');
       Route::delete('/departments/{department}', [DesignationController::class, 'destroyDepartment'])->name('departments.destroy');   
    });
});