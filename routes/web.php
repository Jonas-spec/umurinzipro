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
use App\Http\Controllers\TaskController;
use App\Http\Controllers\RegisterRepairController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\ClientDeviceController;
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
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\LearningController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ConnectionController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\ManagerBookingController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\DynamicPageController;
use App\Http\Controllers\ClientBookingController;
use App\Http\Controllers\ClientSubscriptionController;
use App\Http\Controllers\ClientProductsController;
use App\Http\Controllers\HistoryClientController;
use App\Http\Controllers\ClientMediatorController;
use App\Http\Controllers\AdminSubscriptionController;
use App\Http\Controllers\AdminManageConnectionController;
use App\Http\Controllers\MediatorConnectionController;
use App\Http\Controllers\ClientPrivacyController;
use App\Http\Controllers\MediatorController;
use App\Http\Controllers\MediatorMediatorController;
use App\Http\Controllers\MediatorMeetingController;
use App\Http\Controllers\MediatorClientConnectionController;
use App\Http\Controllers\ClientLearningController;
use App\Http\Controllers\MediatorClientController;
use App\Http\Controllers\MediatorChatController;
use App\Http\Controllers\Technician\TechnicianRegisterController;
use App\Http\Controllers\Admin\DeviceTrackingController;
use App\Http\Controllers\Manager\DeviceTrackingsController;
use App\Http\Controllers\Technician\TechnicianDeviceController;
use App\Http\Controllers\Technician\TechnicianProductController;
use App\Http\Controllers\Technician\TechnicianMeetingController;
use App\Http\Controllers\Technician\TechnicianServiceController;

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


Route::prefix('client')->group(function () {

    // Register & Repair
    Route::get('/register_repair', [RepairController::class, 'clientRegisterRepair'])
        ->name('client.register_repair');

    Route::get('/register_repair/view', [RepairController::class, 'clientRegisterViewData'])
        ->name('client.register_view_data');

    Route::get('/devices', [ClientController::class, 'clientDevices'])
        ->name('client.device');

    Route::get('/repair_device', [RepairController::class, 'clientRepairDevice'])
        ->name('client.repair_device');

 
    Route::get('/client/transactions/filter', [ReportController::class, 'filterTransactions'])->name('client.transactions.filter');

    Route::get('/register_device', [RepairController::class, 'clientRegisterDevice'])
        ->name('client.register_device');

     Route::get('/technicians', [ClientController::class, 'clientTechnicians'])
        ->name('client.technicians');
    // Meetings
    Route::get('/meetings', [ClientController::class, 'clientMeetings'])
        ->name('client.meetings');


    // Notifications / SMS
    Route::get('/notifications', [NotificationController::class, 'clientNotifications'])
        ->name('client.notifications');

    // User Feedback
    Route::get('/feedback', [FeedbackController::class, 'clientFeedback'])
        ->name('client.feedback');
});

// -------------------- Admin Routes --------------------

// Admin main notifications page
Route::get('/admin/notifications', [NotificationController::class, 'index'])
    ->name('admin.notifications')
    ->middleware('auth');

// Admin SMS notifications page
Route::get('/admin/notifications/sms', [NotificationController::class, 'notificationsSms'])
    ->name('admin.notifications.sms')
    ->middleware('auth');

// Add a new notification (store)
Route::post('/admin/notifications/store', [NotificationController::class, 'store'])
    ->name('admin.notifications.store')
    ->middleware('auth');

// Mark a single notification as read
Route::patch('/admin/notifications/{id}/mark-read', [NotificationController::class, 'markRead'])
    ->name('admin.notifications.markRead')
    ->middleware('auth');

