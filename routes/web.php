<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Web\PaymentPageController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\FishFarmController as AdminFishFarmController;
use App\Http\Controllers\Admin\CollectorController as AdminCollectorController;
use App\Http\Controllers\Admin\AppointmentController as AdminAppointmentController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\RoleUpgradeRequestController as AdminRoleUpgradeRequestController;
use App\Http\Controllers\Admin\WithdrawalController as AdminWithdrawalController;

/*
|--------------------------------------------------------------------------
| Web Routes - API ONLY APPROACH
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/*
|--------------------------------------------------------------------------
| ADMIN PANEL ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('admin-panel')->name('admin.')->group(function () {
    // Protected admin routes
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Users Management
        Route::resource('users', AdminUserController::class);
        Route::patch('users/{user}/toggle-ban', [AdminUserController::class, 'toggleBan'])->name('users.toggle-ban');
        Route::patch('users/{user}/toggle-suspend', [AdminUserController::class, 'toggleSuspend'])->name('users.toggle-suspend');

        // Products Management
        Route::resource('products', AdminProductController::class);

        // Orders Management
        Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');
        Route::patch('orders/{order}/payment-status', [AdminOrderController::class, 'updatePaymentStatus'])->name('orders.update-payment-status');

        // Categories Management
        Route::resource('categories', AdminCategoryController::class);

        // Fish Farms Management (Tambak Ikan)
        Route::resource('fish-farms', AdminFishFarmController::class);

        // Collectors Management (Pengepul)
        Route::resource('collectors', AdminCollectorController::class);

        // Appointments Management (Janji Penjemputan)
        Route::resource('appointments', AdminAppointmentController::class)->except(['create', 'store']);
        Route::patch('appointments/{appointment}/status', [AdminAppointmentController::class, 'updateStatus'])->name('appointments.update-status');

        // Reviews Management (Ulasan)
        Route::get('reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
        Route::get('reviews/{review}', [AdminReviewController::class, 'show'])->name('reviews.show');
        Route::post('reviews/{review}/reply', [AdminReviewController::class, 'reply'])->name('reviews.reply');
        Route::delete('reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');

        // Role Upgrade Requests Management (Pengajuan Upgrade Role)
        Route::get('role-requests', [AdminRoleUpgradeRequestController::class, 'index'])->name('role-requests.index');
        Route::get('role-requests/{roleRequest}', [AdminRoleUpgradeRequestController::class, 'show'])->name('role-requests.show');
        Route::patch('role-requests/{roleRequest}/approve', [AdminRoleUpgradeRequestController::class, 'approve'])->name('role-requests.approve');
        Route::patch('role-requests/{roleRequest}/reject', [AdminRoleUpgradeRequestController::class, 'reject'])->name('role-requests.reject');

        // Withdrawals Management (Penarikan Saldo)
        Route::get('withdrawals', [AdminWithdrawalController::class, 'index'])->name('withdrawals.index');
        Route::patch('withdrawals/{withdrawal}/approve', [AdminWithdrawalController::class, 'approve'])->name('withdrawals.approve');
        Route::patch('withdrawals/{withdrawal}/reject', [AdminWithdrawalController::class, 'reject'])->name('withdrawals.reject');

        // Customer Service Chats
        Route::get('cs', [\App\Http\Controllers\Admin\CustomerServiceController::class, 'index'])->name('cs.index');
        Route::get('cs/{userId}', [\App\Http\Controllers\Admin\CustomerServiceController::class, 'show'])->name('cs.show');
        Route::post('cs/{userId}/reply', [\App\Http\Controllers\Admin\CustomerServiceController::class, 'reply'])->name('cs.reply');
        Route::delete('cs/message/{id}', [\App\Http\Controllers\Admin\CustomerServiceController::class, 'destroy'])->name('cs.destroy');
    });
});

/*
|--------------------------------------------------------------------------
| IwakMart - E-commerce Platform untuk Marketplace Ikan
| Semua routes menggunakan API endpoints untuk konsistensi dan kemudahan
| Authentication menggunakan Laravel Sanctum
|--------------------------------------------------------------------------
*/

// ============================================================================
// PUBLIC ROUTES
// ============================================================================

// Home route - redirect to fish market (public access)
Route::get('/', function () {
    return redirect()->route('fishmarket');
})->name('home');

// Route List Documentation
Route::get('/route-list', function () {
    return view('route-list');
})->name('route-list');

// Privacy Policy (Required for Play Store)
Route::get('/privacy-policy', function () {
    $controller = new \App\Http\Controllers\API\LegalController();
    return view('privacy-policy', ['data' => $controller->getPrivacyPolicyData()]);
})->name('privacy-policy');

// Terms & Conditions (Syarat & Ketentuan)
Route::get('/terms-conditions', function () {
    $controller = new \App\Http\Controllers\API\LegalController();
    return view('terms-conditions', ['data' => $controller->getTermsConditionsData()]);
})->name('terms-conditions');

