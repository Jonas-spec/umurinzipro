<?php
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\SupervisorController;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\TechnicianController;
use App\Http\Controllers\MechanicController;
use App\Http\Controllers\TailorController;
use App\Http\Controllers\CraftsPersonController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\RegisterRepairController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\RepairController;
use App\Http\Controllers\Auth\RegisteredUser2Controller;
use App\Http\Controllers\BusinessPersonController;
use App\Http\Controllers\ActivityReportController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\WebController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\UpdateController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SmsController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\MeetingController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\TransactionsController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\LearningController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ConnectionController;


Route::get('/', function () {
    return view('web.index');
})->name('home');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
});

require __DIR__.'/auth.php';
//Google
Route::get('/google/redirect', [GoogleController::class, 'redirect'])->name('google.redirect');
Route::get('/auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.index'); // or your admin dashboard view
    })->name('dashboard');
});

// -- Dashboard routes protected by respective role middleware -- //

Route::middleware(['auth', 'client'])->group(function () {
    Route::get('/client/dashboard', [HomeController::class, 'clientDashboard'])->name('client.dashboard');
    Route::get('/client', [ClientController::class, 'index'])->name('client.index');
});

// Step 1: Show client form (step=1)
Route::get('/register', function () {
    return redirect()->route('register.step', ['step' => 1]);
})->name('register.start');

// Show step form based on step param
Route::get('/register/step/{step}', function ($step) {
    $client_id = session('client_id');
    $device_id = session('device_id');
    return view('register', compact('step', 'client_id', 'device_id'));
})->name('register.step');

// Store Client
Route::post('/clients', [ClientController::class, 'store'])->name('clients.store');

// Store Device
Route::post('/devices', [DeviceController::class, 'store'])->name('devices.store');

// Store Technician
Route::post('/technicians', [TechnicianController::class, 'store'])->name('technicians.store');
Route::get('/register/step/{step}', [RegisterController::class, 'showStep'])->name('register.step');


Route::middleware(['auth', 'manager'])->group(function () {
    Route::get('/manager/dashboard', [HomeController::class, 'managerDashboard'])->name('manager.dashboard');
    Route::get('/manager/index', [ManagerController::class, 'index'])->name('manager.index');
    Route::get('manager/register_repair', [ManagerController::class, 'registerRepair'])->name('manager.register_repair');
});
Route::middleware(['auth', 'manager'])->group(function () {
    Route::get('/manager/view-data', [RegisterRepairController::class, 'registerViewData'])->name('manager.register_view_data');
});
Route::middleware(['auth', 'manager'])->group(function () {
    Route::get('/manager/device', [ReportController::class, 'device'])->name('manager.device');
});

Route::middleware(['auth', 'manager'])->group(function () {
    Route::get('/manager/technicians', [ReportController::class, 'technicians'])->name('manager.technicians');
});

Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
Route::delete('/reports/{table}/{id}', [ReportController::class, 'deleteRow'])->name('reports.delete');
Route::get('/reports/export', [ReportController::class, 'exportReport'])->name('reports.export');
Route::post('/reports/export-pdf', [ReportController::class, 'exportPdf'])->name('reports.exportPdf');



Route::middleware(['auth', 'technician'])->group(function () {
    Route::get('/technician/reports', [TechnicianReportController::class, 'index'])->name('technician.reports');
});


Route::middleware(['auth', 'supervisor'])->group(function () {
    Route::get('/supervisor/dashboard', [HomeController::class, 'supervisorDashboard'])->name('supervisor.dashboard');
});
Route::prefix('supervisor')->name('supervisor.')->middleware(['auth', 'supervisor'])->group(function () {
    Route::get('/', [SupervisorController::class, 'index'])->name('index'); 
});


Route::middleware(['auth', 'businessperson'])->group(function () {
    Route::get('/business/dashboard', [HomeController::class, 'businessDashboard'])->name('business.dashboard');
    Route::get('/businessperson', [BusinessPersonController::class, 'index'])->name('businessperson.index');
    Route::prefix('businessperson')->name('businessperson.')->group(function () {
        Route::get('/dashboard', [BusinessController::class, 'dashboard'])->name('dashboard');
    });
});

Route::middleware(['auth', 'businessperson'])->group(function () {
    Route::get('/businessperson', [BusinessController::class, 'index'])
         ->name('business.index');

    Route::get('/businessperson/dashboard', [BusinessController::class, 'dashboard'])
         ->name('business.dashboard');
});
Route::get('/businessperson', [BusinessController::class, 'index'])->name('businessperson.index');

