<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PetController;
use App\Http\Controllers\HealthRecordController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CareOptionController;
use App\Http\Controllers\AppointmentController;

// --------------------
// Public Template Routes
// --------------------
Route::get('/', fn() => view('website.index'))->name('index');
Route::get('/about', fn() => view('website.about'))->name('about');
Route::get('/blog', fn() => view('website.blog'))->name('blog');
Route::get('/blog_single', fn() => view('website.blog-single'))->name('blog.single');
Route::get('/contact', fn() => view('website.contact'))->name('contact');
Route::get('/gallery', fn() => view('website.gallery'))->name('gallery');
Route::get('/pricing', fn() => view('website.pricing'))->name('pricing');
Route::get('/services', fn() => view('website.services'))->name('services');
Route::get('/vet', fn() => view('website.vet'))->name('vet');

// --------------------
// Auth Routes
// --------------------
Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register.form');
Route::post('/register', [RegisterController::class, 'register'])->name('register');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// --------------------
// Dashboard with Role Check
// --------------------
Route::get('/dashboard', function () {
    $user = Auth::user();
    if (!$user) {
        return redirect()->route('login.form');
    }

    if ($user->role == 9) {
        return view('dashboard.admin');
    } elseif ($user->role == 1) {
        return view('dashboard.vet');
    } else {
        return view('dashboard.owner');
    }
})->name('dashboard')->middleware('auth');

// --------------------
// Authenticated Routes
// --------------------
Route::middleware(['auth'])->group(function () {

    // Pets CRUD
    Route::resource('pets', PetController::class);

    // Documents CRUD
    Route::resource('documents', DocumentController::class);

    // Owner Dashboard
    Route::get('/ownerdashboard', [DashboardController::class, 'ownerDashboard'])->name('ownerdashboard');

    // Products
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');

    // Care Options
    Route::get('care-options', [CareOptionController::class, 'index'])->name('care.index');

    // Health Records (nested under pets)
    Route::prefix('pets/{pet}')->group(function() {
        Route::get('health-records', [HealthRecordController::class, 'index'])->name('pets.health.index');
        Route::get('health-records/create', [HealthRecordController::class, 'create'])->name('pets.health.create');
        Route::post('health-records', [HealthRecordController::class, 'store'])->name('pets.health.store');
        Route::get('health-records/{healthRecord}/edit', [HealthRecordController::class, 'edit'])->name('pets.health.edit');
        Route::put('health-records/{healthRecord}', [HealthRecordController::class, 'update'])->name('pets.health.update');
        Route::delete('health-records/{healthRecord}', [HealthRecordController::class, 'destroy'])->name('pets.health.destroy');
    });

    // Appointments
    Route::prefix('dashboard')->name('dashboard.')->group(function () {
        Route::get('appointments', [AppointmentController::class, 'index'])->name('appointments.index');
        Route::get('appointments/create', [AppointmentController::class, 'create'])->name('appointments.create');
        Route::post('appointments', [AppointmentController::class, 'store'])->name('appointments.store');
    });
});

// --------------------
// Role-Specific Dashboards
// --------------------
Route::get('/admin', fn() => view('dashboard.admin'))
     ->middleware(['auth', 'role:9'])
     ->name('admin.dashboard');

Route::get('/vetdashboard', fn() => view('dashboard.vet'))
     ->middleware(['auth', 'role:1'])
     ->name('vet.dashboard');

Route::get('/ownerdashboard', [DashboardController::class,'ownerDashboard'])
     ->middleware(['auth','role:0'])
     ->name('owner.dashboard');
