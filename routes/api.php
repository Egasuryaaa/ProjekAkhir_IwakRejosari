<?php

use App\Http\Controllers\API\AddressController;
use App\Http\Controllers\API\AppointmentController;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\CartController;
use App\Http\Controllers\API\CategoryController;
use App\Http\Controllers\API\FishFarmController;
use App\Http\Controllers\API\CollectorController;
use App\Http\Controllers\API\MessageController;
use App\Http\Controllers\API\NotificationController;
use App\Http\Controllers\API\OrderController;
use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\API\ReviewController;
use App\Http\Controllers\API\RoleUpgradeRequestController;
use App\Http\Controllers\API\SellerController;
use App\Http\Controllers\API\SellerInfoController;
use App\Http\Controllers\API\SellerLocationController;
use App\Http\Controllers\API\PaymentController;
use App\Http\Controllers\API\FarmerWalletController;
use App\Http\Controllers\API\CollectorWalletController;
use App\Http\Controllers\API\LegalController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

// CSRF Cookie route
Route::get('/csrf-cookie', function () {
    return response()->json(['message' => 'CSRF cookie set']);
});

// Legal pages (public - no auth required, for Play Store & Flutter)
Route::get('/legal/privacy-policy', [LegalController::class, 'privacyPolicy']);
Route::get('/legal/terms-conditions', [LegalController::class, 'termsConditions']);

// Test route
Route::get('/test-seller', function () {
    return response()->json(['message' => 'Test seller route working']);
});

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password/send-otp', [AuthController::class, 'forgotPassword']);
Route::post('/forgot-password/verify-otp', [AuthController::class, 'verifyOtp']);
Route::post('/forgot-password/reset', [AuthController::class, 'resetPassword']);

// Products
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/featured', [ProductController::class, 'featured']);
Route::get('/products/search/{keyword}', [ProductController::class, 'search']);
Route::get('/products/{product}', [ProductController::class, 'show']);

// Categories
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{category}', [CategoryController::class, 'show']);
Route::get('/categories/{category}/products', [ProductController::class, 'byCategory']);

// Reviews (public read)
Route::get('/products/{product}/reviews', [ReviewController::class, 'productReviews']);

// Seller info (public)
Route::get('/sellers/from-product', [SellerInfoController::class, 'getFromProduct']);
Route::get('/sellers/{sellerId}', [SellerInfoController::class, 'show']);



// Payment methods (public)
Route::get('/payment/methods', [PaymentController::class, 'getPaymentMethods']);
Route::get('/payment/config', [PaymentController::class, 'getPaymentConfig']);

// Seller locations (public)
Route::get('/seller-locations', [SellerLocationController::class, 'index']);
Route::get('/seller-locations/{sellerLocation}', [SellerLocationController::class, 'show']);

// Webhook endpoints (no auth required)
Route::post('/webhooks/doku', [PaymentController::class, 'handleWebhook']);
// Backward compatibility for any old webhook configs


// Alternative route for seller registration (bypass stateful middleware) - DISABLED: use role-upgrade-requests instead
// Route::post('/register-seller', [AuthController::class, 'registerAsSeller'])->middleware('auth:sanctum');