Route::middleware(['auth', 'businessperson'])->group(function () {
    Route::get('/businessperson', [BusinessController::class, 'index'])
         ->name('business.index');

    Route::get('/businessperson/dashboard', [BusinessController::class, 'dashboard'])
         ->name('business.dashboard');
});
Route::middleware(['auth', 'businessperson'])->group(function () {
    Route::get('/businessperson', [BusinessController::class, 'index'])
         ->name('business.index'); // this name matches your Blade
});


Route::middleware(['auth', 'technician'])->group(function () {
    Route::get('/technician/dashboard', [HomeController::class, 'technicianDashboard'])->name('technician.dashboard');
    Route::prefix('technician')->name('technician.')->group(function () {
        Route::get('/', [TechnicianController::class, 'index'])->name('index');
        Route::get('/dashboard', [TechnicianController::class, 'dashboard'])->name('dashboard');
    });
});
Route::middleware(['auth', 'technician'])->prefix('technician')->group(function () {
    Route::get('/register_repair', [TechnicianController::class, 'registerRepair'])->name('technician.register_repair');
    Route::get('/dashboard', [TechnicianController::class, 'index'])->name('technician.index');
    // other technician routes
});
Route::get('/technician/dashboard', [TechnicianController::class, 'dashboard'])->name('technician.dashboard');



Route::middleware(['auth', 'mechanic'])->group(function () {
    Route::get('/mechanic/dashboard', [HomeController::class, 'mechanicDashboard'])->name('mechanic.dashboard');
    Route::prefix('mechanic')->name('mechanic.')->group(function () {
        Route::get('/', [MechanicController::class, 'index'])->name('index');
    });
});

Route::middleware(['auth', 'tailor'])->group(function () {
    Route::prefix('tailor')->name('tailor.')->group(function () {
        Route::get('/', [TailorController::class, 'index'])->name('index');
    });
});
Route::middleware(['auth', 'tailor'])->prefix('tailor')->name('tailor.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\TailorController::class, 'dashboard'])->name('dashboard');
});

//
Route::middleware(['auth', 'craftsperson'])->prefix('craftsperson')->group(function () {
    Route::get('/', [CraftsPersonController::class, 'index'])->name('craftsperson.index');
    Route::get('/dashboard', [CraftsPersonController::class, 'dashboard'])->name('craftsperson.dashboard');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/craftpersons', [CraftpersonController::class, 'index'])->name('craftperson.index');
});


Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::resource('users', UserController::class);
    Route::post('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggleStatus');
    Route::post('/users/{user}/change-role', [UserController::class, 'changeRole'])->name('users.changeRole');
    Route::put('/users/{user}/role', [UserController::class, 'changeRole'])->name('users.role');
    Route::post('/users/{user}/assign-roles', [UserController::class, 'assignRolesById'])->name('users.assignRolesById');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
});



// -- Register and Login Routes (no change) -- //

Route::get('/register', [RegisteredUserController::class, 'showRegister'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'register']);

// Login routes
Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

// Admin dashboard rout
Route::get('admin/index', function () {
    return view('admin.index');
});
Route::get('/admin/index', [AdminController::class, 'dashboard'])
    ->name('admin.dashboard')
    ->middleware('auth');
// Dashboard
Route::get('/admin/index', [AdminController::class, 'dashboard'])->name('admin.dashboard');

// Users
Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');

// Role-based dashboards
Route::middleware(['auth'])->group(function () {
    Route::get('/manager/index', fn() => view('manager.index'))->name('manager.dashboard');
    Route::get('/supervisor/index', fn() => view('supervisor.index'))->name('supervisor.dashboard');
    Route::get('/auth/register2', fn() => view('auth.register2'))->name('register2');
    // Add other dashboards as needed
});

Route::middleware(['auth', 'mediator'])->group(function () {
    Route::get('/mediator/dashboard', [App\Http\Controllers\HomeController::class, 'mediatorDashboard'])
        ->name('mediator.dashboard');

    // Optional: redirect /mediator to dashboard
    Route::get('/mediator', function () {
        return redirect()->route('mediator.dashboard');
    })->name('mediator.index');

    // Mediator connections / transactions
    Route::get('/mediator/connections', [ConnectionController::class, 'mediatorConnections'])
        ->name('mediator.connections');

    // View single connection / transaction
    Route::get('/mediator/connections/{id}', [ConnectionController::class, 'mediatorViewConnection'])
        ->name('mediator.connections.view');
});

