<?php

use App\Http\Controllers\Admin\AccommodationController as AdminAccommodationController;
use App\Http\Controllers\Admin\ActivityLogController as AdminActivityLogController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\LocationController as AdminLocationController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PlotController as AdminPlotController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\StaffController as AdminStaffController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\WarehouseController as AdminWarehouseController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CheckInQrController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Staff\BookingController as StaffBookingController;
use App\Http\Controllers\Staff\CheckInOutController as StaffCheckInOutController;
use App\Http\Controllers\Staff\CustomerController as StaffCustomerController;
use App\Http\Controllers\Staff\DashboardController as StaffDashboardController;
use App\Http\Controllers\Staff\ExtensionController as StaffExtensionController;
use App\Http\Controllers\Staff\PaymentController as StaffPaymentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public / Guest Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('guest.home');
Route::post('/sewa-peralatan', [HomeController::class, 'storeEquipmentRental'])->name('guest.equipment.rent');
Route::get('/accommodation/{slug}', [HomeController::class, 'show'])->name('guest.accommodation.show');
Route::get('/about', [HomeController::class, 'about'])->name('guest.about');
Route::get('/informasi', [HomeController::class, 'info'])->name('guest.info');
Route::get('/bookings/qr/{code}.png', [CheckInQrController::class, 'image'])->name('booking.qr-image');

Route::post('/midtrans/notification', [MidtransController::class, 'notification'])->name('midtrans.notification');

Route::middleware('auth')->group(function () {
    Route::get('/explore', [HomeController::class, 'explore'])->name('guest.explore');
    Route::get('/booking', [HomeController::class, 'explore'])->name('guest.booking');
    Route::post('/booking-tempat', [HomeController::class, 'storeSpotBooking'])->name('guest.spot-booking.store');
    Route::post('/booking-order', [HomeController::class, 'checkoutBookingOrder'])->name('guest.booking.checkout');
    Route::get('/pembayaran', [HomeController::class, 'showPaymentForm'])->name('guest.payment.show');
    Route::post('/pembayaran/proses', [HomeController::class, 'processPayment'])->name('guest.payment.process');
    Route::post('/pembayaran/midtrans/status', [MidtransController::class, 'syncStatus'])->name('midtrans.status');
    Route::get('/pembayaran/menunggu', [HomeController::class, 'showPaymentWaiting'])->name('guest.payment.waiting');
});

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/register/verify', [AuthController::class, 'showVerifyRegisterOtp'])->name('register.verify-form');
    Route::post('/register/verify', [AuthController::class, 'verifyRegisterOtp'])->name('register.verify');
    Route::post('/register/resend-otp', [AuthController::class, 'resendRegisterOtp'])->name('register.resend-otp');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password/send-otp', [AuthController::class, 'sendResetOtp'])->name('password.send-otp');
    Route::get('/reset-password/verify', [AuthController::class, 'showVerifyOtpForm'])->name('password.verify-form');
    Route::post('/reset-password/verify', [AuthController::class, 'resetPasswordWithOtp'])->name('password.reset-otp');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Customer / Pengunjung Routes (Authenticated)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:user,staff,admin'])->group(function () {
    Route::get('/booking/{slug}', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking/{slug}', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/my-bookings', [BookingController::class, 'index'])->name('booking.index');
    Route::get('/my-bookings/{code}', [BookingController::class, 'show'])->name('booking.show');
    Route::post('/my-bookings/{id}/payment', [BookingController::class, 'uploadPayment'])->name('booking.payment.upload');
    Route::post('/my-bookings/{id}/cancel', [BookingController::class, 'cancel'])->name('booking.cancel');
    Route::post('/my-bookings/spot/{id}/cancel', [BookingController::class, 'cancelSpot'])->name('booking.spot.cancel');
    Route::post('/my-bookings/{id}/extend', [BookingController::class, 'extendStay'])->name('booking.extend');
    Route::post('/my-bookings/{id}/review', [BookingController::class, 'storeReview'])->name('booking.review.store');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

Route::middleware(['auth', 'role:staff,admin'])->group(function () {
    Route::get('/check-in/verify/{code}', [CheckInQrController::class, 'verify'])->name('checkin.qr.verify');
    Route::post('/check-in/verify/{code}/confirm', [CheckInQrController::class, 'confirm'])->name('checkin.qr.confirm');
});

