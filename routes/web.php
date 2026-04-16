<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ServiceRequestController;
use App\Http\Controllers\Admin\ProviderController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ProfileController;

// Provider Controllers
use App\Http\Controllers\Provider\ProviderController as ProviderDashboardController;
use App\Http\Controllers\Provider\ProfileController as ProviderProfileController;
use App\Http\Controllers\Provider\BookingController as ProviderBookingController;
use App\Http\Controllers\Provider\EarningsController;
use App\Http\Controllers\Provider\AvailabilityController;
use App\Http\Controllers\Provider\ServiceController;
use App\Http\Controllers\Provider\ProposalController;
use App\Http\Controllers\Provider\ReviewController;
use App\Http\Controllers\Provider\SettingsController;

use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/category/{slug}', [HomeController::class, 'category'])->name('category.show');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'sendContact'])->name('contact.send');
Route::get('/faqs', [HomeController::class, 'faqs'])->name('faqs');
Route::get('/how-it-works', [HomeController::class, 'howItWorks'])->name('how-it-works');
Route::get('/terms', [HomeController::class, 'terms'])->name('terms');
Route::get('/privacy', [HomeController::class, 'privacy'])->name('privacy');
Route::get('/search', [SearchController::class, 'query'])->name('search');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/book/{type}', [BookingController::class, 'create'])->name('book.create');
    Route::post('/book/{type}', [BookingController::class, 'store'])->name('book.store');

    // Authenticated Provider Profile access
    Route::get('/provider/{id}', [HomeController::class, 'providerProfile'])
        ->name('provider.profile')
        ->where('id', '[0-9]+');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    
    // User Management
    Route::get('/users', [AdminController::class, 'users'])->name('users.index');
    Route::get('/users/create', [AdminController::class, 'createUser'])->name('users.create');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{id}/edit', [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('users.delete');
    Route::post('/users/{id}/role', [AdminController::class, 'changeUserRole'])->name('users.change-role');

    // Category Management
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    Route::post('/categories/{id}/toggle', [CategoryController::class, 'toggleStatus'])->name('categories.toggle');

    // Service Request Management
    Route::get('/services', [ServiceRequestController::class, 'index'])->name('services.index');
    Route::get('/services/{id}', [ServiceRequestController::class, 'show'])->name('services.show');
    Route::post('/services/{id}/status', [ServiceRequestController::class, 'updateStatus'])->name('services.update-status');
    Route::post('/services/{id}/assign', [ServiceRequestController::class, 'assignProvider'])->name('services.assign');
    Route::delete('/services/{id}', [ServiceRequestController::class, 'destroy'])->name('services.destroy');

    // Provider Management
    Route::get('/providers', [ProviderController::class, 'index'])->name('providers.index');
    Route::get('/providers/pending', [ProviderController::class, 'pending'])->name('providers.pending');
    Route::get('/providers/{id}', [ProviderController::class, 'show'])->name('providers.show');
    Route::post('/providers/{id}/approve', [ProviderController::class, 'approve'])->name('providers.approve');
    Route::post('/providers/{id}/reject', [ProviderController::class, 'reject'])->name('providers.reject');
    Route::post('/providers/{id}/toggle-availability', [ProviderController::class, 'toggleAvailability'])->name('providers.toggle-availability');

    // Booking Management
    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/calendar', [AdminBookingController::class, 'calendar'])->name('bookings.calendar');
    // Task requested show before toggle/status, so I'll follow that structure.
    Route::get('/bookings/{id}', [AdminBookingController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{id}/cancel', [AdminBookingController::class, 'cancel'])->name('bookings.cancel');
    Route::post('/bookings/{id}/reschedule', [AdminBookingController::class, 'reschedule'])->name('bookings.reschedule');
    Route::post('/bookings/{id}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.update-status');
    Route::delete('/bookings/{id}', [AdminBookingController::class, 'destroy'])->name('bookings.destroy');

    // Payment Tracking
    Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/stats', [AdminPaymentController::class, 'stats'])->name('payments.stats');
    Route::get('/payments/export/{format}', [AdminPaymentController::class, 'export'])->name('payments.export');
    Route::get('/payments/{id}', [AdminPaymentController::class, 'show'])->name('payments.show');
    Route::post('/payments/{id}/refund', [AdminPaymentController::class, 'refund'])->name('payments.refund');
});