//
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.index');
    })->name('dashboard');



    Route::resource('register_repair', RegisterRepairController::class);

    Route::patch('register_repair/{registerRepair}/change-status', [RegisterRepairController::class, 'changeStatus'])->name('register_repair.changeStatus');

    Route::resource('repairs', RegisterRepairController::class)->names([
        'index' => 'repairs.index',
        'create' => 'repairs.create',
        'store' => 'repairs.store',
        'show' => 'repairs.show',
        'edit' => 'repairs.edit',
        'update' => 'repairs.update',
        'destroy' => 'repairs.destroy',
    ]);

    // Register device routes
    Route::get('register-device', [RegisterRepairController::class, 'create'])->name('register_device.create');
    Route::post('register-device', [RegisterRepairController::class, 'store'])->name('register_device.store');
    Route::get('register_view_data', [RegisterRepairController::class, 'showRegisterViewData'])->name('register_view_data');
});
Route::get('/register_device', [RegisterRepairController::class, 'registerDevice'])->name('register_device');



// -- Profile routes protected by auth only -- //

Route::middleware(['auth'])->group(function () {
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// -- Repair routes protected by auth -- //

Route::middleware(['auth'])->group(function () {
    Route::get('/repair_device', [RepairController::class, 'index'])->name('repair_device');
    Route::get('repair_device', [RepairController::class, 'create'])->name('repairs.create');
    Route::post('repair_device', [RepairController::class, 'store'])->name('repairs.store');
    Route::post('/submit_repair_form', [RepairController::class, 'store'])->name('repair.store');
});

// -- Multi controllers forms (keep unchanged) -- //

Route::post('/clients', [ClientController::class, 'store']);
Route::post('/devices', [DeviceController::class, 'store']);
Route::post('/technicians', [TechnicianController::class, 'store']);

Route::get('/technician/register_repair', [TechnicianController::class, 'registerRepair'])->name('technician.register_repair');
Route::middleware(['auth', 'technician'])->group(function () {
    Route::get('/technician/register-view-data', [TechnicianController::class, 'registerViewData'])->name('technician.register_view_data');
});
Route::get('/technician/device', [TechnicianController::class, 'device'])->name('technician.device');
Route::get('/technicians', [TechnicianController::class, 'technicians'])->name('technician.technicians');

Route::middleware(['auth', 'technician'])->group(function () {
    Route::get('/technician/technicians', [TechnicianController::class, 'index'])->name('technician.technicians');
});

Route::middleware(['auth', 'technician'])->group(function () {
    Route::get('/technician/create', [TechnicianController::class, 'create'])->name('technician.create');
});


Route::post('/admin/register-device', [RegisterRepairController::class, 'registerDevice'])->name('admin.register_device');
Route::resource('register_repair', RegisterRepairController::class);
// PUBLIC route — no auth middleware
Route::get('manager/register_device', [ManagerController::class, 'registerDevice'])->name('manager.register_device');

// -- Other routes (register2, business type selection) -- //

Route::get('/register2', [RegisteredUserController::class, 'showRegister'])->name('auth.register2');
Route::post('/register2', [RegisteredUserController::class, 'register'])->name('auth.register2');
Route::get('/register2', [RegisteredUserController::class, 'showRegister2'])->name('auth.register2');
Route::post('/register2', [RegisteredUser2Controller::class, 'store'])->name('register2.store');
Route::get('/register2', [RegisteredUser2Controller::class, 'show'])->name('register2.show');
Route::post('/select-business-type', [BusinessTypeController::class, 'select'])->name('business.select');

// Display Clients,Devices and Technicians data

Route::get('/dashboard', [ActivityReportController::class, 'index'])->name('dashboard');
// Dashboard View
Route::get('/dashboard', [ActivityReportController::class, 'index'])->name('dashboard');

Route::get('/dashboard', [ActivityReportController::class, 'index'])->name('dashboard');

Route::put('/api/clients/{id}', [ActivityReportController::class, 'updateClient']);
Route::put('/api/devices/{id}', [ActivityReportController::class, 'updateDevice']);
Route::put('/api/technicians/{id}', [ActivityReportController::class, 'updateTechnician']);
Route::get('/clients/{id}', [ActivityReportController::class, 'showClient'])->name('activity-report.client.show');
Route::get('/activity-report/client/{id}/edit', [ActivityReportController::class, 'editClient'])->name('activity-report.client.edit');
Route::get('/activity-report/device/{id}', [ActivityReportController::class, 'showDevice'])->name('activity-report.device.show');


Route::prefix('activity-report')->group(function () {
    // Existing routes...

    // ✅ Add this if missing:
    Route::get('/device/{id}/edit', [ActivityReportController::class, 'editDevice'])->name('activity-report.device.edit');
});

Route::prefix('activity-report')->group(function () {
    // ... other routes

    // ✅ Technician show route
    Route::get('/technician/{id}', [ActivityReportController::class, 'showTechnician'])->name('activity-report.technician.show');
});

Route::prefix('activity-report')->group(function () {
    // ✅ Add this technician edit route
    Route::get('/technician/{id}/edit', [ActivityReportController::class, 'editTechnician'])->name('activity-report.technician.edit');
});

Route::resource('clients', ClientController::class);

//
Route::prefix('admin')->group(function () {
    Route::get('/device', [DeviceController::class, 'index'])->name('admin.device');
});
Route::resource('devices', DeviceController::class);


//Technicians
Route::resource('technicians', TechnicianController::class);

Route::prefix('admin')->group(function () {
    Route::get('/technicians', [TechnicianController::class, 'index'])->name('admin.technicians');
});



Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
Route::get('/reports/download/pdf', [ReportController::class, 'downloadPDF'])->name('reports.download.pdf');
Route::get('/reports/download/excel', [ReportController::class, 'downloadExcel'])->name('reports.download.excel');
Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
Route::get('/reports/download/pdf', [ReportController::class, 'downloadPDF'])->name('reports.download.pdf');
Route::get('/reports/download/excel', [ReportController::class, 'downloadExcel'])->name('reports.download.excel');


//Contact
Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');


// routes/web.php
Route::get('/quick-access', function () {
    return view('web.quick_access');
})->name('quick.access');
Route::get('/register-device', [WebController::class, 'registerDevice'])->name('web.register_device');
Route::get('/register-device', [WebController::class, 'registerDevice'])->name('web.register_device');

Route::post('/clients/store', [WebController::class, 'storeClient'])->name('clients.store');

Route::post('/devices/store', [WebController::class, 'storeDevice'])->name('devices.store');

Route::post('/technicians/store', [WebController::class, 'storeTechnician'])->name('technicians.store');

//Bookings
Route::post('/book', [BookingController::class, 'store'])->name('booking.store');
Route::get('/bookings', [BookingController::class, 'bookings'])->name('web.bookings');
Route::get('/bookings', [BookingController::class, 'create'])->name('bookings.create'); // to show the form
Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store'); // to process the form submission
Route::get('/bookings', [BookingController::class, 'create'])->name('web.bookings');
Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');

//Updates
Route::get('/updates', [UpdateController::class, 'index'])->name('updates.index');
Route::get('/updates', [UpdateController::class, 'index'])->name('web.updates');
Route::middleware(['auth'])->group(function () {
    Route::get('/create_updates', [UpdateController::class, 'create_updates'])->name('create_updates');
});
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/updates', [UpdateController::class, 'index'])->name('admin.updates');
    Route::post('/admin/updates', [UpdateController::class, 'store'])->name('admin.updates.store');
    Route::delete('/admin/updates/{id}', [UpdateController::class, 'destroy'])->name('admin.updates.destroy');
});