/*
|--------------------------------------------------------------------------
| Staff Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:staff,admin'])->prefix('staff')->name('staff.')->group(function () {
    Route::get('/dashboard', [StaffDashboardController::class, 'index'])->name('dashboard');

    Route::get('/bookings', [StaffBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{id}', [StaffBookingController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{id}/verify', [StaffBookingController::class, 'verify'])->name('bookings.verify');

    Route::get('/payments', [StaffPaymentController::class, 'index'])->name('payments.index');
    Route::post('/payments/{id}/verify', [StaffPaymentController::class, 'verify'])->name('payments.verify');

    Route::get('/check-in', [StaffCheckInOutController::class, 'checkInList'])->name('checkin.index');
    Route::post('/check-in/{id}', [StaffCheckInOutController::class, 'processCheckIn'])->name('checkin.process');

    Route::get('/check-out', [StaffCheckInOutController::class, 'checkOutList'])->name('checkout.index');
    Route::post('/check-out/{id}', [StaffCheckInOutController::class, 'processCheckOut'])->name('checkout.process');

    Route::get('/extensions', [StaffExtensionController::class, 'index'])->name('extensions.index');
    Route::post('/extensions/{id}/verify', [StaffExtensionController::class, 'verify'])->name('extensions.verify');

    Route::get('/customers', [StaffCustomerController::class, 'index'])->name('customers.index');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Pesanan, Denda & Pelanggan (Figma: Pesanan Admin + Modal Inspeksi)
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::post('/orders/{type}/{id}/verify', [AdminOrderController::class, 'verifyPayment'])->name('orders.verify');
    Route::post('/orders/{type}/{id}/return', [AdminOrderController::class, 'processReturn'])->name('orders.return');
    Route::post('/orders/{type}/{id}/cancel', [AdminOrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/fines/{id}/settle', [AdminOrderController::class, 'settleFine'])->name('fines.settle');

    // Denah & Area Camping (Figma: Denah Admin / Booking)
    Route::get('/plots', [AdminPlotController::class, 'index'])->name('plots.index');
    Route::put('/plots/{id}', [AdminPlotController::class, 'update'])->name('plots.update');
    Route::post('/plots/{id}/book', [AdminPlotController::class, 'directBooking'])->name('plots.book');

    // Gudang & Inventaris Peralatan (Figma: Gudang Admin / Barang)
    Route::get('/warehouse', [AdminWarehouseController::class, 'index'])->name('warehouse.index');
    Route::post('/warehouse', [AdminWarehouseController::class, 'store'])->name('warehouse.store');
    Route::put('/warehouse/{id}', [AdminWarehouseController::class, 'update'])->name('warehouse.update');
    Route::post('/warehouse/{id}/adjust-stock', [AdminWarehouseController::class, 'adjustStock'])->name('warehouse.adjust-stock');
    Route::post('/warehouse/{id}/report-damage', [AdminWarehouseController::class, 'reportDamage'])->name('warehouse.report-damage');
    Route::post('/warehouse/{id}/resolve-damage', [AdminWarehouseController::class, 'resolveDamage'])->name('warehouse.resolve-damage');
    Route::post('/warehouse/{id}/toggle-active', [AdminWarehouseController::class, 'toggleActive'])->name('warehouse.toggle-active');
    Route::delete('/warehouse/{id}', [AdminWarehouseController::class, 'destroy'])->name('warehouse.destroy');

    Route::resource('locations', AdminLocationController::class);
    Route::resource('categories', AdminCategoryController::class);
    Route::resource('accommodations', AdminAccommodationController::class);
    Route::resource('facilities', AdminFacilityController::class);

    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{id}', [AdminUserController::class, 'show'])->name('users.show');
    Route::post('/users/{id}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle-status');

    Route::resource('staff', AdminStaffController::class);
    Route::post('/staff/{id}/toggle-status', [AdminStaffController::class, 'toggleStatus'])->name('staff.toggle-status');

    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{id}', [AdminBookingController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{id}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.update-status');

    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export-csv', [AdminReportController::class, 'exportCsv'])->name('reports.export-csv');

    Route::get('/activity-logs', [AdminActivityLogController::class, 'index'])->name('activity-logs.index');
});