// Role-based dashboard redirection
Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($user->role === 'provider') {
        return redirect()->route('provider.dashboard');
    } elseif ($user->role === 'customer') {
        return redirect()->route('customer.dashboard');
    }
    return redirect()->route('home');
})->middleware(['auth', 'verified'])->name('dashboard');

// Customer Routes
Route::middleware(['auth'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Customer\CustomerController::class, 'dashboard'])->name('dashboard');
    
    // Profiles
    Route::get('/profile', [\App\Http\Controllers\Customer\ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/edit', [\App\Http\Controllers\Customer\ProfileController::class, 'edit'])->name('profile.edit');
    
    // Service Requests
    Route::get('/services', [\App\Http\Controllers\Customer\ServiceRequestController::class, 'index'])->name('services.index');
    Route::get('/services/create', [\App\Http\Controllers\Customer\ServiceRequestController::class, 'create'])->name('services.create');
    Route::post('/services', [\App\Http\Controllers\Customer\ServiceRequestController::class, 'store'])->name('services.store');

    // Bookings
    Route::get('/bookings', [\App\Http\Controllers\Customer\BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{id}', [\App\Http\Controllers\Customer\BookingController::class, 'show'])->name('bookings.show');

    // Payments
    Route::get('/payments', [\App\Http\Controllers\Customer\PaymentController::class, 'index'])->name('payments.index');

    // Reviews
    Route::get('/reviews', [\App\Http\Controllers\Customer\ReviewController::class, 'index'])->name('reviews.index');
    Route::get('/reviews/{booking_id}/create', [\App\Http\Controllers\Customer\ReviewController::class, 'create'])->name('reviews.create');
});

// Provider Routes
Route::middleware(['auth', 'provider'])->prefix('provider')->name('provider.')->group(function () {
    Route::get('/dashboard', [ProviderDashboardController::class, 'dashboard'])->name('dashboard');
    
    // Profile
    Route::get('/profile', [ProviderProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/edit', [ProviderProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProviderProfileController::class, 'update'])->name('profile.update');
    
    // Bookings
    Route::get('/bookings', [ProviderBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/calendar', [ProviderBookingController::class, 'calendar'])->name('bookings.calendar');
    Route::get('/bookings/{id}', [ProviderBookingController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{id}/status', [ProviderBookingController::class, 'updateStatus'])->name('bookings.update-status');
    
    // Earnings
    Route::get('/earnings', [EarningsController::class, 'index'])->name('earnings.index');
    Route::get('/earnings/history', [EarningsController::class, 'history'])->name('earnings.history');
    Route::post('/earnings/request-payout', [EarningsController::class, 'requestPayout'])->name('earnings.payout');
    
    // Availability
    Route::get('/availability', [AvailabilityController::class, 'index'])->name('availability.index');
    Route::post('/availability', [AvailabilityController::class, 'update'])->name('availability.update');
    Route::post('/availability/toggle', [AvailabilityController::class, 'toggle'])->name('availability.toggle');
    
    // Service Requests
    Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
    Route::post('/services/{id}/proposal', [ServiceController::class, 'submitProposal'])->name('services.proposal');
    
    // Proposals
    Route::get('/proposals', [ProposalController::class, 'index'])->name('proposals.index');
    
    // Reviews
    Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::post('/reviews/{id}/respond', [ReviewController::class, 'respond'])->name('reviews.respond');

    // Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
});



Route::post('/newsletter', [NewsletterController::class, 'store'])->name('newsletter.store');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

require __DIR__.'/auth.php';