Route::prefix('admin')->name('admin.')->group(function () {
    // Show form & list updates
    Route::get('/updates', [UpdateController::class, 'create_updates'])->name('create_updates');

    // Store new update
    Route::post('/updates', [UpdateController::class, 'store'])->name('updates.store');

    // Delete update
    Route::delete('/updates/{id}', [UpdateController::class, 'destroy'])->name('updates.destroy');
});

//Contact
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');
Route::get('/contacts/reply/{id}', [ContactController::class, 'reply'])
    ->name('contacts.reply');
Route::delete('/contacts/{id}', [ContactController::class, 'destroy'])->name('contacts.destroy');
Route::get('/contacts', [ContactController::class, 'list'])->name('contacts.list');
Route::get('/contacts/{id}/reply', [ContactController::class, 'reply'])->name('contacts.reply');
Route::post('/contacts/{id}/reply', [ContactController::class, 'sendReply'])->name('contacts.sendReply');
Route::delete('/contacts/{id}', [ContactController::class, 'destroy'])->name('contacts.destroy');


//Notification
Route::middleware(['admin'])->group(function () {
    Route::get('/notifications_sms', [NotificationController::class, 'notificationsSms'])->name('notifications.sms');
});
Route::middleware(['admin'])->group(function () {
    // Dashboard with links
    Route::view('/admin/dashboard', 'admin.dashboard')->name('admin.dashboard');

    // SMS page
    Route::get('/admin/sms', [SmsController::class, 'index'])->name('admin.sms');

    // Notifications page
    Route::get('/admin/notifications', [NotificationController::class, 'index'])->name('admin.notifications');
});

//GetStarted
Route::get('/get-started', function () {
    return view('web.getstarted'); 
});