// Authentication pages (views only)
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Test page for fish farm creation
Route::get('/fish-farm-test', function () {
    return view('fish-farm-test');
})->name('fish-farm-test');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

// Logout route
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// Auth status check route (untuk frontend authentication check)
Route::get('/auth-test', function () {
    // Check session auth first
    if (Auth::check()) {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->loadMissing('roles');
        return response()->json([
            'authenticated' => true,
            'user' => $user,
            'role' => $user->getPrimaryRole(),
            'roles' => $user->getRoleNames(),
            'primary_role' => $user->getPrimaryRole(),
            'is_seller' => $user->isSeller(),
            'method' => 'session'
        ]);
    }

    // Check Sanctum token auth
    if (Auth::guard('sanctum')->check()) {
        /** @var \App\Models\User $user */
        $user = Auth::guard('sanctum')->user();
        $user->loadMissing('roles');
        return response()->json([
            'authenticated' => true,
            'user' => $user,
            'role' => $user->getPrimaryRole(),
            'roles' => $user->getRoleNames(),
            'primary_role' => $user->getPrimaryRole(),
            'is_seller' => $user->isSeller(),
            'method' => 'token'
        ]);
    }

    // Check for token in cookie
    $token = request()->cookie('auth_token');
    if ($token) {
        request()->headers->set('Authorization', 'Bearer ' . $token);
        if (Auth::guard('sanctum')->check()) {
            /** @var \App\Models\User $user */
            $user = Auth::guard('sanctum')->user();
            $user->loadMissing('roles');
            return response()->json([
                'authenticated' => true,
                'user' => $user,
                'role' => $user->getPrimaryRole(),
                'roles' => $user->getRoleNames(),
                'primary_role' => $user->getPrimaryRole(),
                'is_seller' => $user->isSeller(),
                'method' => 'cookie_token'
            ]);
        }
    }

    return response()->json([
        'authenticated' => false,
        'user' => null,
        'method' => 'none'
    ]);
})->name('auth.test');

// Payment result pages - public access (no auth required untuk redirect dari Xendit)
Route::get('/payment/success', [PaymentPageController::class, 'success'])->name('payment.success');
Route::get('/payment/failed', [PaymentPageController::class, 'failed'])->name('payment.failed');
Route::get('/payment/pending', [PaymentPageController::class, 'pending'])->name('payment.pending');

// ============================================================================
// PUBLIC ACCESS ROUTES - Fish Market & Product Browsing
// ============================================================================

// Fish Market - Main page (public access, no login required)
Route::get('/fishmarket', function () {
    return view('fishmarket.index');
})->name('fishmarket');

// Product browsing - public access
Route::get('/products', function () {
    return view('products.index');
})->name('products');

// Product detail view - public access
Route::get('/product/{productId}', function ($productId) {
    return view('user.product.detail', compact('productId'));
})->name('product.detail');

// Cart page - requires auth (checked via JS)
Route::get('/cart', function () {
    return view('user.cart.index');
})->name('cart');

// Checkout page
Route::get('/checkout', function () {
    return view('user.checkout.index');
})->name('checkout');

// Payment instruction page
Route::get('/payment/instruction', function () {
    return view('user.payment.instruction');
})->name('payment.instruction');

// Order detail page
Route::get('/orders/{orderId}', function ($orderId) {
    return view('user.orders.show', ['orderId' => $orderId]);
})->name('orders.show');


// ============================================================================
// PROTECTED ROUTES (Semua menggunakan API endpoints dari routes/api.php)
// ============================================================================

Route::middleware(['hybrid.auth'])->group(function () {

    // Protected pages that require authentication
    Route::get('/notifications', function () {
        return view('user.notifications.index');
    })->name('notifications');



    Route::get('/profile', function () {
        return view('user.profile.index');
    })->name('profile');

    Route::get('/upgrade-role', function () {
        return view('user.upgrade-role.index');
    })->name('upgrade-role');

    Route::get('/seller/dashboard', function () {
        return view('user.seller.dashboard');
    })->name('seller.dashboard');

    Route::get('/collector/dashboard', function () {
        return view('user.collector.dashboard');
    })->name('collector.dashboard');

    Route::get('/farmer/dashboard', function () {
        return view('user.farmer.dashboard');
    })->name('farmer.dashboard');





});

/*
|--------------------------------------------------------------------------
| SEMUA BUSINESS LOGIC MENGGUNAKAN API ENDPOINTS
|--------------------------------------------------------------------------
| Authentication: /api/auth/login, /api/auth/register, /api/auth/logout
| Products: /api/products/*
| Cart: /api/cart/*
| Orders: /api/orders/*
| Addresses: /api/addresses/*
| Pickup Appointments: /api/appointments/*
| Seller: /api/seller/*
|
| Semua endpoint ada di routes/api.php dengan auth:sanctum middleware
|--------------------------------------------------------------------------
*/