// Protected routes with API authentication
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    Route::put('/user', [AuthController::class, 'update']);
    Route::post('/user/avatar', [AuthController::class, 'updateAvatar']);
    // Route::post('/user/register-seller', [AuthController::class, 'registerAsSeller']); // DISABLED: use role-upgrade-requests instead
    Route::get('/user/profile', [AuthController::class, 'profile']);
    Route::put('/user/store-info', [AuthController::class, 'updateStoreInfo']);

    // Multi-role management (langsung, tanpa approval admin)
    // Route::post('/user/add-role', [AuthController::class, 'addRole']);
    // Route::post('/user/remove-role', [AuthController::class, 'removeRole']);

    // Role Upgrade Requests (dengan approval admin)
    Route::get('/role-upgrade-requests', [RoleUpgradeRequestController::class, 'index']);
    Route::post('/role-upgrade-requests', [RoleUpgradeRequestController::class, 'store']);
    Route::get('/role-upgrade-requests/status', [RoleUpgradeRequestController::class, 'activeStatus']);

    // Admin Withdrawals Management
    Route::get('/admin/withdrawals', [\App\Http\Controllers\API\AdminWithdrawalController::class, 'index']);
    Route::put('/admin/withdrawals/{id}/status', [\App\Http\Controllers\API\AdminWithdrawalController::class, 'updateStatus']);

    // Pickup appointments moved below to avoid duplication

    // Addresses
    Route::apiResource('addresses', AddressController::class);
    Route::put('/addresses/{address}/set-as-main', [AddressController::class, 'setAsMain']);

    // Cart routes moved to web.php for session authentication
    // Route::get('/cart', [CartController::class, 'index']);
    // Route::post('/cart', [CartController::class, 'addToCart']);
    // Route::put('/cart/{cartItem}', [CartController::class, 'updateCartItem']);
    // Route::delete('/cart/{cartItem}', [CartController::class, 'removeFromCart']);

    // Cart routes - restored for API usage
    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart', [CartController::class, 'addToCart']);
    Route::put('/cart/{cartItem}', [CartController::class, 'updateCartItem']);
    Route::delete('/cart/{cartItem}', [CartController::class, 'removeFromCart']);
    Route::delete('/cart', [CartController::class, 'clearCart']);

    // Orders
    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/orders/statistics', [OrderController::class, 'statistics']);
    Route::post('/orders/checkout', [OrderController::class, 'checkout']);
    Route::get('/orders/{orderId}', [OrderController::class, 'show']);
    Route::get('/orders/{orderId}/items', [OrderController::class, 'items']);
    Route::post('/orders/{orderId}/cancel', [OrderController::class, 'cancelOrder']);
    Route::post('/orders/{orderId}/complete', [OrderController::class, 'completeOrder']);


    Route::get('/orders/{orderId}/courier-chat-template', [OrderController::class, 'getCourierChatTemplate']);
    Route::post('/orders/check-expired', [OrderController::class, 'checkExpiredOrders']);

    // Payments
    Route::post('/payments', [PaymentController::class, 'createPayment']);
    Route::get('/payments/{paymentId}/status', [PaymentController::class, 'getPaymentStatus']);
    Route::post('/payments/{paymentId}/cancel', [PaymentController::class, 'cancelPayment']);

    // Reviews
    Route::post('/reviews', [ReviewController::class, 'store']);
    Route::put('/reviews/{review}', [ReviewController::class, 'update']);
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy']);

    // Fish Farm routes
    Route::apiResource('fish-farms', FishFarmController::class);
    Route::get('/fish-farms/{id}/available-collectors', [FishFarmController::class, 'getAvailableCollectors']);
    Route::post('/fish-farms/{id}/appointments', [FishFarmController::class, 'createAppointment']);

    // Collector routes
    Route::get('/collectors/nearest', [CollectorController::class, 'getNearestCollectors']);
    Route::get('/collectors/debug', function() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        return response()->json([
            'authenticated' => !!$user,
            'user_id' => $user?->id,
            'user_role' => $user?->getPrimaryRole(),
            'user_roles' => $user ? $user->roles()->pluck('name')->toArray() : [],
            'has_coordinates' => $user?->hasCoordinates() ?? false,
            'coordinates' => $user?->getCoordinates(),
            'is_pemilik_tambak' => $user?->isPemilikTambak() ?? false,
        ]);
    });
    Route::apiResource('collectors', CollectorController::class);
    Route::get('/collectors/statistics', [CollectorController::class, 'getCurrentUserStatistics']);
    Route::get('/collectors/{id}/pricings', [CollectorController::class, 'getPricings']);
    Route::post('/collectors/{id}/pricings/sync', [CollectorController::class, 'syncPricings']);
    Route::get('/collectors/{id}/nearby-fish-farms', [CollectorController::class, 'getNearbyFishFarms']);
    Route::get('/collectors/{id}/pending-appointments', [CollectorController::class, 'getPendingAppointments']);
    Route::put('/collectors/{id}/appointments/{appointmentId}', [CollectorController::class, 'handleAppointment']);
    Route::put('/collectors/{id}/appointments/{appointmentId}/complete', [CollectorController::class, 'completeAppointment']);
    Route::get('/collectors/{id}/statistics', [CollectorController::class, 'getStatistics']);

    // Pickup appointments
    Route::get('/appointments', [AppointmentController::class, 'index']);
    Route::post('/appointments', [AppointmentController::class, 'store']);

    // Collector pickup appointments (untuk pemilik_tambak dan pengepul) - Must come before generic routes
    Route::post('/appointments/collector', [AppointmentController::class, 'createCollectorAppointment']);
    Route::get('/appointments/collector', [AppointmentController::class, 'getCollectorAppointments']);
    Route::put('/appointments/collector/{id}/cancel', [AppointmentController::class, 'cancelCollectorAppointment']);

    // Pengepul specific routes
    Route::put('/appointments/collector/{id}/respond', [AppointmentController::class, 'respondToAppointment']);
    Route::put('/appointments/collector/{id}/complete', [AppointmentController::class, 'completeAppointment']);

    // Generic pickup appointment routes - Must come after specific routes
    Route::get('/appointments/{appointment}', [AppointmentController::class, 'show']);
    Route::put('/appointments/{appointment}', [AppointmentController::class, 'update']);
    Route::delete('/appointments/{appointment}', [AppointmentController::class, 'destroy']);
    Route::put('/appointments/{appointment}/status', [AppointmentController::class, 'updateStatus']);

    Route::post('/appointments/{id}/whatsapp-summary', [AppointmentController::class, 'sendWhatsAppSummary']);
    Route::post('/appointments/{id}/rate', [AppointmentController::class, 'rateAppointment']);

    // Farmer Wallet
    Route::get('/farmer/wallet', [FarmerWalletController::class, 'index']);
    Route::post('/farmer/wallet/withdraw', [FarmerWalletController::class, 'withdraw']);

    // Collector Wallet
    Route::get('/collector/wallet', [CollectorWalletController::class, 'index']);
    Route::post('/collector/wallet/withdraw', [CollectorWalletController::class, 'withdraw']);

    // Messages
    Route::get('/messages/cs-admin', [MessageController::class, 'getCSAdmin']);
    Route::get('/messages/{userId}', [MessageController::class, 'getConversation']);
    Route::post('/messages', [MessageController::class, 'sendMessage']);
    Route::put('/messages/{message}/read', [MessageController::class, 'markAsRead']);
    Route::get('/conversations', [MessageController::class, 'getConversations']);
    Route::get('/chat-users', [MessageController::class, 'getChatUsers']);
    Route::post('/chat/upload-image', [MessageController::class, 'uploadChatImage']);

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::put('/notifications/{notification}', [NotificationController::class, 'markAsRead']);
    Route::put('/notifications/mark-all-as-read', [NotificationController::class, 'markAllAsRead']);

    // Test seller auth route
    Route::get('/test-seller-auth', function (Request $request) {
        $user = $request->user();
        return response()->json([
            'user_id' => $user->id,
            'name' => $user->name,
            'role' => $user->getPrimaryRole(),
            'roles' => $user->roles()->pluck('name')->toArray(),
            'is_seller' => $user->isSeller()
        ]);
    });

    // Seller routes - role checking moved to controller level
    Route::prefix('seller')->group(function () {
        // Dashboard
        Route::get('/dashboard', [SellerController::class, 'dashboard']);

        // Store Info
        Route::get('/store-info', [SellerController::class, 'getStoreInfo']);

        // Bank Account Management
        Route::put('/bank-account', [SellerController::class, 'updateBankAccount']);

        // Withdrawals
        Route::post('/withdraw', [SellerController::class, 'withdraw']);

        // Products
        Route::get('/products', [ProductController::class, 'sellerProducts']);
        Route::post('/products', [ProductController::class, 'store']);
        Route::put('/products/{product}', [ProductController::class, 'update']);
        Route::delete('/products/{product}', [ProductController::class, 'destroy']);

        // Orders
        Route::get('/orders', [OrderController::class, 'sellerOrders']);
        Route::put('/orders/{orderId}/status', [OrderController::class, 'updateOrderStatus']);

        // Reviews
        Route::post('/reviews/{review}/reply', [ReviewController::class, 'reply']);

        // Pickup appointments
        Route::get('/appointments', [AppointmentController::class, 'collectorAppointments']);

        // Locations
        Route::get('/locations', [SellerLocationController::class, 'sellerLocations']);
        Route::post('/locations', [SellerLocationController::class, 'store']);
        Route::put('/locations/{sellerLocation}', [SellerLocationController::class, 'update']);
        Route::delete('/locations/{sellerLocation}', [SellerLocationController::class, 'destroy']);
    });
});