//Subscribe
Route::post('/subscribe', [SubscriptionController::class, 'subscribe'])->name('subscribe');
Route::view('/privacy_policy', 'web.privacy_policy')->name('privacy_policy');
Route::view('/terms', 'web.terms')->name('terms');
Route::get('/welcome', function () {
    return view('welcome');
});

//Chatbot Messages
Route::post('/chat/send', [ChatController::class, 'sendMessage']);


//Other Web Pages
Route::view('/index', 'web.index')->name('index');
Route::view('/aboutus', 'web.aboutus')->name('aboutus');
Route::view('/support', 'web.support')->name('support');
Route::view('/products', 'web.products')->name('products');
Route::view('/team', 'web.team')->name('team');
Route::get('/team', [TeamController::class, 'index'])->name('team');


//Products
Route::get('/products', [ProductController::class,'index'])->name('products.index');
Route::get('/products/{id}', [ProductController::class,'show'])->name('products.show');

Route::middleware(['auth'])->group(function(){
    Route::post('/orders', [OrderController::class,'store'])->name('orders.store');
    Route::get('/my-orders', [OrderController::class,'myOrders'])->name('orders.myOrders');
    Route::post('/orders/{id}/delete', [OrderController::class,'destroy'])->name('orders.destroy');
    Route::post('/orders/{id}/confirm', [OrderController::class,'confirmDelivery'])->name('orders.confirm');
});
//Admin Products
Route::middleware(['auth', 'admin'])->group(function () {
    // Existing routes
    Route::get('create_products', [ProductController::class, 'create'])->name('products.create');
    Route::post('create_products', [ProductController::class, 'store'])->name('products.store');
    Route::get('products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('products/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

    // Publish product
    Route::post('products/{id}/publish', [ProductController::class, 'publish'])->name('products.publish');
    Route::post('products/{id}/unpublish', [ProductController::class, 'unpublish'])->name('products.unpublish');

});

//Orders
Route::middleware('auth')->group(function() {
    Route::get('/web/orders', [OrderController::class, 'index'])->name('orders.index');
});
Route::resource('orders', App\Http\Controllers\OrderController::class);
Route::resource('orders', OrderController::class);
Route::post('orders/{id}/confirm-delivery', [OrderController::class, 'confirmDelivery'])->name('orders.confirmDelivery');
Route::post('orders/confirm-all', [OrderController::class, 'confirmAll'])->name('orders.confirmAll');

//Team Memebrs Management

Route::get('/create_team', [TeamController::class, 'create'])
    ->middleware('admin')   // only accessible to admin users
    ->name('create_team');
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function() {
    Route::get('/create_team', [TeamController::class, 'adminIndex'])->name('admin.team.index');
    Route::post('/team/store', [TeamController::class, 'store'])->name('admin.team.store');
    Route::post('/team/toggle/{id}', [TeamController::class, 'toggleStatus'])->name('admin.team.toggle');
});


// Redirect old /meetings to /admin/meetings
Route::get('/meetings', function () {
    return redirect()->route('admin.meetings');
});

Route::prefix('admin')->middleware(['auth','admin'])->group(function () {
    Route::get('/meetings', [MeetingController::class,'index'])->name('admin.meetings');
    Route::post('/meetings', [MeetingController::class,'store'])->name('meetings.store');
    Route::get('/meetings/{meeting}/edit', [MeetingController::class,'edit'])->name('meetings.edit');
    Route::put('/meetings/{meeting}', [MeetingController::class,'update'])->name('meetings.update');
    Route::delete('/meetings/{meeting}', [MeetingController::class,'destroy'])->name('meetings.destroy');
    Route::post('/meetings/{meeting}/publish', [MeetingController::class,'publish'])->name('meetings.publish');
    Route::post('/meetings/{meeting}/unpublish', [MeetingController::class,'unpublish'])->name('meetings.unpublish');
});