// Mark all notifications as read
Route::patch('/admin/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])
    ->name('admin.notifications.markAllRead')
    ->middleware('auth');

// Delete a single notification
Route::delete('/admin/notifications/{id}', [NotificationController::class, 'destroy'])
    ->name('admin.notifications.destroy')
    ->middleware('auth');


// -------------------- Supervisor Routes --------------------

// Supervisor can also view notifications page
Route::get('/supervisor/notifications', [NotificationController::class, 'index'])
    ->name('supervisor.notifications')
    ->middleware('auth');


// -------------------- Client Routes -------------------

// Update client profile
Route::put('/client/profile/{client}', [ClientController::class, 'update'])
    ->name('client.profile.update')
    ->middleware('auth');

// Dashboard / Profile
Route::middleware('auth')->group(function() {
    Route::get('/client/dashboard', [ClientController::class, 'dashboard'])->name('client.dashboard');
    Route::post('/client/profile/update/{client}', [ClientController::class, 'update'])->name('client.update');

    // Transactions AJAX filter
    Route::get('/client/transactions/filter', [ClientController::class, 'filterTransactions'])->name('client.transactions.filter');
});


// Client store device
Route::post('/client/devices', [DeviceController::class, 'store'])
    ->name('client.devices.store')
    ->middleware('auth');

// Client store repair
Route::post('/client/repairs', [RepairController::class, 'store'])
    ->name('client.repairs.store')
    ->middleware('auth');

// Client store transaction
Route::post('/client/transactions', [TransactionController::class, 'store'])
    ->name('client.transactions.store')
    ->middleware('auth');

// Client store notification
Route::post('/client/notifications', [NotificationController::class, 'store'])
    ->name('client.notifications.store')
    ->middleware('auth');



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


// Admin dashboard rout
Route::get('admin/index', function () {
    return view('admin.index');
});
Route::get('/admin/index', [AdminController::class, 'dashboard'])
    ->name('admin.dashboard')
    ->middleware('auth');
Route::get('/admin/index', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');

Route::middleware(['auth'])->group(function () {
   
    Route::get('/supervisor/index', fn() => view('supervisor.index'))->name('supervisor.dashboard');
    Route::get('/auth/register2', fn() => view('auth.register2'))->name('register2');

});
Route::get('/admin/users', [UserController::class, 'index'])
    ->name('admin.users')
    ->middleware('auth');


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

Route::get('/admin/devices', [RegisterRepairController::class, 'index'])->name('devices.index');
Route::post('/admin/devices/register', [RegisterRepairController::class, 'registerDevice'])->name('devices.register');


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

Route::get('/register2', [RegisteredUserController::class, 'showRegister2'])->name('auth.register2');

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
Route::put('/clients/{id}', [ClientController::class, 'update'])->name('clients.update');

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

Route::post('/subscribe', [SubscriptionController::class, 'subscribe'])->name('subscribe');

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
    Route::post('/web/orders', [OrderController::class, 'store'])->name('web.orders.store');
    Route::get('/my-orders', [OrderController::class,'myOrders'])->name('orders.myOrders');
    Route::post('/orders/{id}/delete', [OrderController::class,'destroy'])->name('orders.destroy');
    Route::post('/orders/{id}/confirm', [OrderController::class,'confirmDelivery'])->name('orders.confirm');
});
// Display all orders page (this defines 'web.orders')
    Route::get('/web/orders', [OrderController::class, 'index'])->name('web.orders');

    // Store a new order
    Route::post('/orders', [OrderController::class, 'store'])->name('web.orders.store');

    // Update an existing order
    Route::put('/orders/{id}', [OrderController::class, 'update'])->name('orders.update');

    // Delete an order
    Route::delete('/orders/{id}', [OrderController::class, 'destroy'])->name('orders.destroy');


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
Route::prefix('admin')->group(function () {
    // Show the create product page
    Route::get('products/create', [ProductController::class, 'create'])
        ->name('admin.create_products');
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

Route::prefix('admin')->group(function () {
    Route::get('team', [TeamController::class, 'adminIndex'])->name('admin.create_team');
    Route::get('team/create', [TeamController::class, 'create'])->name('admin.team.create');
    Route::post('team', [TeamController::class, 'store'])->name('admin.team.store');
    Route::get('team/{id}/edit', [TeamController::class, 'edit'])->name('admin.team.edit');
    Route::put('team/{id}', [TeamController::class, 'update'])->name('admin.team.update');
    Route::delete('team/{id}', [TeamController::class, 'destroy'])->name('admin.team.destroy');
    Route::post('team/{id}/toggle', [TeamController::class, 'toggleStatus'])->name('admin.team.toggle');
});


//Stock
Route::get('/stock', [StockController::class, 'displayStock'])->middleware('auth');
// Or for admin only: ->middleware('admin')
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/stock', [StockController::class, 'displayStock'])->name('stock');
});
Route::middleware(['auth', 'manager'])->prefix('manager')->name('manager.')->group(function () {
    Route::get('/stock', [ManagerController::class, 'stock'])->name('stock');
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
    Route::get('/daily-transactions', [TransactionController::class, 'index'])->name('daily-transactions');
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

Route::middleware(['manager'])->group(function () {
    Route::get('manager/e-learning', [LearningController::class, 'eLearning'])
        ->name('manager.e-learning');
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





    Route::get('/admin/connections', [ConnectionController::class, 'adminConnections'])->name('admin.connections');
    
    Route::prefix('admin')->group(function () {
        Route::post('/mediators/store', [ConnectionController::class, 'store'])->name('admin.mediators.store');
        Route::post('/mediators/update/{id}', [ConnectionController::class, 'update'])->name('admin.mediators.update');
        Route::get('/mediators/delete/{id}', [ConnectionController::class, 'destroy'])->name('admin.mediators.delete');
        Route::post('/mediators/approve/{id}', [ConnectionController::class, 'approve'])->name('admin.mediators.approve');
        Route::get('/mediators/show/{id}', [ConnectionController::class, 'show'])->name('admin.mediators.show');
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


    // Client
     Route::get('/client/dashboard', [ClientController::class, 'dashboard'])->name('client.dashboard');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/manager/dashboard', [ManagerController::class, 'index'])
        ->name('manager.index');
});

// Registration Routes
Route::get('/register', [RegisteredUserController::class, 'showRegister'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'register'])->name('register.submit');
Route::get('/register2', [RegisteredUserController::class, 'showRegister2'])->name('auth.register2');

// Optional: Login route if not already defined
Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLogin'])->name('login');

// Login Routes
Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');



//Meetings


use Illuminate\Http\Request;
use App\Models\Meeting;

Route::middleware(['auth', 'admin'])->group(function () {

    /**
     * 🟣 Show all meetings
     */
    Route::get('/admin/meetings', function () {
        $meetings = Meeting::all();
        return view('admin.meetings', compact('meetings'));
    });

    /**
     * 🟢 Create a new meeting
     */
    Route::post('/admin/meetings/create', function (Request $request) {
        $validated = $request->validate([
            'time'        => 'required|date_format:H:i',
            'link'        => 'required|url',
            'description' => 'nullable|string',
            'status'      => 'nullable|in:Published,Unpublished',
            'roles'       => 'nullable|array',
        ]);

        // 🧩 Transform roles to a clean array first (e.g. ["mediator"])
        $roles = isset($validated['roles']) && is_array($validated['roles'])
            ? array_values($validated['roles'])
            : [];

        // Laravel will auto-convert array to JSON because of casts in the model
        Meeting::create([
            'time'        => $validated['time'],
            'link'        => $validated['link'],
            'description' => $validated['description'] ?? null,
            'status'      => $validated['status'] ?? 'Unpublished',
            'roles'       => $roles,
        ]);

        return redirect('/admin/meetings')->with('success', 'Meeting created successfully!');
    });

    /**
     * 🔵 Update existing meeting
     */
    Route::post('/admin/meetings/{id}/update', function (Request $request, $id) {
        $meeting = Meeting::findOrFail($id);

        $validated = $request->validate([
            'time'        => 'required|date_format:H:i',
            'link'        => 'required|url',
            'description' => 'nullable|string',
            'status'      => 'nullable|in:Published,Unpublished',
            'roles'       => 'nullable|array',
        ]);

        // 🧩 Clean transform before update
        $roles = isset($validated['roles']) && is_array($validated['roles'])
            ? array_values($validated['roles'])
            : $meeting->roles;

        $meeting->update([
            'time'        => $validated['time'],
            'link'        => $validated['link'],
            'description' => $validated['description'] ?? null,
            'status'      => $validated['status'] ?? $meeting->status,
            'roles'       => $roles,
        ]);

        return redirect('/admin/meetings')->with('success', 'Meeting updated successfully!');
    });

    /**
     * 🟠 Publish meeting
     */
    Route::post('/admin/meetings/{id}/publish', function (Request $request, $id) {
        $meeting = Meeting::findOrFail($id);
        $roles = $request->input('roles', []);

        // 🧩 Transform input to clean array format first
        $roles = is_array($roles) ? array_values($roles) : [];

        // No manual JSON encoding – the model will handle it
        $meeting->update([
            'roles'  => $roles,
            'status' => 'Published',
        ]);

        return redirect('/admin/meetings')->with('success', 'Meeting published successfully!');
    });

    /**
     * 🔴 Unpublish meeting
     */
    Route::post('/admin/meetings/{id}/unpublish', function ($id) {
        $meeting = Meeting::findOrFail($id);

        $meeting->update([
            'status' => 'Unpublished',
            'roles'  => null,
        ]);

        return redirect('/admin/meetings')->with('success', 'Meeting unpublished successfully!');
    });

    /**
     * ⚫ Delete meeting
     */
    Route::post('/admin/meetings/{id}/delete', function ($id) {
        $meeting = Meeting::findOrFail($id);
        $meeting->delete();

        return redirect('/admin/meetings')->with('success', 'Meeting deleted successfully!');
    });
});

Route::post('/admin/meetings/{id}/update', [MeetingController::class, 'update'])->name('admin.meetings.update');

// Manager Meetings
Route::middleware(['auth', 'manager'])->group(function () {

    // 🟣 Show all meetings
    Route::get('/manager/meetings', function () {
        $meetings = Meeting::all();
        return view('manager.meetings', compact('meetings'));
    });

    // 🟢 Create new meeting
    Route::post('/manager/meetings/create', function (Request $request) {
        $validated = $request->validate([
            'time' => 'required|date_format:H:i',
            'link' => 'required|url',
            'description' => 'nullable|string',
            'status' => 'nullable|in:Published,Unpublished',
            'roles' => 'nullable|array'
        ]);

        Meeting::create([
            'time' => $validated['time'],
            'link' => $validated['link'],
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'] ?? 'Unpublished',
            // ✅ Clean JSON storage (e.g. ["manager"])
            'roles' => isset($validated['roles']) && is_array($validated['roles'])
                ? collect($validated['roles'])->values()->toJson(JSON_UNESCAPED_SLASHES)
                : null,
        ]);

        return redirect('/manager/meetings')->with('success', 'Meeting created successfully!');
    });

    // 🔵 Update existing meeting
    Route::post('/manager/meetings/{id}/update', function (Request $request, $id) {
        $meeting = Meeting::findOrFail($id);

        $validated = $request->validate([
            'time' => 'required|date_format:H:i',
            'link' => 'required|url',
            'description' => 'nullable|string',
            'status' => 'nullable|in:Published,Unpublished',
            'roles' => 'nullable|array'
        ]);

        $meeting->update([
            'time' => $validated['time'],
            'link' => $validated['link'],
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'] ?? $meeting->status,
            // ✅ Always ensure clean JSON structure
            'roles' => isset($validated['roles']) && is_array($validated['roles'])
                ? collect($validated['roles'])->values()->toJson(JSON_UNESCAPED_SLASHES)
                : $meeting->roles,
        ]);

        return redirect('/manager/meetings')->with('success', 'Meeting updated successfully!');
    });

    // 🟠 Publish meeting
    Route::post('/manager/meetings/{id}/publish', function (Request $request, $id) {
        $meeting = Meeting::findOrFail($id);
        $roles = $request->input('roles', []);

        // ✅ Clean role array before saving
        $meeting->roles = collect($roles)->values()->toJson(JSON_UNESCAPED_SLASHES);
        $meeting->status = 'Published';
        $meeting->save();

        return redirect('/manager/meetings')->with('success', 'Meeting published successfully!');
    });

    // 🔴 Unpublish meeting
    Route::post('/manager/meetings/{id}/unpublish', function ($id) {
        $meeting = Meeting::findOrFail($id);
        $meeting->status = 'Unpublished';
        $meeting->roles = null;
        $meeting->save();

        return redirect('/manager/meetings')->with('success', 'Meeting unpublished successfully!');
    });

    // ⚫ Delete meeting
    Route::post('/manager/meetings/{id}/delete', function ($id) {
        $meeting = Meeting::findOrFail($id);
        $meeting->delete();

        return redirect('/manager/meetings')->with('success', 'Meeting deleted successfully!');
    });

});

// Supervisor Meetings
Route::middleware(['auth', 'supervisor'])->group(function () {

    // 🟣 Show all meetings
    Route::get('/supervisor/meetings', function () {
        $meetings = Meeting::all();
        return view('supervisor.meetings', compact('meetings'));
    });

    // 🟢 Create new meeting
    Route::post('/supervisor/meetings/create', function (Request $request) {
        $validated = $request->validate([
            'time' => 'required|date_format:H:i',
            'link' => 'required|url',
            'description' => 'nullable|string',
            'status' => 'nullable|in:Published,Unpublished',
            'roles' => 'nullable|array'
        ]);

        Meeting::create([
            'time' => $validated['time'],
            'link' => $validated['link'],
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'] ?? 'Unpublished',
            // ✅ Clean JSON storage for roles
            'roles' => isset($validated['roles']) && is_array($validated['roles'])
                ? collect($validated['roles'])->values()->toJson(JSON_UNESCAPED_SLASHES)
                : null,
        ]);

        return redirect('/supervisor/meetings')->with('success', 'Meeting created successfully!');
    });

    // 🔵 Update existing meeting
    Route::post('/supervisor/meetings/{id}/update', function (Request $request, $id) {
        $meeting = Meeting::findOrFail($id);

        $validated = $request->validate([
            'time' => 'required|date_format:H:i',
            'link' => 'required|url',
            'description' => 'nullable|string',
            'status' => 'nullable|in:Published,Unpublished',
            'roles' => 'nullable|array'
        ]);

        $meeting->update([
            'time' => $validated['time'],
            'link' => $validated['link'],
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'] ?? $meeting->status,
            // ✅ Ensure clean JSON roles
            'roles' => isset($validated['roles']) && is_array($validated['roles'])
                ? collect($validated['roles'])->values()->toJson(JSON_UNESCAPED_SLASHES)
                : $meeting->roles,
        ]);

        return redirect('/supervisor/meetings')->with('success', 'Meeting updated successfully!');
    });

    // 🟠 Publish meeting
    Route::post('/supervisor/meetings/{id}/publish', function (Request $request, $id) {
        $meeting = Meeting::findOrFail($id);
        $roles = $request->input('roles', []);

        // ✅ Clean role array before saving
        $meeting->roles = collect($roles)->values()->toJson(JSON_UNESCAPED_SLASHES);
        $meeting->status = 'Published';
        $meeting->save();

        return redirect('/supervisor/meetings')->with('success', 'Meeting published successfully!');
    });

    // 🔴 Unpublish meeting
    Route::post('/supervisor/meetings/{id}/unpublish', function ($id) {
        $meeting = Meeting::findOrFail($id);
        $meeting->status = 'Unpublished';
        $meeting->roles = null;
        $meeting->save();

        return redirect('/supervisor/meetings')->with('success', 'Meeting unpublished successfully!');
    });

    // ⚫ Delete meeting
    Route::post('/supervisor/meetings/{id}/delete', function ($id) {
        $meeting = Meeting::findOrFail($id);
        $meeting->delete();

        return redirect('/supervisor/meetings')->with('success', 'Meeting deleted successfully!');
    });

});

//Other Roles
$roles = ['technician', 'tailor', 'mechanic', 'client', 'mediator', 'businessperson', 'craftsperson'];

foreach ($roles as $role) {
    Route::middleware(['auth', $role])->group(function () use ($role) {
        Route::get("/{$role}/meetings", function () use ($role) {
            $user = Auth::user();
            $roleName = strtolower($user->role);

            $meetings = Meeting::where('status', 'Published')
                ->whereJsonContains('roles', $roleName)
                ->get();

            return view("{$role}.meetings", [
                'meetings' => $meetings,
                'role' => $roleName, // Pass $role here!
            ]);
        })->name("{$role}.meetings");
    });
}

// Role-based meetings route
Route::middleware(['auth'])->group(function() {
    $roles = ['technician','client','mediator','mechanic','businessperson','craftsperson','tailor'];

    foreach($roles as $role) {
        Route::get("/$role/meetings", [MeetingController::class, 'roleMeetings'])
            ->name("$role.meetings")
            ->defaults('role', $role)  // ensures $role is passed to the controller
            ->middleware($role);       // if you have role middleware
    }
});
Route::middleware(['auth', 'technician'])
     ->get('/technician/meetings', [TechnicianMeetingController::class, 'technicianMeetings'])
     ->name('technician.meetings');


//Tailor
     Route::middleware(['auth'])->group(function() {
    // Tailor meeting route
    Route::get('/tailor/meetings', [MeetingController::class, 'roleMeetings'])
        ->name('tailor.meetings')
        ->defaults('role', 'tailor') // passes $role to controller
        ->middleware('tailor');      // ensures only tailors can access
});



// Routes for Mediator selection and dashboard
Route::middleware('auth')->group(function() {

    // Display the selection page (only when choosing mediator)
    Route::get('/select-mediator', [ConnectionController::class, 'showMediatorSelection'])
        ->name('mediator.select');

    // Handle mediator selection form submission
    Route::post('/select-mediator', [ConnectionController::class, 'goToMediatorDashboard'])
        ->name('mediator.select.submit');

});

// Mediator dashboard (accessible only to users with mediator role)
Route::get('/admin/connections', [ConnectionController::class, 'adminConnections'])->name('admin.connections');


//Notifications
Route::middleware('auth')->group(function() {
    Route::get('/admin/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/admin/notifications/{id}/mark-read', [NotificationController::class, 'markRead'])->name('notifications.markRead');
    Route::delete('/admin/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
});


Route::get('/admin/notifications', [NotificationController::class, 'index'])
    ->middleware(['auth'])
    ->name('notifications.index');


Route::middleware(['auth'])->group(function () {
    Route::get('/admin/notifications', [NotificationController::class, 'index'])
        ->name('admin.notifications');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/admin/notifications', [NotificationController::class, 'index'])->name('admin.notifications');
    Route::post('/admin/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.markAllRead');
    Route::post('/admin/notifications/{id}/mark-read', [NotificationController::class, 'markRead'])->name('notifications.markRead');
});

//mediator
// Admin
Route::get('/admin/mediator-activities', [ActivityController::class, 'adminMediatorActivities'])->name('admin.mediator.activities');

// Mediator
Route::get('/mediator/activities', [ActivityController::class, 'mediatorActivities'])->name('mediator.activities');


//New Technology
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
Route::post('admin/subscription/change/{id}', [AdminSubscriptionController::class, 'change'])
     ->name('subscription.change');

Route::prefix('admin')->group(function () {

    // Show all subscriptions
    Route::get('subscriptions', [AdminSubscriptionController::class, 'index'])
        ->name('admin.subscriptions.index');

    // Single subscription plan change
    Route::post('subscription/change/{id}', [AdminSubscriptionController::class, 'change'])
        ->name('admin.subscriptions.change');

    // Bulk update (status or plan)
    Route::post('subscriptions/bulk-update', [AdminSubscriptionController::class, 'bulkUpdate'])
        ->name('subscription.bulk.update');
});

Route::get('admin/subscriptions/export/excel', [AdminSubscriptionController::class, 'exportExcel'])->name('subscription.export.excel');
Route::get('admin/subscriptions/export/pdf', [AdminSubscriptionController::class, 'exportPdf'])->name('subscription.export.pdf');

Route::post('admin/subscriptions/bulk', [AdminSubscriptionController::class, 'bulkAction'])->name('subscription.bulk');

// Export subscriptions
Route::get('admin/subscriptions/export/excel', [AdminSubscriptionController::class, 'exportExcel'])->name('subscription.export.excel');
Route::get('admin/subscriptions/export/pdf', [AdminSubscriptionController::class, 'exportPdf'])->name('subscription.export.pdf');

//
Route::get('/pages', [PageController::class, 'index'])->name('pages.index');
Route::post('/pages', [PageController::class, 'store'])->name('pages.store');
Route::delete('/pages/{page}', [PageController::class, 'destroy'])->name('pages.destroy');
});


// Public route to render dynamic pages for authenticated users
Route::middleware(['auth'])->get('/page/{slug}', [DynamicPageController::class, 'show'])->name('page.show');


Route::get('/admin/menu', [MenuController::class, 'index'])->name('admin.menu');

Route::middleware(['auth'])->group(function() {
    Route::get('/page/{slug}', [DynamicPageController::class, 'show'])->name('page.show');
});
// routes/web.php


// Manager dashboard
Route::prefix('manager')->name('manager.')->group(function () {
    Route::get('/dashboard', [ManagerController::class, 'index'])->name('dashboard');

    // Optional: other manager routes
    Route::get('/register-repair', [ManagerController::class, 'registerRepair'])->name('registerRepair');
    Route::get('/repairs', [ManagerController::class, 'registerViewData'])->name('repairs');
    Route::get('/devices', [ManagerController::class, 'device'])->name('devices');
    Route::get('/technicians', [ManagerController::class, 'technicians'])->name('technicians');
});

//Manager
Route::prefix('manager')->name('manager.')->group(function () {
    // Manager dashboard
    Route::get('/dashboard', [ManagerController::class, 'index'])->name('dashboard');

    // Register Device page
    Route::get('/register_device', [ManagerController::class, 'registerDevice'])->name('register_device');

    // Reports page
    Route::get('/reports', [ManagerController::class, 'reports'])->name('reports');

    // Repair Device page
    Route::get('/repair_device', [ManagerController::class, 'repairDevice'])->name('repair_device');

    // Device Owners page
    Route::get('/register_view_data', [ManagerController::class, 'registerViewData'])->name('register_view_data');

    // Registered Devices page
    Route::get('/device', [ManagerController::class, 'device'])->name('device');

    // Technicians Actions page
    Route::get('/technicians', [ManagerController::class, 'technicians'])->name('technicians');
});
Route::get('/reports/download/pdf', [ManagerController::class, 'downloadPdf'])->name('reports.download.pdf');

Route::get('clients', [ManagerController::class, 'clients'])->name('manager.clients')->middleware('auth');

Route::prefix('manager')->name('manager.')->middleware(['auth'])->group(function () {
    Route::get('/clients', [ManagerController::class, 'clients'])->name('clients.index');
    Route::put('/clients/update/{id}', [ManagerController::class, 'update'])->name('clients.update');
    Route::post('/clients/status/{id}', [ManagerController::class, 'changeStatus'])->name('clients.status');
    Route::post('/clients/notify/{id}', [ManagerController::class, 'sendNotification'])->name('clients.notify');
    Route::post('/clients/invoice/{id}', [ManagerController::class, 'generateInvoice'])->name('clients.invoice');
    Route::post('clients', [ManagerController::class, 'store'])->name('clients.store'); 
});
Route::delete('/manager/clients/{id}', [ManagerController::class, 'destroy'])
    ->name('manager.clients.destroy');




Route::prefix('manager')->name('manager.')->middleware(['auth'])->group(function () {
    // Inventory
    Route::get('/inventory', [InventoryController::class, 'managerInventory'])->name('inventory');

    // Sales
    Route::get('/sales', [SalesController::class, 'managerSales'])->name('sales');

    // Daily Transactions
    Route::get('/daily-transactions', [TransactionController::class, 'daily'])
        ->name('daily-transactions');
});


// ================= Manager Routes =================

// Manage Updates
Route::get('/manager/updates/create', [UpdateController::class, 'create_updates'])
    ->name('manager.create_updates');

// Manage Team
Route::get('/create_team', [TeamController::class, 'managerIndex'])->name('create_team');

Route::get('manager/create-team', [TeamController::class, 'create'])->name('manager.create_team');

// Manage Products
Route::get('/manager/products/create', [ProductController::class, 'create'])
    ->name('manager.create_products');


Route::prefix('manager')->middleware(['auth'])->group(function () {
    Route::get('notifications', [ManagerController::class, 'notifications'])->name('manager.notifications');
    Route::get('connections', [ConnectionController::class, 'managerConnections'])->name('manager.connections');
    Route::get('reports', [ReportController::class, 'index'])->name('manager.reports');
    Route::get('feedback', [ManagerController::class, 'feedback'])->name('manager.feedback');
});


Route::get('/client/meetings/data', [App\Http\Controllers\Client\MeetingController::class, 'data'])
    ->name('client.meetings.data');

Route::middleware('auth')->get('/admin/bookings', [BookingController::class, 'adminBookings'])->name('admin.bookings');
Route::post('/chat/messages', [ChatController::class, 'sendMessage'])->name('chat.messages.store');

Route::prefix('manager')->name('manager.')->group(function () {
    Route::resource('team', TeamController::class);
});

//Today
// Supervisor Dashboard Routes
Route::middleware(['auth'])->prefix('supervisor')->group(function () {
   Route::get('/supervisor/task-oversight', [TaskController::class, 'index'])->name('supervisor.tasks.index');
   Route::post('/supervisor/task-oversight/store', [TaskController::class, 'store'])->name('supervisor.tasks.store');
// Task management
   Route::post('/tasks/store', [SupervisorController::class, 'storeTask'])->name('tasks.store');
   Route::post('/tasks/update/{id}', [SupervisorController::class, 'updateTask'])->name('tasks.update');
   Route::delete('/tasks/delete/{id}', [SupervisorController::class, 'deleteTask'])->name('tasks.delete');
});
Route::put('/supervisor/devices/{device}', [DeviceController::class, 'update'])
     ->name('supervisor.devices.update');
Route::prefix('supervisor')->name('supervisor.')->group(function() {
    Route::resource('devices', DeviceController::class);
});
Route::delete('/supervisor/devices/{device}', [DeviceController::class, 'destroy'])
     ->name('supervisor.devices.delete');
Route::delete('/supervisor/repairs/{repair}', [RepairController::class, 'destroy'])
     ->name('supervisor.repairs.delete');
// routes/web.php


// ================= Supervisor Dashboard =================
Route::prefix('supervisor')->name('supervisor.')->group(function () {

    // ===== Dashboard / Pages =====
    Route::get('/clients', [ClientController::class, 'supervisorClients'])->name('clients');
    Route::get('/task_oversight', [SupervisorController::class, 'task_oversight'])->name('task_oversight');
    Route::get('/meetings', [MeetingController::class, 'supervisorMeetings'])->name('meetings');
    Route::get('/stock', [StockController::class, 'supervisorStock'])->name('stock');
    Route::get('/daily-transactions', [TransactionController::class, 'supervisorTransactions'])->name('daily-transactions');
    Route::get('/bookings', [BookingController::class, 'supervisorBookings'])->name('bookings.index');
    Route::get('/reports', [ReportController::class, 'supervisorReports'])->name('reports');

    // ===== Bookings Actions =====
    Route::post('/bookings/{booking}/update', [BookingController::class, 'updateStatus'])->name('bookings.update');
    Route::delete('/bookings/{booking}/delete', [BookingController::class, 'destroy'])->name('bookings.delete');

    // ===== Tasks Routes =====
    Route::prefix('tasks')->group(function () {
        Route::post('/store', [SupervisorController::class, 'storeTask'])->name('tasks.store');
        Route::put('/update/{id}', [SupervisorController::class, 'updateTask'])->name('tasks.update');
        Route::delete('/destroy/{id}', [SupervisorController::class, 'destroyTask'])->name('tasks.destroy');
    });

    // ===== Devices Routes =====
    Route::prefix('devices')->group(function () {
        Route::post('/store', [SupervisorController::class, 'storeDevice'])->name('devices.store');
        Route::put('/update/{id}', [SupervisorController::class, 'updateDevice'])->name('devices.update');
        Route::delete('/destroy/{id}', [SupervisorController::class, 'destroyDevice'])->name('devices.destroy');
    });

    // ===== Repairs Routes =====
    Route::prefix('repairs')->group(function () {
        Route::post('/store', [SupervisorController::class, 'storeRepair'])->name('repairs.store');
        Route::put('/update/{id}', [SupervisorController::class, 'updateRepair'])->name('repairs.update');
        Route::delete('/destroy/{id}', [SupervisorController::class, 'destroyRepair'])->name('repairs.destroy');
    });

    // ===== Resource Controllers (optional for extra RESTful support) =====
    Route::resources([
        'tasks' => TaskController::class,
        'devices' => DeviceController::class,
        'repairs' => RepairController::class,
    ]);
});

Route::resource('tasks', TaskController::class);
Route::resource('devices', DeviceController::class);
Route::resource('repairs', RepairController::class);


// ================= Services =================
Route::resource('services', ServiceController::class);
Route::post('/admin/services/store', [ServiceController::class, 'store'])->name('services.store');


// ================= Supervisor Routes =================
Route::prefix('supervisor')->name('web.')->group(function () {
    Route::resource('services', ServiceController::class);
    Route::resource('bookings', BookingController::class); // full CRUD for supervisor
});

// ================= Admin Routes =================
Route::middleware(['auth','can:admin'])->group(function () {
    Route::get('/admin/bookings', [BookingController::class, 'adminBookings'])->name('admin.bookings');
    Route::put('/admin/bookings/{booking}', [BookingController::class, 'update'])->name('admin.bookings.update');
});

// Public booking page (no auth)
Route::get('/my-bookings', [BookingController::class, 'myBookings'])->name('my_bookings');
Route::post('/bookings/confirm', [BookingController::class, 'confirmBookings'])->name('bookings.confirm');
Route::post('/bookings/add/{id}', [BookingController::class, 'addToMyBookings'])->name('bookings.add');
Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
Route::put('/bookings/{booking}', [BookingController::class, 'updateBooking'])->name('bookings.update');
Route::delete('/bookings/{booking}', [BookingController::class, 'deleteBooking'])->name('bookings.delete');
Route::get('/bookings', [BookingController::class, 'myBookings'])->name('web.bookings');

// Show the "web.bookings" page
Route::get('/bookings', [BookingController::class, 'webBookings'])->name('web.bookings');
Route::get('/confirm_bookings', [BookingController::class, 'myBookings'])->name('confirm_bookingss');
Route::post('/bookings/{service}', [BookingController::class, 'store'])->name('bookings.store');
Route::get('/confirm_bookings', [BookingController::class, 'index'])->name('bookings.index');
Route::post('/confirm_bookings', [BookingController::class, 'confirm'])->name('bookings.confirm');

Route::middleware(['auth'])->group(function () {
    // AJAX booking route

    // Standard booking page and confirm
    Route::get('/my-bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::post('/bookings/confirm', [BookingController::class, 'confirm'])->name('bookings.confirm');

    // Display available services
    Route::get('/booking-form', [BookingController::class, 'webBookings'])->name('bookings.form');
});
Route::middleware('auth')->post('/bookings/add-ajax/{service}', [BookingController::class, 'addAjax'])->name('bookings.add-ajax');

Route::middleware(['auth'])->group(function () {
    // Show temporary bookings for confirmation
    Route::get('/bookings/confirm', [BookingController::class, 'confirmBookings'])->name('bookings.confirm');

    // Confirm bookings and save to DB
    Route::post('/bookings/confirm', [BookingController::class, 'confirm'])->name('bookings.confirm.submit');
});
// Add service to session (AJAX)
Route::post('/bookings/add-session/{serviceId}', [BookingController::class, 'addToSession'])->name('bookings.add.session');
Route::get('admin/bookings', [BookingController::class, 'adminBooking'])->name('admin.bookings');

Route::prefix('admin/bookings')->group(function() {
    Route::get('/', [BookingController::class, 'adminBooking'])->name('admin.bookings');
    Route::post('/confirm/{id}', [BookingController::class, 'adminConfirm'])->name('admin.bookings.confirm');
    Route::post('/edit/{id}', [BookingController::class, 'adminEdit'])->name('admin.bookings.edit');
    Route::delete('/delete/{id}', [BookingController::class, 'adminDelete'])->name('admin.bookings.delete');
});

Route::post('admin/services/store', [ServiceController::class, 'store'])->name('services.store');
// Edit booking
Route::get('/bookings/{id}/edit', [BookingController::class, 'edit'])->name('bookings.edit');

// Update booking
Route::put('/bookings/{id}', [BookingController::class, 'update'])->name('bookings.update');

// Delete booking
Route::delete('/bookings/{id}', [BookingController::class, 'destroy'])->name('bookings.delete');
Route::put('/bookings/update/{id}', [BookingController::class, 'update'])->name('bookings.update');

// Supervisor view bookings
Route::get('supervisor/view_bookings', [BookingController::class, 'supervisorBookings'])
     ->name('supervisor.view_bookings');

Route::middleware(['auth'])->group(function() {
    Route::get('/supervisor/bookings', [SupervisorController::class,'viewBookings'])->name('supervisor.bookings');
    Route::post('/supervisor/bookings/update-status/{booking}', [SupervisorController::class,'updateBookingStatus'])->name('supervisor.bookings.updateStatus');
    Route::delete('/supervisor/bookings/delete/{booking}', [SupervisorController::class,'deleteBooking'])->name('supervisor.bookings.delete');
    Route::post('/supervisor/bookings/assign-technician/{booking}', [SupervisorController::class,'assignTechnician'])->name('supervisor.bookings.assignTechnician');
    Route::post('/supervisor/bookings/send-notification/{booking}', [SupervisorController::class,'sendNotification'])->name('supervisor.bookings.sendNotification');
    Route::get('/supervisor/bookings/export/pdf', [SupervisorController::class,'exportPdf'])->name('supervisor.bookings.exportPdf');
    Route::get('/supervisor/bookings/export/excel', [SupervisorController::class,'exportExcel'])->name('supervisor.bookings.exportExcel');
});

Route::prefix('supervisor')->name('supervisor.')->middleware(['auth'])->group(function() {
    
    Route::get('bookings/export/pdf', [SupervisorController::class, 'exportPDF'])
        ->name('export.pdf');

    Route::get('bookings/export/excel', [SupervisorController::class, 'exportExcel'])
        ->name('export.excel');
 Route::post('bookings/assign-technician/{booking}', [SupervisorController::class, 'assignTechnician'])
        ->name('assign.technician');

 // Send notification route
    Route::post('bookings/send-notification/{booking}', [SupervisorController::class, 'sendNotification'])
        ->name('send.notification');
});

//ManagerController
Route::get('manager/view_booking', [ManagerBookingController::class, 'viewBooking'])->name('manager.view_booking');


// Manager Booking Routes
Route::prefix('manager')->group(function () {
    Route::get('/view_booking', [ManagerBookingController::class, 'viewBooking'])->name('manager.view_booking');

    // Service
    Route::post('/store_service', [ManagerBookingController::class, 'storeService'])->name('manager.store_service');

    // Bookings
    Route::post('/store_booking', [ManagerBookingController::class, 'storeBooking'])->name('manager.store_booking');
    Route::put('/update_booking/{id}', [ManagerBookingController::class, 'updateBooking'])->name('manager.update_booking');
    Route::delete('/delete_booking/{id}', [ManagerBookingController::class, 'deleteBooking'])->name('manager.delete_booking');
});
Route::post('/supervisor/bookings/{id}/assign', [SupervisorController::class, 'assignTechnician'])
    ->name('supervisor.assign.technician');

Route::prefix('supervisor')->group(function () {
    Route::post('bookings/{booking}/status', [SupervisorController::class, 'updateStatus'])
        ->name('supervisor.bookings.status');

    Route::post('bookings/{booking}/notify', [SupervisorController::class, 'sendNotification'])
        ->name('supervisor.bookings.notify');
});


//Client Routes
Route::get('client/profile_settings', [ProfileController::class, 'profileSettings']);
Route::get('client/devices_materials', [ClientController::class, 'devicesMaterials']);
// Profile & Subscription Settings
Route::middleware(['auth'])->prefix('client')->group(function () {
    // Profile
    Route::get('profile', [ProfileController::class, 'edit'])->name('client.profile');
    Route::put('profile/update', [ProfileController::class, 'update'])->name('client.profile.update');

    // Subscription
    Route::post('subscription/upgrade', [SubscriptionController::class, 'upgradePlan'])->name('client.subscription.upgrade');
});

Route::middleware(['auth'])->group(function () {
    // Profile AJAX updates
    Route::post('/profile/update-ajax', [ProfileController::class, 'profileUpdateAjax'])->name('profile.updateAjax');
    Route::post('/profile/password-update-ajax', [ProfileController::class, 'passwordUpdateAjax'])->name('profile.passwordUpdateAjax');

    // Subscription AJAX upgrade
    Route::post('/subscription/upgrade-plan', [SubscriptionController::class, 'upgradePlan'])->name('subscription.upgradePlan');
});

//Client Routes
Route::prefix('client')->group(function () {
    Route::get('/myDevices', [ClientDeviceController::class, 'myDevicesClient'])->name('client.myDevices');
    Route::post('/client/devices/store', [ClientDeviceController::class, 'store'])->name('client.devices.store');
    Route::get('/repairedDevices', [RepairController::class, 'index'])->name('client.repairedDevices');
    Route::get('/myTransactions', [TransactionController::class, 'index'])->name('client.myTransactions');
    Route::get('/myNotifications', [NotificationController::class, 'index'])->name('client.myNotifications');
    
});

// Devices routes for client
Route::prefix('client')->name('client.')->middleware(['auth'])->group(function () {
    // Show all devices
    Route::get('/devices', [ClientDeviceController::class, 'myDevicesClient'])->name('myDevices');

    // Store new device
    Route::post('/devices', [ClientDeviceController::class, 'store'])->name('devices.store');

    // Update existing device
    Route::put('/devices/{device}', [ClientDeviceController::class, 'update'])->name('devices.update');

    // Delete device
    Route::delete('/devices/{device}', [ClientDeviceController::class, 'destroy'])->name('devices.destroy');
});


//
Route::middleware(['auth'])->group(function () {
    Route::get('/clients/{id}/history', [HistoryClientController::class, 'index'])
        ->name('clients.history');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/client/{id}/history', [HistoryClientController::class, 'index'])->name('client.history');

    // export (pdf/excel)
    Route::get('/client/{id}/history/export/{format?}', [HistoryClientController::class, 'exportHistory'])->name('client.history.export');
});


Route::middleware(['auth'])->group(function () {
    // history page
    Route::get('/clients/{id}/history', [HistoryClientController::class, 'index'])
        ->name('clients.history');

    // export PDF/Excel
    Route::get('/client/{id}/history/export/{format}', [HistoryClientController::class, 'export'])
        ->name('client.history.export');
});
Route::get('/clients/{clientId}/history/export/{format}', [HistoryClientController::class, 'exportHistory'])
    ->name('clients.history.export');
Route::get('/client', function () {
    return redirect()->route('clients.index'); // or '/client/index'
});

Route::get('/client', [HistoryClientController::class, 'clientindex'])->name('client.index');
Route::get('/client/{client}/history', [HistoryClientController::class, 'history'])->name('clients.history');

//
Route::get('/client/bookings', [ClientBookingController::class, 'showServices'])->name('client.bookings');
Route::get('client/bookings', [ClientBookingController::class, 'bookings']);
// Booking form (available services)
Route::get('/client/bookings', [ClientBookingController::class, 'showServices'])
    ->name('client.bookings')
    ->middleware(['auth']);


Route::middleware(['auth'])->group(function () {
    Route::get('/client/bookings/history', [ClientBookingController::class, 'history'])
        ->name('client.bookings.history');
});
Route::get('/bookings/confirm', [BookingController::class, 'confirmBookings'])->name('bookings.confirm');
Route::post('/bookings/confirm', [BookingController::class, 'confirm'])->name('bookings.confirm.submit');
Route::delete('/bookings/delete/{id}', [BookingController::class, 'destroy'])->name('bookings.delete');
Route::put('/bookings/update/{id}', [BookingController::class, 'update'])->name('bookings.update');


//Subscription
Route::get('client/subscription_billing', [ClientSubscriptionController::class, 'subscriptionBilling']);
Route::prefix('settings')->middleware('auth')->group(function() {
    Route::get('subscription', [ClientSubscriptionController::class,'subscriptionBilling'])->name('subscription.index');
    Route::get('subscription/upgrade', [ClientSubscriptionController::class,'upgrade'])->name('subscription.upgrade');
    
    Route::get('subscription/payment/add', [ClientSubscriptionController::class,'addPayment'])->name('subscription.payment.add');
    Route::post('subscription/payment/store', [ClientSubscriptionController::class,'storePayment'])->name('subscription.payment.store');
    Route::delete('subscription/payment/remove/{id}', [ClientSubscriptionController::class,'removePayment'])->name('subscription.payment.remove');

    Route::get('subscription/invoice/download/{id}', [ClientSubscriptionController::class,'downloadInvoice'])->name('subscription.invoice.download');
});
Route::middleware(['auth'])->group(function() {
    Route::get('client/subscription-billing', [ClientSubscriptionController::class, 'subscriptionBilling'])
        ->name('client.subscription.billing');
    Route::post('client/subscription/change/{id}', [ClientSubscriptionController::class, 'changeSubscription'])
        ->name('client.subscription.change');

});
Route::middleware(['auth'])->group(function() {
    Route::get('client/subscription_billing', [ClientSubscriptionController::class, 'subscriptionBilling'])
        ->name('client.subscription_billing');

    Route::post('client/subscription/change/{id}', [ClientSubscriptionController::class, 'changeSubscription'])
        ->name('client.subscription.change');

 
    Route::delete('client/subscription/payment/remove/{id}', [ClientSubscriptionController::class, 'removePaymentMethod'])
        ->name('subscription.payment.remove');

    Route::get('client/subscription/invoice/download/{id}', [ClientSubscriptionController::class, 'downloadInvoice'])
        ->name('subscription.invoice.download');
});
// Show add payment method form (GET)
Route::get('client/subscription/payment/add', [ClientSubscriptionController::class, 'showAddPaymentForm'])
    ->name('subscription.payment.add');

// Handle form submission (POST)

Route::middleware(['auth', 'client'])->group(function() {
    Route::post('/subscription/{id}/pay', [ClientSubscriptionController::class, 'paySubscription'])->name('client.subscription.pay');
});
Route::prefix('client')->middleware('auth')->group(function() {
    Route::post('subscription/payment/add', [SubscriptionController::class, 'storePayment'])->name('subscription.payment.store');
});
Route::get('/client/upgrade', [ClientSubscriptionController::class, 'upgrade'])
    ->name('subscription.upgrade');
Route::match(['get', 'post'], 'client/subscription/change/{id}', [ClientSubscriptionController::class, 'change']);
Route::get('client/subscription/change/{id}', [ClientSubscriptionController::class, 'change']);
Route::match(['get', 'post'], 'client/subscription/change/{id}', [ClientSubscriptionController::class, 'change'])
    ->name('subscription.change');
Route::post('client/subscription/payment/add', [ClientSubscriptionController::class, 'addPaymentMethod'])
    ->name('subscription.payment.add.post');
// Payment form
Route::post('client/subscription/payment/store', [ClientSubscriptionController::class, 'storePayment'])
    ->name('subscription.payment.store');


//

Route::get('admin/subscriptions', [AdminSubscriptionController::class, 'index'])
     ->name('admin.subscriptions');

// Change subscription plan route
Route::post('admin/subscription/change/{id}', [AdminSubscriptionController::class, 'change'])
     ->name('subscription.change');

// Client-specific Routes
Route::post('/client/confirm-payment', [ClientProductsController::class, 'confirmPayment'])
    ->name('client.confirm_payment');// For client-uploaded (subscribed) products
Route::post('/cart/add-client/{id}', [ClientProductController::class, 'add_to_cart'])
    ->name('client.add_client_to_cart');
Route::get('/client/products_payments', [ClientProductsController::class, 'clientProducts'])->name('client.products_payments');
Route::post('/client/add-to-cart/{id}', [ClientProductsController::class, 'addToCart'])->name('client.add_to_cart');
Route::get('/client/checkout', [ClientProductsController::class, 'checkout'])->name('client.checkout');
Route::post('/client/confirm-payment', [ClientProductsController::class, 'confirmPayment'])->name('client.confirm_payment');
Route::post('/client/update-cart/{id}', [ClientProductsController::class, 'updateCart'])->name('client.update_cart');
Route::delete('/client/remove-cart/{id}', [ClientProductsController::class, 'removeCart'])->name('client.remove_cart');
Route::post('/client/confirm-payment', [ClientProductsController::class, 'confirmPayment'])
    ->name('client.confirm_payment');

Route::get('/client/products_payments', [ClientProductsController::class, 'clientproducts'])
    ->name('client.products_payments');

//
Route::prefix('mediator')->group(function () {
    Route::get('/connections', [MediatorConnectionController::class, 'connections'])->name('mediator.connections');
});
Route::post('/mediator/payments/process', [MediatorConnectionController::class, 'process'])
    ->name('mediator.payments.process');

Route::get('/mediator/bookings/create', [MediatorConnectionController::class, 'create'])
    ->name('mediator.bookings.create');

Route::post('/mediator/clients/store', [MediatorConnectionController::class, 'store'])
    ->name('mediator.clients.store');

Route::post('/mediator/payments/process', [MediatorConnectionController::class, 'processPayment'])->name('mediator.payments.process');

//
Route::prefix('admin')->middleware(['auth','role:admin'])->group(function(){
    Route::get('manageConnections', [AdminManageConnectionController::class,'manageConnections'])
        ->name('admin.manageConnections');  
});

Route::prefix('admin')->middleware(['auth'])->group(function(){
    Route::get('manageConnections', [AdminManageConnectionController::class,'manageConnections'])->name('admin.manageConnections');
    Route::post('manageConnections/{id}/update-technician', [AdminManageConnectionController::class,'updateTechnician']);
    Route::post('manageConnections/{id}/update-payment', [AdminManageConnectionController::class,'updatePayment']);
    Route::post('manageConnections/{id}/update-status', [AdminManageConnectionController::class,'updateStatus']);
    Route::get('manageConnections/{id}', [AdminManageConnectionController::class,'show']);
    Route::delete('manageConnections/{id}', [AdminManageConnectionController::class,'destroy']);
});




//

Route::middleware(['auth'])->group(function() {

 Route::get('/client/mediators', [ClientMediatorController::class, 'mediators'])
        ->name('client.mediators');
    // Show mediators page
   
    // AJAX search by location
    Route::get('/client/mediators/search', [ClientMediatorController::class, 'search'])
        ->name('client.mediators.search');

    // Connect mediator
    Route::post('/client/mediators/connect', [ClientMediatorController::class, 'connect'])
        ->name('client.mediators.connect');
});


    Route::get('client/privacy_security', [ClientPrivacyController::class, 'privacySecurity']);

Route::prefix('client')->group(function () {
    Route::get('/privacy-security', [ClientPrivacyController::class, 'privacySecurity'])->name('client.privacy.page');
    Route::post('/privacy-login', [ClientPrivacyController::class, 'login'])->name('client.privacy.login');
    Route::post('/privacy-verify-otp', [ClientPrivacyController::class, 'verifyOtp'])->name('client.privacy.verifyOtp');
    Route::post('/privacy-resend-otp', [ClientPrivacyController::class, 'resendOtp'])->name('client.privacy.resendOtp');
});


Route::get('client/e-learning', [ClientLearningController::class, 'eLearning'])->name('client.elearning');


//MediatorController
Route::middleware(['auth', 'mediator'])->prefix('mediator')->group(function () {
    Route::get('/dashboard', [MediatorController::class, 'mediatorDashboard'])
        ->name('mediator.index');
});


Route::prefix('mediator')->group(function () {
    Route::get('/clients', [MediatorClientController::class, 'clients'])->name('mediator.clients'); // list clients
    Route::post('/clients/add', [MediatorClientController::class, 'addClient'])->name('mediator.addClient'); // add client
 Route::post('/clients/{client}/record-service', [MediatorClientController::class, 'recordService'])->name('mediator.recordService');
});
Route::post('mediator/clients/{client}/record-service', [MediatorClientController::class, 'recordService'])
    ->name('mediator.recordService');
Route::post('mediator/clients/service-payment', [MediatorClientController::class, 'recordServicePayment'])->name('mediator.recordServicePayment');
Route::delete('mediator/delete-client/{id}', [MediatorController::class, 'deleteClient'])->name('mediator.deleteClient');

//MediatorSide
Route::get('/mediator/mediators', [MediatorMediatorController::class, 'mediators'])->name('mediators.index');
Route::middleware(['auth'])->group(function() {

 Route::get('/mediator/mediators', [MediatorMediatorController::class, 'mediators'])
        ->name('mediator.mediators');
    // Show mediators page
   
    // AJAX search by location
    Route::get('/mediator/mediators/search', [MediatorMediatorController::class, 'search'])
        ->name('mediator.mediators.search');

    // Connect mediator
    Route::post('/mediator/mediators/connect', [MediatorMediatorController::class, 'connect'])
        ->name('mediator.mediators.connect');
});

//Meetings Mediator
Route::prefix('mediator')->name('mediator.')->group(function () {
    Route::get('/meeting', [MediatorMeetingController::class, 'meetings'])
        ->name('meetings.index');
});

use App\Http\Controllers\ClientMeetingController;

// Client meetings routes
Route::middleware(['auth'])->group(function () {
    Route::get('/client/meeting', [ClientMeetingController::class, 'index'])
        ->name('client.meeting');

    Route::get('/client/meeting/data', [ClientMeetingController::class, 'getClientMeetings'])
        ->name('client.meeting.data');
});

//Connection Client Mediator
// Client interface
Route::get('/client/{client_id}/products', [MediatorClientConnectionController::class, 'clientProducts'])
    ->name('client.products');

// Mediator interface
Route::get('/mediator/clients/products', [MediatorClientConnectionController::class, 'mediatorViewClients'])
    ->name('mediator.clients.products');

// Mediator join product/service
Route::post('/mediator/join-product', [MediatorClientConnectionController::class, 'joinProduct'])
    ->name('mediator.joinProduct');


// List products (already exists)
Route::get('/client/{client_id}/products', [MediatorClientConnectionController::class, 'clientProducts'])
    ->name('client.products');

// Store new product
Route::post('/client/products/store', [MediatorClientConnectionController::class, 'storeProduct'])->name('client.products.store');
Route::post('/client/products/update/{id}', [MediatorClientConnectionController::class, 'storeProduct'])->name('client.products.update');

// Delete product
Route::delete('/client/products/destroy/{id}', [MediatorClientConnectionController::class, 'destroyProduct'])
    ->name('client.products.destroy');

// Toggle status (publish/unpublish)
Route::post('/client/products/toggle/{id}', [MediatorClientConnectionController::class, 'toggleProductStatus'])
    ->name('client.products.toggle');
Route::post('/mediator/like-product/{product}', [MediatorClientConnectionController::class, 'toggleLike'])->name('mediator.likeProduct');
Route::post('/cart/add/{product}', [MediatorClientConnectionController::class, 'addToCart'])->name('cart.add');
Route::get('/mediator/connect-client/{client}', [MediatorClientConnectionController::class, 'connectClient'])->name('mediator.connectClient');
Route::prefix('mediator')->middleware(['auth', 'mediator'])->group(function () {
    Route::get('chat/{client_id}', [MediatorClientConnectionController::class, 'chat'])->name('mediator.chat');
});



Route::prefix('mediator')->middleware(['auth', 'mediator'])->group(function () {
    // Open chat with a client
    Route::get('chat/{client_id}', [MediatorChatController::class, 'chat'])->name('mediator.chat');

    // Send a new message (AJAX)
    Route::post('chat/send', [MediatorChatController::class, 'sendMessage'])->name('mediator.chat.send');
});


Route::middleware('auth')->prefix('technician')->name('technician.')->group(function() {

    // Device Registration Page
    Route::get('/register-device', [TechnicianRegisterController::class, 'registerDevice'])
        ->name('registerDevice');

    // Store a new device
    Route::post('/devices/store', [TechnicianRegisterController::class, 'storeDevice'])
        ->name('devices.store');

    // View Device Details
    Route::get('/devices/view/{id}', [TechnicianRegisterController::class, 'viewDevice'])
        ->name('devices.view');

    // Edit Device Form
    Route::get('/devices/edit/{id}', [TechnicianRegisterController::class, 'editDevice'])
        ->name('devices.edit');

    // Update Device
    Route::put('/devices/update/{id}', [TechnicianRegisterController::class, 'updateDevice'])
        ->name('devices.update');

    // Delete Device
    Route::delete('/devices/delete/{id}', [TechnicianRegisterController::class, 'deleteDevice'])
        ->name('devices.delete');

    // Destroy Device (alternative, can be used for modal form)
    Route::delete('/devices/{device}/destroy', [TechnicianRegisterController::class, 'destroyDevice'])
        ->name('devices.destroy');

    // Device Reports
    Route::post('/devices/report', [TechnicianDeviceController::class, 'report'])
        ->name('devices.report');

    // Add Owner/Client after Device registration
    Route::post('/owners/store', [TechnicianRegisterController::class, 'storeOwner'])
        ->name('owners.store');
});

// Device Tracking (Admin)
Route::middleware('auth')->get('/devices/tracking', [DeviceTrackingController::class, 'index'])
    ->name('devices.tracking');


//Tracking
Route::middleware(['auth'])->prefix('admin')->group(function () {
    // Device Tracking page
    Route::get('/tracking', [DeviceTrackingController::class, 'index'])
        ->name('admin.tracking');
});


Route::prefix('admin/devices')->name('admin.devices.')->group(function () {
    Route::get('/', [DeviceTrackingController::class, 'index'])->name('index');
    Route::post('/store', [DeviceTrackingController::class, 'store'])->name('store');
    Route::post('/store-client', [DeviceTrackingController::class, 'storeClient'])->name('storeClient');
    Route::get('/track/{id}', [DeviceTrackingController::class, 'track'])->name('track');
    Route::post('/report-stolen/{id}', [DeviceTrackingController::class, 'reportStolen'])->name('reportStolen');
    Route::post('/update-status/{id}', [DeviceTrackingController::class, 'updateStatus'])->name('updateStatus');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('clients', DeviceTrackingController::class);
});
Route::prefix('tracking')->group(function () {
    Route::get('/step/{step}', [DeviceTrackingController::class, 'showStep'])->name('tracking.step');
    Route::post('/step/{step}', [DeviceTrackingController::class, 'storeStep'])->name('tracking.storeStep');
});


Route::middleware(['auth'])->prefix('technician')->group(function() {
    Route::get('/products', [TechnicianProductController::class, 'index'])->name('technician.products'); // listing
    Route::post('/products', [TechnicianProductController::class, 'store'])->name('technician.products.store'); // store
    // optional: other routes
    Route::get('/products/create', [TechnicianProductController::class, 'create'])->name('technician.products.create'); // create form
});

//TechnicianConnectionController
use App\Http\Controllers\Technician\TechnicianConnectionController;


Route::prefix('technician')->name('technician.')->group(function () {
    // Show all products
    Route::get('/products', [TechnicianProductController::class, 'index'])
        ->name('products.index');

    // Store new product
    Route::post('/products/store', [TechnicianProductController::class, 'store'])
        ->name('products.store');
});
Route::prefix('technician')->name('technician.')->group(function () {
    Route::get('/connections', [TechnicianConnectionController::class, 'index'])->name('connections');
 // Toggle publish/unpublish
    Route::post('products/{product}/toggle', [TechnicianProductController::class, 'togglePublish'])->name('products.toggle');
// Resource routes for products
    Route::resource('products', TechnicianProductController::class);
});
Route::post('technician/products/{product}/toggle', [TechnicianProductController::class, 'togglePublish'])
    ->name('technician.products.toggle');

Route::prefix('technician/products')->name('technician.products.')->group(function() {
    Route::get('/', [TechnicianProductController::class, 'index'])->name('index');
    Route::post('/', [TechnicianProductController::class, 'store'])->name('store');
    Route::put('/{product}', [TechnicianProductController::class, 'update'])->name('update');
    Route::delete('/{product}', [TechnicianProductController::class, 'destroy'])->name('destroy');
    Route::post('/{product}/toggle', [TechnicianProductController::class, 'togglePublish'])->name('toggle');
});

Route::prefix('technician')->name('technician.')->group(function () {
    Route::get('services', [TechnicianServiceController::class, 'index'])->name('services.index');
});

Route::prefix('technician')->middleware(['auth'])->group(function () {
    Route::get('services', [TechnicianServiceController::class, 'index'])->name('technician.services.index');
    Route::post('services/pay/{id}', [TechnicianServiceController::class, 'pay'])->name('technician.services.pay');
});


//
Route::get('/client/products_payments', [ClientProductsController::class, 'clientProducts'])->name('client.products_payments');
Route::post('/cart/add-admin/{id}', [ClientProductsController::class, 'addToCart'])->name('client.add_to_cart');
Route::post('/cart/add-client/{id}', [ClientProductsController::class, 'addClientProductToCart'])->name('client.add_client_to_cart');
Route::post('/cart/add-technician/{id}', [ClientProductsController::class, 'addTechnicianToCart'])->name('client.add_technician_to_cart');
Route::get('/client/checkout', [ClientProductsController::class, 'checkout'])->name('client.checkout');


use App\Http\Controllers\MechanicProductServicesController;

Route::get('/mechanic/products-services', [MechanicProductServicesController::class, 'index'])
    ->name('mechanic.products_services');

Route::prefix('mechanic')->group(function () {
    Route::get('/products-services', [MechanicProductServicesController::class, 'index'])
        ->name('mechanic.products_services');

    Route::post('/products-services/store', [MechanicProductServicesController::class, 'store'])
        ->name('mechanic.products_services.store');
});

// Edit form (if you want a dedicated edit page or to fetch via AJAX)
Route::get('/mechanic/products_services/{id}/edit', [MechanicProductServicesController::class, 'show'])
    ->name('mechanic.products_services.edit');

// Update product (submit edited form)
Route::put('/mechanic/products_services/{id}', [MechanicProductServicesController::class, 'update'])
    ->name('mechanic.products_services.update');

// Show product data (for edit form / modal)
Route::get('/mechanic/products_services/{id}', [MechanicProductServicesController::class, 'show'])
    ->name('mechanic.products_services.show');

// Update product
Route::put('/mechanic/products_services/{id}', [MechanicProductServicesController::class, 'update'])
    ->name('mechanic.products_services.update');


use App\Http\Controllers\MechanicianRegisterVehicleController;

// Route for register device page
Route::get('/mechanic/register-device', [MechanicianRegisterVehicleController::class, 'index'])
    ->name('mechanic.registerDevice');
Route::get('/mechanic/register-device', [MechanicianRegisterVehicleController::class, 'index'])->name('mechanic.registerDevice');
Route::post('/mechanic/register-device', [MechanicianRegisterVehicleController::class, 'storeDevice'])->name('mechanic.storeDevice');
Route::put('/mechanic/update-device/{id}', [MechanicianRegisterVehicleController::class, 'updateDevice'])->name('mechanic.updateDevice');
Route::post('/mechanic/register-owner', [MechanicianRegisterVehicleController::class, 'storeOwner'])->name('mechanic.storeOwner');

// Show the form to register a vehicle
Route::get('/mechanic/vehicles/register', [MechanicianRegisterVehicleController::class, 'create'])
    ->name('mechanic.registerVehicle');

// Store the vehicle
Route::post('/mechanic/vehicles/store', [MechanicianRegisterVehicleController::class, 'store'])
    ->name('mechanic.storeVehicle');
Route::post('/vehicles', [MechanicianRegisterVehicleController::class, 'storeVehicle'])->name('mechanic.storeVehicle');
Route::post('/vehicles', [MechanicianRegisterVehicleController::class, 'store'])->name('mechanic.storeVehicle');


Route::prefix('mechanic')->name('mechanic.')->group(function() {
    Route::resource('products_services', MechanicProductServicesController::class);

    // Publish/Unpublish route
});
// OLD (causing the error)
Route::patch('/mechanic/products_services/{product}/publish', [MechanicProductServicesController::class, 'publish'])->name('mechanic.products_services.publish');

// NEW (fixed)
Route::patch('/mechanic/products_services/{id}/togglePublish', [MechanicProductServicesController::class, 'togglePublish'])->name('mechanic.products_services.togglePublish');

use App\Http\Controllers\MechanicianMeetingController;

Route::get('/mechanic/meetings', [MechanicianMeetingController::class, 'index'])
    ->name('mechanic.meetings');
use App\Http\Controllers\MechanicPaymentsInvoicesController;

Route::get('/mechanic/payments-invoices', [MechanicPaymentsInvoicesController::class, 'index'])
    ->name('mechanic.payments_invoices');

Route::get('/mechanic/payments-invoices', [MechanicPaymentsInvoicesController::class, 'index'])
    ->name('mechanic.payments_invoices');

Route::post('/mechanic/services/store', [MechanicPaymentsInvoicesController::class, 'storeService'])
    ->name('mechanic.services.store');

Route::post('/mechanic/payments/make', [MechanicPaymentsInvoicesController::class, 'makePayment'])
    ->name('mechanic.payments.make');


Route::prefix('mechanic')->group(function () {
    Route::get('/payments_invoices', [MechanicPaymentsInvoicesController::class, 'index'])
        ->name('mechanic.payments_invoices');
    Route::post('/services', [MechanicPaymentsInvoicesController::class, 'storeService'])
        ->name('mechanic.services.store');
    Route::post('/payments', [MechanicPaymentsInvoicesController::class, 'makePayment'])
        ->name('mechanic.payments.make');
});
use App\Http\Controllers\MechanicMediatorController;

Route::get('/mechanic/mediator', [MechanicMediatorController::class, 'index'])
    ->name('mechanic.mediator');


use App\Http\Controllers\CraftspersonRegisterRepairController;

// Route to display the repair page
Route::get('/craftsperson/register-repair', [CraftspersonRegisterRepairController::class, 'index'])
    ->name('craftsperson.register_repair');

Route::get('/craftsperson/repairs', [CraftspersonRegisterRepairController::class, 'index'])
     ->name('craftsperson.repairs.index');
Route::resource('craftsperson/repairs', CraftspersonRegisterRepairController::class);
// Craftsperson Repairs Routes (no resource)
Route::prefix('craftsperson/repairs')->name('craftsperson.repairs.')->group(function () {
    Route::get('/', [CraftspersonRegisterRepairController::class, 'index'])->name('index');
    Route::post('/store', [CraftspersonRegisterRepairController::class, 'store'])->name('store');
    Route::put('/update/{id}', [CraftspersonRegisterRepairController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [CraftspersonRegisterRepairController::class, 'destroy'])->name('destroy');
});
Route::post('/craftsperson/repairs/pay/{id}', [CraftspersonRegisterRepairController::class, 'pay'])->name('craftsperson.repairs.pay');
Route::post('craftsperson/repairs/{id}/pay', [CraftspersonRegisterRepairController::class, 'pay'])
    ->name('craftsperson.repairs.pay');


    use App\Http\Controllers\CraftspersonMeetingController;

Route::get('/craftsperson/meetings', [CraftspersonMeetingController::class, 'index'])
    ->name('craftsperson.meetings');

use App\Http\Controllers\CraftspersonProductsController;
Route::get('/craftsperson/products', [CraftspersonProductsController::class, 'index'])
    ->name('craftsperson.products.index');

Route::prefix('craftsperson')->middleware(['auth'])->group(function () {
    Route::post('/products', [CraftspersonProductsController::class, 'store'])->name('craftsperson.products.store');
    Route::put('/products/{product}', [CraftspersonProductsController::class, 'update'])->name('craftsperson.products.update');
    Route::delete('/products/{product}', [CraftspersonProductsController::class, 'destroy'])->name('craftsperson.products.destroy');
    Route::patch('/products/{product}/status', [CraftspersonProductsController::class, 'toggleStatus'])->name('craftsperson.products.status');
});
Route::prefix('craftsperson')->name('craftsperson.')->middleware('auth')->group(function () {
    Route::get('products', [CraftspersonProductsController::class, 'index'])->name('products.index');
    Route::post('products', [CraftspersonProductsController::class, 'store'])->name('products.store');
    Route::put('products/{product}', [CraftspersonProductsController::class, 'update'])->name('products.update');
    Route::delete('products/{product}', [CraftspersonProductsController::class, 'destroy'])->name('products.destroy');
    Route::post('products/{product}/toggle-status', [CraftspersonProductsController::class, 'toggleStatus'])->name('products.toggleStatus');
});


use App\Http\Controllers\CraftspersonConnectionsController;

Route::prefix('craftsperson')->name('craftsperson.')->group(function () {
    Route::get('/connections', [CraftspersonConnectionsController::class, 'index'])->name('connections.index');
});



use App\Http\Controllers\CraftspersonSubscriptionBillingController;

Route::get('craftsperson/subscription-billing', [CraftspersonSubscriptionBillingController::class, 'subscriptionBilling'])
    ->name('craftsperson.subscription_billing');
    // Process subscription payment

Route::middleware(['auth'])->prefix('craftsperson')->group(function () {

    // Process subscription payment
    Route::post('/subscription/pay/{subscriptionId}', [CraftspersonSubscriptionBillingController::class, 'paySubscription'])
        ->name('craftsperson.subscription.pay');

});


use App\Http\Controllers\CraftspersonPrivacySecurityController; 

Route::middleware(['auth'])->prefix('craftsperson')->group(function () {

    // Privacy & Security page
    Route::get('/privacy-security', [CraftspersonPrivacySecurityController::class, 'privacySecurity'])
        ->name('craftsperson.privacy.privacy_security');
});

Route::get('/craftsperson/privacy-security', [CraftspersonPrivacySecurityController::class, 'privacySecurity'])
    ->name('craftsperson.privacy_security');


use App\Http\Controllers\CraftspersonLearningController;

Route::middleware(['auth'])->prefix('craftsperson')->group(function () {
    
    // E-Learning route
    Route::get('/e-learning', [CraftspersonLearningController::class, 'index'])
        ->name('craftsperson.e-learning');

});


use App\Http\Controllers\BusinessRegisterRepairController;

Route::get('/business/register-repair', [BusinessRegisterRepairController::class, 'index'])
    ->name('business.register_repair');
// Business Register Repair Routes
Route::prefix('business')->group(function () {
    Route::get('/register-repair', [BusinessRegisterRepairController::class, 'index'])->name('business.register_repair');
    Route::post('/register-repair/store', [BusinessRegisterRepairController::class, 'store'])->name('business.register_repair.store');
    Route::post('/register-repair/{id}/update', [BusinessRegisterRepairController::class, 'update'])->name('business.register_repair.update');
    Route::delete('/register-repair/{id}/delete', [BusinessRegisterRepairController::class, 'destroy'])->name('business.register_repair.destroy');
});
Route::put('/business/register-repair/{id}/update', [BusinessRegisterRepairController::class, 'update'])
    ->name('business.register_repair.update');


use App\Http\Controllers\BusinessProductController;


    Route::get('/my_products', [BusinessProductController::class, 'myProducts'])->name('business.my_products');

// Store new product
    Route::post('/products/store', [BusinessProductController::class, 'store'])->name('business.products.store');

Route::prefix('business')->group(function () {
    Route::get('/my_products', [BusinessProductController::class, 'myProducts'])->name('business.products');
    Route::post('/products/store', [BusinessProductController::class, 'store'])->name('business.products.store');
});
Route::get('/business/products', [BusinessProductController::class, 'myProducts'])->name('business.products');
Route::post('/business/products', [BusinessProductController::class, 'store'])->name('business.products.store');
Route::put('/business/products/{id}', [BusinessProductController::class, 'update'])->name('business.products.update');
Route::delete('/business/products/{id}', [BusinessProductController::class, 'destroy'])->name('business.products.destroy');
Route::patch('/business/products/{id}/toggle', [BusinessProductController::class, 'toggleStatus'])->name('business.products.toggle');

use App\Http\Controllers\BusinessMeetingController;

Route::get('/business/meetings', [BusinessMeetingController::class, 'index'])
     ->name('business.meetings');


use App\Http\Controllers\BusinessConnectionController;

Route::prefix('business')->name('business.')->group(function () {
    Route::get('/connections', [BusinessConnectionController::class, 'index'])->name('connections.index');
});



use App\Http\Controllers\BusinessSubscriptionController;

Route::prefix('business')->name('business.')->group(function () {
    // Other business routes...

    // Subscription & Billing page
    Route::get('/subscription-billing', [BusinessSubscriptionController::class, 'index'])
         ->name('subscription_billing');
});

Route::post('/business/subscription/pay/{id}', [BusinessSubscriptionController::class, 'pay'])
    ->name('business.subscription.pay');

    use App\Http\Controllers\BusinessLearningController;

Route::get('/business/e-learning', [BusinessLearningController::class, 'index'])
    ->name('business.e-learning')
    ->middleware('auth'); // optional, if only authenticated users can access


    use App\Http\Controllers\BusinessPrivacyPolicyController;

Route::get('/business/privacy-security', [BusinessPrivacyPolicyController::class, 'index'])
    ->name('business.privacy_security')
    ->middleware('auth'); // optional, if only authenticated users can access
// Display Privacy & Security page
Route::get('/business/privacy-security', [BusinessPrivacyPolicyController::class, 'index'])
    ->name('business.privacy_security');

// Handle Business login (Step 1)
Route::post('/business/privacy-login', [BusinessPrivacyPolicyController::class, 'login'])
    ->name('business.privacy.login');

// Verify OTP (Step 2)
Route::post('/business/privacy-verify-otp', [BusinessPrivacyPolicyController::class, 'verifyOtp'])
    ->name('business.privacy.verifyOtp');

// Resend OTP
Route::post('/business/privacy-resend-otp', [BusinessPrivacyPolicyController::class, 'resendOtp'])
    ->name('business.privacy.resendOtp');


use App\Http\Controllers\TailorRegisterRepairController;

Route::get('/tailor/register-repair', [TailorRegisterRepairController::class, 'index'])
    ->name('tailor.register_repair');

Route::prefix('tailor')->name('tailor.')->group(function () {
    // Show the repair registration form
    Route::get('/register-repair', [TailorRegisterRepairController::class, 'index'])->name('register_repair');

    // Save the repair submission (this is the missing route)
    Route::post('/save-repair', [TailorRegisterRepairController::class, 'saveRepair'])->name('save_repair');
});
Route::put('/tailor/repairs/{id}', [TailorRegisterRepairController::class, 'update'])->name('tailor.update_repair');
Route::delete('/tailor/repairs/{id}', [TailorRegisterRepairController::class, 'destroy'])->name('tailor.delete_repair');


use App\Http\Controllers\TailorProductsController;

Route::get('/tailor/my-products', [TailorProductsController::class, 'myProducts'])
    ->name('tailor.my_products'); // This matches your Blade link

Route::prefix('tailor')->name('tailor.')->group(function () {
    Route::get('/my-products', [TailorProductsController::class, 'myProducts'])->name('my_products');
    Route::post('/products', [TailorProductsController::class, 'store'])->name('products.store');
    Route::put('/products/{id}', [TailorProductsController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [TailorProductsController::class, 'destroy'])->name('products.destroy');
    Route::post('/products/{id}/toggle-status', [TailorProductsController::class, 'toggleStatus'])->name('products.toggleStatus');
});


use App\Http\Controllers\TailorMeetingController;

Route::prefix('tailor')->name('tailor.')->group(function () {
    Route::get('/meetings', [TailorMeetingController::class, 'index'])->name('meetings');
});


use App\Http\Controllers\TailorConnectionController; // remove \Tailor\
Route::prefix('tailor')->name('tailor.')->group(function () {
    Route::get('/connections', [TailorConnectionController::class, 'index'])->name('connections'); // remove .index
});


use App\Http\Controllers\TailorSubscriptionController;

Route::prefix('tailor')->name('tailor.')->group(function () {
    // Subscription & Billing page
    Route::get('/subscription-billing', [TailorSubscriptionController::class, 'index'])
         ->name('subscription_billing');

       // Subscription payment action
    Route::post('/subscription-pay', [TailorSubscriptionController::class, 'pay'])
         ->name('subscription.pay');

    // Add payment method page (optional)
    Route::get('/subscription-payment-add', [TailorSubscriptionController::class, 'addPaymentMethod'])
         ->name('subscription.payment.add');

    // Download invoice PDF
    Route::get('/subscription-invoice-download/{invoice}', [TailorSubscriptionController::class, 'downloadInvoice'])
         ->name('subscription.invoice.download');
});


use App\Http\Controllers\TailorLearningController;

Route::prefix('tailor')->name('tailor.')->group(function () {
    // Tailor E-Learning page
    Route::get('/e-learning', [TailorLearningController::class, 'index'])
         ->name('e-learning');
});


use App\Http\Controllers\TailorPrivacyPolicyController;

Route::prefix('tailor')->name('tailor.')->group(function () {
    // Tailor Privacy & Security page
    Route::get('/privacy-security', [TailorPrivacyPolicyController::class, 'index'])
         ->name('privacy_security');
});


use App\Http\Controllers\AdminDeviceController;

Route::prefix('admin')->group(function () {
    Route::get('/devices', [AdminDeviceController::class, 'index'])->name('admin.devices');
    Route::post('/devices/store', [AdminDeviceController::class, 'store'])->name('admin.devices.store');
});
Route::get('/admin/devices/{id}', [AdminDeviceController::class, 'show'])->name('admin.devices.show');
Route::put('/admin/devices/{id}', [AdminDeviceController::class, 'update'])->name('admin.devices.update');
Route::delete('/admin/devices/{id}', [AdminDeviceController::class, 'destroy'])->name('admin.devices.destroy');
Route::patch('/admin/devices/{id}/status', [AdminDeviceController::class, 'changeStatus'])->name('admin.devices.status');
Route::get('/admin/devices', [AdminDeviceController::class, 'index'])->name('admin.devices.index');

Route::prefix('manager')->group(function () {
    Route::get('/clients', [ManagerBookingController::class, 'index'])->name('manager.clients');
    Route::post('/assign-booking', [ManagerBookingController::class, 'assignBooking'])->name('manager.assign_booking');
});


use App\Http\Controllers\ManagerDeviceController;

Route::prefix('manager')->group(function () {
    Route::get('/devices', [ManagerDeviceController::class, 'index'])->name('manager.devices');
    Route::post('/devices/store', [ManagerDeviceController::class, 'store'])->name('manager.devices.store');
});

Route::get('/manager/devices/{id}', [ManagerDeviceController::class, 'show'])->name('manager.devices.show');
Route::put('/manager/devices/{id}', [ManagerDeviceController::class, 'update'])->name('manager.devices.update');
Route::delete('/manager/devices/{id}', [ManagerDeviceController::class, 'destroy'])->name('manager.devices.destroy');
Route::patch('/manager/devices/{id}/status', [ManagerDeviceController::class, 'changeStatus'])->name('manager.devices.status');
Route::get('/manager/devices', [ManagerDeviceController::class, 'index'])->name('manager.devices.index');

use App\Http\Controllers\AdminClientController;

// Example inside admin group
Route::prefix('admin')->group(function () {
    Route::get('/clients', [AdminClientController::class, 'index'])->name('admin.clients');
});
Route::get('admin/clients', [AdminClientController::class, 'index'])->name('admin.clients');
Route::post('admin/clients/store', [AdminClientController::class, 'store'])->name('admin.clients.store');
Route::post('admin/clients/update/{id}', [AdminClientController::class, 'update'])->name('admin.clients.update');
Route::delete('admin/clients/delete/{id}', [AdminClientController::class, 'destroy'])->name('admin.clients.delete');
Route::get('/admin/clients/check-email', [AdminClientController::class, 'checkEmail']);
// Clients Activate/Deactivate
Route::post('/admin/clients/{id}/activate', [AdminClientController::class, 'activate'])->name('admin.clients.activate');
Route::post('/admin/clients/{id}/deactivate', [AdminClientController::class, 'deactivate'])->name('admin.clients.deactivate');



use App\Http\Controllers\ManagerClientsController;

Route::prefix('manager')->group(function() {
    Route::get('clients', [ManagerClientsController::class, 'index'])->name('manager.clients.index');
    Route::post('clients', [ManagerClientsController::class, 'store'])->name('manager.clients.store');
    Route::get('clients/{id}', [ManagerClientsController::class, 'show'])->name('manager.clients.show');
    Route::put('clients/{id}', [ManagerClientsController::class, 'update'])->name('manager.clients.update');
    Route::delete('clients/{id}', [ManagerClientsController::class, 'destroy'])->name('manager.clients.destroy');
    Route::patch('clients/{id}/status', [ManagerClientsController::class, 'changeStatus'])->name('manager.clients.status');
    Route::post('clients/{id}/notify', [ManagerClientsController::class, 'notify'])->name('manager.clients.notify');
});
Route::post('manager/clients/{id}/status', [ManagerClientsController::class, 'changeStatus'])->name('manager.clients.status');

use App\Http\Controllers\UpdateImageController;

Route::get('connect', [UpdateImageController::class, 'index'])->name('web.updates.images');

use App\Http\Controllers\ManagerCreateProductController;

Route::prefix('manager')->name('manager.')->group(function () {

    // Product management
    Route::get('create-products', [ManagerCreateProductController::class, 'index'])
        ->name('create_products.index');

    Route::post('create-products', [ManagerCreateProductController::class, 'store'])
        ->name('create_products.store');

    Route::put('create-products/{id}', [ManagerCreateProductController::class, 'update'])
        ->name('create_products.update');

    Route::delete('create-products/{id}', [ManagerCreateProductController::class, 'destroy'])
        ->name('create_products.destroy');

    Route::post('create-products/{id}/publish', [ManagerCreateProductController::class, 'publish'])
        ->name('create_products.publish');

    Route::post('create-products/{id}/unpublish', [ManagerCreateProductController::class, 'unpublish'])
        ->name('create_products.unpublish');
});


use App\Http\Controllers\ManagerBookingServiceController;

Route::prefix('manager')->name('manager.')->group(function() {
    // Dashboard (single page)
    Route::get('dashboard', [ManagerBookingServiceController::class, 'index'])->name('dashboard');

    // Alias route for old references
    Route::get('bookings', [ManagerBookingServiceController::class, 'index'])->name('bookings.index');

    // Bookings actions
    Route::post('bookings/assign', [ManagerBookingServiceController::class, 'assignTechnician'])->name('bookings.assign');
    Route::post('bookings/update-status', [ManagerBookingServiceController::class, 'updateBookingStatus'])->name('bookings.updateStatus');

    // Products/Services
    Route::post('products-services/store', [ManagerBookingServiceController::class, 'storeProductService'])->name('productsServices.store');
    Route::post('products-services/update', [ManagerBookingServiceController::class, 'updateProductService'])->name('productsServices.update');
    Route::post('products-services/publish', [ManagerBookingServiceController::class, 'togglePublish'])->name('productsServices.publish');
    Route::post('products-services/delete', [ManagerBookingServiceController::class, 'deleteProductService'])->name('productsServices.delete');

    // Client Services
    Route::post('client-services/update-status', [ManagerBookingServiceController::class, 'updateClientServiceStatus'])->name('clientServices.updateStatus');
});
Route::get('/businessperson/dashboard', [BusinessPersonController::class, 'index'])
     ->name('businessperson.dashboard');






// Select business type (first time)
Route::get('/register/select-type', [RegisteredUserController::class, 'selectBusinessType'])
    ->middleware('auth')
    ->name('auth.selectBusinessType');

// Save selected type
Route::post('/register/save-business-type', [RegisteredUserController::class, 'saveBusinessType'])
    ->middleware('auth')
    ->name('auth.saveBusinessType');


use App\Http\Controllers\SwitchAccountController;
//General Codes Routes

Route::middleware('auth')->group(function () {
    // Mechanic
    Route::get('/mechanic/switch-account', [SwitchAccountController::class, 'showSwitchPage'])
        ->name('mechanic.switch-account');

    // Technician
    Route::get('/technician/switch-account', [SwitchAccountController::class, 'showSwitchPage'])
        ->name('technician.switch-account');

    // Craftsperson
    Route::get('/craftsperson/switch-account', [SwitchAccountController::class, 'showSwitchPage'])
        ->name('craftsperson.switch-account');

    // Businessperson
    Route::get('/businessperson/switch-account', [SwitchAccountController::class, 'showSwitchPage'])
        ->name('businessperson.switch-account');

    // Tailor
    Route::get('/tailor/switch-account', [SwitchAccountController::class, 'showSwitchPage'])
        ->name('tailor.switch-account');

    // Client
    Route::get('/client/switch-account', [SwitchAccountController::class, 'showSwitchPage'])
        ->name('client.switch-account');

    // Switch to Mediator (generic)


    // Switch back from Mediator
    Route::get('/mediator/back', [SwitchAccountController::class, 'backFromMediator'])
        ->name('mediator.back');
});




//new
Route::middleware('auth')->group(function () {
    // Mediator switch
    Route::post('/switch-to-mediator', [SwitchAccountController::class, 'switchToMediator'])
        ->name('switch-account.to-mediator');

    // Mediator dashboard
    Route::get('/mediator/index', function () {
        return view('mediator.index');
    })->name('mediator.index');
});



Route::get('/client/switch-account', [SwitchAccountController::class, 'showSwitchPage'])
    ->name('client.switch-account');

Route::get('/mechanic/switch-account', [SwitchAccountController::class, 'showSwitchPage'])
    ->name('mechanic.switch-account');

// Manager switch account route
Route::get('/manager/switch-account', [SwitchAccountController::class, 'switchAccount'])
    ->name('manager.switch-account');





use App\Http\Controllers\DeviceRepairController;
    //
    Route::prefix('technician')->name('technician.')->group(function () {
    Route::post('devices/repair', [DeviceRepairController::class, 'repair'])->name('devices.repair');
});
// web.php
Route::prefix('technician')->name('technician.')->middleware(['auth'])->group(function () {
    Route::post('repairs', [DeviceController::class, 'repair'])->name('repairs.store');
    Route::get('repairs', [DeviceController::class, 'repairsList'])->name('repairs.index');
});
Route::post('/technician/devices/repair', [DeviceRepairController::class, 'repair'])
    ->name('technician.devices.repair');













// With issues in (Admin and Manager)

use App\Http\Controllers\Admin\RepairManagementController;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/devices/repairs', [RepairManagementController::class, 'admin'])->name('devices.repairs');
});

// Manager routes
Route::prefix('manager')->name('manager.')->group(function () {
    Route::get('devices/repairs', [RepairManagementController::class, 'managerIndex'])
        ->name('devices.repairs');
});

//End here






use App\Http\Controllers\MechanicRepairController;

Route::prefix('mechanic')->name('mechanic.')->group(function () {
    // Show all repairs page
    Route::get('devices/repairs', [MechanicRepairController::class, 'repairs'])
        ->name('repairs');
});

Route::prefix('mechanic')->name('mechanic.')->group(function () {
    Route::get('repairs', [MechanicRepairController::class, 'repairs'])->name('repairs');
    Route::post('repairs', [MechanicRepairController::class, 'store'])->name('repairs.store');
    Route::put('repairs/{id}', [MechanicRepairController::class, 'update'])->name('repairs.update');
    Route::delete('repairs/{id}', [MechanicRepairController::class, 'destroy'])->name('repairs.destroy');
    Route::post('repairs/{id}/pay', [MechanicRepairController::class, 'payRepair'])->name('repairs.pay');

});

Route::post('mechanic/repairs/pay/{repairId}', [MechanicRepairController::class, 'payRepair'])->name('mechanic.repairs.pay');


// Admin Self Register Access Link
use App\Http\Controllers\SelfRegisterController;
Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::get('self-register/access-link', [SelfRegisterController::class, 'accessLink'])
        ->name('admin.self-register.access-link');
});
Route::prefix('manager')->middleware(['auth'])->group(function () {
    Route::get('self-register/access-link', [SelfRegisterController::class, 'accessLink'])
        ->name('manager.self-register.access-link');
});

// Self-registration routes
Route::prefix('self-register')->group(function() {
    Route::get('/', [SelfRegisterController::class, 'index'])->name('self-register.index');
    Route::post('/vehicle', [SelfRegisterController::class, 'vehicle'])->name('self-register.vehicle');
    Route::post('/device', [SelfRegisterController::class, 'device'])->name('self-register.device');
    Route::post('/tailor', [SelfRegisterController::class, 'tailor'])->name('self-register.tailor');
    Route::post('/craft', [SelfRegisterController::class, 'craft'])->name('self-register.craft'); // <-- add this
});