// Manager
Route::prefix('manager')->name('manager.')->group(function () {
    Route::get('meetings', [MeetingController::class, 'managerMeeting'])->name('meetings');
    Route::get('meetings/{meeting}/edit', [MeetingController::class, 'edit'])->name('meetings.edit');
    Route::put('meetings/{meeting}', [MeetingController::class, 'update'])->name('meetings.update');
    Route::delete('meetings/{meeting}', [MeetingController::class, 'destroy'])->name('meetings.destroy');
    Route::post('meetings/{meeting}/publish', [MeetingController::class, 'publish'])->name('meetings.publish');
    Route::post('meetings/{meeting}/unpublish', [MeetingController::class, 'unpublish'])->name('meetings.unpublish');
});
Route::get('/manager/meetings/data', [MeetingController::class, 'managerMeetingsData'])->name('manager.meetings.data');
//Supervisor
Route::prefix('supervisor')->name('supervisor.')->group(function () {
    Route::get('meetings', [MeetingController::class, 'supervisorMeeting'])->name('meetings');
    Route::get('meetings/{meeting}/edit', [MeetingController::class, 'edit'])->name('meetings.edit');
    Route::put('meetings/{meeting}', [MeetingController::class, 'update'])->name('meetings.update');
    Route::delete('meetings/{meeting}', [MeetingController::class, 'destroy'])->name('meetings.destroy');
    Route::post('meetings/{meeting}/publish', [MeetingController::class, 'publish'])->name('meetings.publish');
    Route::post('meetings/{meeting}/unpublish', [MeetingController::class, 'unpublish'])->name('meetings.unpublish');
});
// Supervisor routes (existing)
Route::prefix('supervisor')->name('supervisor.')->group(function () {
    Route::get('meetings', [MeetingController::class, 'supervisorMeeting'])->name('meetings');
    Route::get('meetings/{meeting}/edit', [MeetingController::class, 'edit'])->name('meetings.edit');
    Route::put('meetings/{meeting}', [MeetingController::class, 'update'])->name('meetings.update');
    Route::delete('meetings/{meeting}', [MeetingController::class, 'destroy'])->name('meetings.destroy');
    Route::post('meetings/{meeting}/publish', [MeetingController::class, 'publish'])->name('meetings.publish');
    Route::post('meetings/{meeting}/unpublish', [MeetingController::class, 'unpublish'])->name('meetings.unpublish');
});

// Technician routes
Route::prefix('technician')->name('technician.')->group(function () {
    Route::get('meetings', [MeetingController::class, 'technicianMeeting'])->name('meetings');
    Route::get('meetings/{meeting}/edit', [MeetingController::class, 'edit'])->name('meetings.edit');
    Route::put('meetings/{meeting}', [MeetingController::class, 'update'])->name('meetings.update');
    Route::delete('meetings/{meeting}', [MeetingController::class, 'destroy'])->name('meetings.destroy');
    Route::post('meetings/{meeting}/publish', [MeetingController::class, 'publish'])->name('meetings.publish');
    Route::post('meetings/{meeting}/unpublish', [MeetingController::class, 'unpublish'])->name('meetings.unpublish');
});

// Mechanic routes
Route::prefix('mechanic')->name('mechanic.')->group(function () {
    Route::get('meetings', [MeetingController::class, 'mechanicMeeting'])->name('meetings');
    Route::get('meetings/{meeting}/edit', [MeetingController::class, 'edit'])->name('meetings.edit');
    Route::put('meetings/{meeting}', [MeetingController::class, 'update'])->name('meetings.update');
    Route::delete('meetings/{meeting}', [MeetingController::class, 'destroy'])->name('meetings.destroy');
    Route::post('meetings/{meeting}/publish', [MeetingController::class, 'publish'])->name('meetings.publish');
    Route::post('meetings/{meeting}/unpublish', [MeetingController::class, 'unpublish'])->name('meetings.unpublish');
});

// Mediator routes
Route::prefix('mediator')->name('mediator.')->group(function () {
    Route::get('meetings', [MeetingController::class, 'mediatorMeeting'])->name('meetings');
    Route::get('meetings/{meeting}/edit', [MeetingController::class, 'edit'])->name('meetings.edit');
    Route::put('meetings/{meeting}', [MeetingController::class, 'update'])->name('meetings.update');
    Route::delete('meetings/{meeting}', [MeetingController::class, 'destroy'])->name('meetings.destroy');
    Route::post('meetings/{meeting}/publish', [MeetingController::class, 'publish'])->name('meetings.publish');
    Route::post('meetings/{meeting}/unpublish', [MeetingController::class, 'unpublish'])->name('meetings.unpublish');
});

// BusinessPerson routes
Route::prefix('businessperson')->name('businessperson.')->group(function () {
    Route::get('meetings', [MeetingController::class, 'businessPersonMeeting'])->name('meetings');
    Route::get('meetings/{meeting}/edit', [MeetingController::class, 'edit'])->name('meetings.edit');
    Route::put('meetings/{meeting}', [MeetingController::class, 'update'])->name('meetings.update');
    Route::delete('meetings/{meeting}', [MeetingController::class, 'destroy'])->name('meetings.destroy');
    Route::post('meetings/{meeting}/publish', [MeetingController::class, 'publish'])->name('meetings.publish');
    Route::post('meetings/{meeting}/unpublish', [MeetingController::class, 'unpublish'])->name('meetings.unpublish');
});

// CraftPerson routes
Route::prefix('craftsperson')->name('craftsperson.')->group(function () {
    Route::get('meetings', [MeetingController::class, 'craftPersonMeeting'])->name('meetings');
    Route::get('meetings/{meeting}/edit', [MeetingController::class, 'edit'])->name('meetings.edit');
    Route::put('meetings/{meeting}', [MeetingController::class, 'update'])->name('meetings.update');
    Route::delete('meetings/{meeting}', [MeetingController::class, 'destroy'])->name('meetings.destroy');
    Route::post('meetings/{meeting}/publish', [MeetingController::class, 'publish'])->name('meetings.publish');
    Route::post('meetings/{meeting}/unpublish', [MeetingController::class, 'unpublish'])->name('meetings.unpublish');
});

// Tailor routes
Route::prefix('tailor')->name('tailor.')->group(function () {
    Route::get('meetings', [MeetingController::class, 'tailorMeeting'])->name('meetings');
    Route::get('meetings/{meeting}/edit', [MeetingController::class, 'edit'])->name('meetings.edit');
    Route::put('meetings/{meeting}', [MeetingController::class, 'update'])->name('meetings.update');
    Route::delete('meetings/{meeting}', [MeetingController::class, 'destroy'])->name('meetings.destroy');
    Route::post('meetings/{meeting}/publish', [MeetingController::class, 'publish'])->name('meetings.publish');
    Route::post('meetings/{meeting}/unpublish', [MeetingController::class, 'unpublish'])->name('meetings.unpublish');
});

// Client routes
Route::prefix('client')->name('client.')->group(function () {
    Route::get('meetings', [MeetingController::class, 'clientMeeting'])->name('meetings');
    Route::get('meetings/{meeting}/edit', [MeetingController::class, 'edit'])->name('meetings.edit');
    Route::put('meetings/{meeting}', [MeetingController::class, 'update'])->name('meetings.update');
    Route::delete('meetings/{meeting}', [MeetingController::class, 'destroy'])->name('meetings.destroy');
    Route::post('meetings/{meeting}/publish', [MeetingController::class, 'publish'])->name('meetings.publish');
    Route::post('meetings/{meeting}/unpublish', [MeetingController::class, 'unpublish'])->name('meetings.unpublish');
});


//Stock
Route::get('/stock', [StockController::class, 'displayStock'])->middleware('auth');
// Or for admin only: ->middleware('admin')
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/stock', [StockController::class, 'displayStock'])->name('stock');
});

//Inventory
Route::middleware(['auth', 'admin'])->name('admin.')->group(function () {
    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory');
});


//Sales
Route::middleware(['auth', 'admin'])->name('admin.')->group(function () {
    Route::get('/sales', [SalesController::class, 'index'])->name('sales');
});

//Transactions
Route::middleware(['auth', 'admin'])->name('admin.')->group(function () {
    Route::get('/daily-transactions', [TransactionsController::class, 'index'])->name('daily-transactions');
});


//Invoices and Payments
Route::middleware(['admin'])->group(function () {
    Route::get('admin/invoices_payments', [InvoiceController::class, 'index'])
        ->name('admin.invoices_payments');
});

Route::resource('invoices', InvoiceController::class);
Route::get('invoices/create', [InvoiceController::class, 'create'])->name('invoices.create');
Route::get('invoices/create', [InvoiceController::class, 'index'])->name('invoices.create');
Route::post('invoices/store', [InvoiceController::class, 'store'])->name('invoices.store');
Route::get('invoices/{invoice}/print', [InvoiceController::class, 'print'])->name('invoices.print');

//Learning
Route::middleware(['admin'])->group(function () {
    Route::get('admin/learning', [LearningController::class, 'index'])
        ->name('admin.learning');
});
use App\Http\Controllers\PermissionController;

Route::middleware(['admin'])->group(function () {
    Route::get('admin/roles_permissions', [PermissionController::class, 'index'])
        ->name('admin.roles_permissions');
});
Route::middleware(['admin'])->group(function() {
    Route::get('admin/roles_permissions', [PermissionController::class, 'index'])->name('admin.roles_permissions');
    Route::post('admin/roles', [PermissionController::class, 'storeRole'])->name('admin.roles.store');
    Route::post('admin/roles/permissions', [PermissionController::class, 'updatePermissions'])->name('admin.roles.update_permissions');
    Route::post('admin/users/assign-role', [PermissionController::class, 'assignRole'])->name('admin.users.assign_role');
});
// routes/web.php


Route::get('admin/roles_permissions', [PermissionController::class,'index'])
    ->middleware('admin')->name('roles.index');
Route::post('admin/roles', [PermissionController::class,'storeRole'])
    ->middleware('admin')->name('roles.store');
Route::post('admin/roles/update-permissions', [PermissionController::class,'updatePermissions'])
    ->middleware('admin')->name('roles.update_permissions');
Route::post('admin/users/assign-role', [PermissionController::class,'assignRole'])
    ->middleware('admin')->name('users.assign_role');
//
Route::middleware(['admin'])->group(function () {
    Route::get('admin/roles_permissions', [PermissionController::class, 'index'])->name('admin.roles.index');
    Route::post('admin/roles/store', [PermissionController::class, 'storeRole'])->name('admin.roles.store');
    Route::post('admin/roles/update_permissions', [PermissionController::class, 'updatePermissions'])->name('admin.roles.update_permissions');
    Route::post('admin/users/assign_role', [PermissionController::class, 'assignRole'])->name('admin.users.assign_role');
});


// routes/web.php
Route::get('/admin/feedback', [FeedbackController::class, 'create'])->name('admin.feedback');
Route::get('/admin/feedback', [FeedbackController::class, 'create'])->name('admin.feedback');
Route::post('/admin/feedback', [FeedbackController::class, 'store'])->name('admin.feedback.store');
Route::post('/admin/feedback', [FeedbackController::class, 'store'])->name('admin.feedback.store');
Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');


Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/feedback', [FeedbackController::class, 'index'])->name('admin.feedback.index');
    Route::post('/feedback/reply/{id}', [FeedbackController::class, 'reply'])->name('admin.feedback.reply');
    Route::get('/feedback/export/{type}', [FeedbackController::class, 'export'])->name('admin.feedback.export');
});

//Settings
Route::get('/admin/settings', [SettingsController::class, 'index'])->name('admin.settings');
Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');
Route::get('/feedback/print/{id}', [FeedbackController::class, 'print'])
    ->name('admin.feedback.print');
Route::post('/settings/update', [SettingsController::class, 'update'])->name('settings.update');


// web.php
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/mediators/transactions', [ConnectionController::class, 'index'])
        ->name('admin.mediators.transactions');
    Route::post('/mediators/{id}/update-commission', [ConnectionController::class, 'updateCommission'])
        ->name('admin.mediators.updateCommission');
    Route::post('/mediators/{id}/mark-paid', [ConnectionController::class, 'markPaid'])
        ->name('admin.mediators.markPaid');
});



Route::middleware(['auth','admin'])->group(function(){
    Route::get('/admin/mediators', [ConnectionController::class,'mediators'])->name('admin.mediators.index');
    Route::post('/admin/mediators/{id}/approve', [ConnectionController::class,'approveMediator'])->name('admin.mediators.approve');
    Route::post('/admin/transactions/{id}/approve', [ConnectionController::class,'approveTransaction'])->name('admin.transactions.approve');
});
// Mediator routes (middleware to ensure user is a mediator)


// Mediator routes (protected by auth middleware)
Route::middleware(['auth'])->group(function () {

    // Mediator dashboard
    Route::get('/mediator/dashboard', [ConnectionController::class, 'dashboard'])
        ->name('mediator.dashboard');

    // Mediator transactions page
    Route::get('/mediator/transactions', [ConnectionController::class, 'myTransactions'])
        ->name('mediator.transactions');

    // Mediator connections page (optional, admin view)
});
// Mediator routes
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/connections', [ConnectionController::class, 'adminConnections'])
        ->name('admin.connections');
});


//Select Area
Route::middleware(['auth'])->group(function () {
    // BusinessPerson
    Route::get('/businessperson', [BusinessPersonController::class, 'index'])
        ->name('business.index');

    // Technician
    Route::get('/technician/dashboard', [TechnicianController::class, 'dashboard'])
        ->name('technician.dashboard');

    // Mechanic
    Route::get('/mechanic/dashboard', [MechanicController::class, 'dashboard'])
        ->name('mechanic.dashboard');

    // Tailor
    Route::get('/tailor/dashboard', [TailorController::class, 'dashboard'])
        ->name('tailor.dashboard');

    // Craftsperson
    Route::get('/craftsperson/dashboard', [CraftsPersonController::class, 'dashboard'])
        ->name('craftsperson.dashboard');

    // Mediator
    Route::get('/mediator/dashboard', [ConnectionController::class, 'dashboard'])
        ->name('mediator.dashboard');

    // Client
    Route::get('/client/dashboard', [ClientController::class, 'dashboard'])
        ->name('client.dashboard');
});
Route::get('/mediator/dashboard', [ConnectionController::class, 'dashboard'])
    ->name('mediator.dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/manager/dashboard', [ManagerController::class, 'index'])
        ->name('manager.index');
});
