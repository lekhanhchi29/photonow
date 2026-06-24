<?php

use App\Http\Controllers\Admin\CustomerDashBoardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashBoardController;
use App\Http\Controllers\Admin\PhotographerDashBoardController;
use App\Http\Controllers\Admin\ShottingController;
use App\Http\Controllers\Customer\BookingController;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Photographer\PhotographerController;
use App\Http\Controllers\Photographer\ListOfShootsController;
use App\Http\Controllers\Photographer\BookingDeliveryController;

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

// Home
Route::get('/', [HomeController::class, 'home']);
Route::get('/about', [HomeController::class, 'about']);
Route::get('/photographers', [HomeController::class, 'photographers']);
Route::get('/booking', [HomeController::class, 'booking']);
Route::get('/booking/{id}', [HomeController::class, 'booking']);
Route::get('/events/hanoi-introduce', [HomeController::class, 'eventHanoiIntroduce'])->name('events.hanoi.introduce');
Route::get('/events/hanoi-rules', [HomeController::class, 'eventHanoiRules'])->name('events.hanoi.rules');
Route::get('/events/hanoi-vote', [HomeController::class, 'eventHanoiVote'])->name('events.hanoi.vote');
Route::get('/events/hanoi-result', [HomeController::class, 'eventHanoiResult'])->name('events.hanoi.result');
Route::get('/events/tet-introduce', [HomeController::class, 'eventTetIntroduce'])->name('events.tet.introduce');
Route::get('/events/tet-rules', [HomeController::class, 'eventTetRules'])->name('events.tet.rules');
Route::get('/events/tet-vote', [HomeController::class, 'eventTetVote'])->name('events.tet.vote');
Route::get('/events/tet-result', [HomeController::class, 'eventTetResult'])->name('events.tet.result');

// Login
Route::get('login', [AuthController::class, 'login']);
Route::post('login', [AuthController::class, 'postLogin']);

// Login Google
Route::get('auth/google', [GoogleController::class, 'redirectToGoogle']);
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

// Register
Route::get('register', [AuthController::class, 'register']);
Route::get('register-customer', [AuthController::class, 'registerCustomer']);
Route::post('register-customer', [AuthController::class, 'postRegisterCustomer']);
Route::get('register-photographer', [AuthController::class, 'registerPhotographer']);
Route::post('register-photographer', [AuthController::class, 'postRegisterPhotographer']);

// Forgot password
Route::get('forgot-password', [AuthController::class, 'showForgotPasswordForm']);
Route::post('forgot-password', [AuthController::class, 'resetPassword']);

Route::group(['middleware' => 'checkLogin'], function () {
    Route::get('logout', [AuthController::class, 'logout']);

    // Group for ADMIN
    Route::group(['middleware' => 'checkLogin', 'role:' . User::ROLE_ADMIN], function () {
        Route::get('/dashboard', [DashBoardController::class, 'index']);

        // Route for customers-management
        Route::group(['prefix' => 'customers-management'], function () {
            Route::get('/index', [CustomerDashBoardController::class, 'index']);
            Route::get('/detail/{id}', [CustomerDashBoardController::class, 'detail']);
            Route::get('/delete/{id}', [CustomerDashBoardController::class, 'delete']);
        });

        // Route for photographers-management
        Route::group(['prefix' => 'photographers-management'], function () {
            Route::get('/index', [PhotographerDashBoardController::class, 'index']);
            Route::get('/detail/{id}', [PhotographerDashBoardController::class, 'detail']);
            Route::get('/delete/{id}', [PhotographerDashBoardController::class, 'delete']);
            Route::post('/store/{id}', [PhotographerDashBoardController::class, 'store']);
        });

        // Route for shotting.
        Route::group(['prefix' => 'shotting'], function () {
            Route::get('index', [ShottingController::class, 'index']);
            Route::get('processing', [ShottingController::class, 'processing']);
            Route::get('confirm', [ShottingController::class, 'confirm']);
            Route::get('completed', [ShottingController::class, 'completed']);
            Route::get('canceled', [ShottingController::class, 'canceled']);
            Route::get('detail/{id}', [ShottingController::class, 'detail']);
            Route::get('export', [ShottingController::class, 'export']);
        });

        Route::group(['prefix' => 'payment'], function () {
            Route::get('/index', [\App\Http\Controllers\Admin\PaymentController::class, 'index']);
            Route::post('/process', [\App\Http\Controllers\Admin\PaymentController::class, 'process'])->name('admin.payment.process');
            Route::get('/export', [\App\Http\Controllers\Admin\PaymentController::class, 'export'])->name('admin.payment.export');
        });
    });
    // Group for PHOTOGRAPHER
    Route::group(['middleware' => 'checkLogin:' . User::ROLE_PHOTOGRAPHER], function () {
        Route::group(['prefix' => 'photographer'], function () {

            // Profile
            Route::group(['prefix' => 'profile'], function () {
                Route::get('index', [PhotographerController::class, 'show'])->name('photographer.profile.index');
                Route::get('edit', [PhotographerController::class, 'edit'])->name('photographer.profile.edit');
                Route::post('store', [PhotographerController::class, 'update'])->name('photographer.profile.store');
                Route::post('upload-avatar', [PhotographerController::class, 'uploadAvatar'])->name('photographer.profile.upload_avatar');
                Route::post('upload-cover', [PhotographerController::class, 'uploadCover'])->name('photographer.profile.upload_cover');
                Route::post('update-info', [PhotographerController::class, 'updateProfileInfo'])->name('photographer.profile.update_info');
                Route::post('change-password', [PhotographerController::class, 'changePassword'])->name('photographer.profile.change_password');
            });
            //Booking
            Route::group(['prefix' => 'bookings'], function () {
                Route::get('/', [ListOfShootsController::class, 'index'])->name('photographer.profile.list_of_shoots');
                Route::get('/requests', [ListOfShootsController::class, 'requests'])->name('photographer.booking.requests');
                Route::post('/accept/{id}', [ListOfShootsController::class, 'accept'])->name('photographer.booking.accept');
                Route::post('/cancel/{id}', [ListOfShootsController::class, 'cancel'])->name('photographer.booking.cancel');
                Route::post('/start/{id}', [ListOfShootsController::class, 'startShooting'])->name('photographer.booking.start');
                Route::post('/finish/{id}', [ListOfShootsController::class, 'finishShooting'])->name('photographer.booking.finish');

                // Delivery
                Route::get('/delivery/{id}', [BookingDeliveryController::class, 'index'])->name('photographer.booking.delivery');
                Route::post('/delivery/{id}/preview', [BookingDeliveryController::class, 'uploadPreview'])->name('photographer.booking.delivery.preview');
                Route::post('/delivery/{id}/zip', [BookingDeliveryController::class, 'uploadZip'])->name('photographer.booking.delivery.zip');
            });

            // Portfolio
            Route::group(['prefix' => 'portfolio'], function () {
                Route::post('upload', [PhotographerController::class, 'uploadPortfolio'])->name('photographer.portfolio.upload');
                Route::get('delete/{id}', [PhotographerController::class, 'deletePortfolio'])->name('photographer.portfolio.delete');
                Route::post('delete-multiple', [PhotographerController::class, 'deleteMultiplePortfolio'])->name('photographer.portfolio.delete_multiple');
                Route::post('update-order', [PhotographerController::class, 'updateOrder'])->name('photographer.portfolio.update_order');
            });
        });
    });

    // Group for CUSTOMER
    Route::group(['middleware' => ['checkLogin', 'role:' . User::ROLE_CUSTOMER]], function () {
        // Route xử lý nhận dữ liệu gửi từ Form lên
        Route::post('/booking/submit/{id}', [BookingController::class, 'submitBooking']);

        // Buổi chụp của tôi
        Route::group(['prefix' => 'customer/bookings'], function () {
            Route::get('/', [BookingController::class, 'index'])->name('customer.booking.index');
            Route::get('/detail/{id}', [BookingController::class, 'show'])->name('customer.booking.show');
            Route::get('/deposit/{id}', [BookingController::class, 'showDeposit'])->name('customer.booking.deposit');
            Route::post('/deposit/confirm/{id}', [BookingController::class, 'confirmDeposit'])->name('customer.booking.confirm_deposit'); // Keep for fallback or remove later
            Route::post('/cancel/{id}', [BookingController::class, 'cancel'])->name('customer.booking.cancel');
            Route::post('/confirm-completed/{id}', [BookingController::class, 'confirmCompleted'])->name('customer.booking.confirm_completed');

            // PayOS routes
            Route::post('/payos-deposit/{id}', [\App\Http\Controllers\Customer\PaymentController::class, 'createDepositPayment'])->name('customer.payment.payos_deposit');
            Route::post('/payos-final/{id}', [\App\Http\Controllers\Customer\PaymentController::class, 'createFinalPayment'])->name('customer.payment.payos_final');
            Route::get('/payos/return', [\App\Http\Controllers\Customer\PaymentController::class, 'payosReturn'])->name('customer.payment.payos_return');
            Route::get('/payos/cancel', [\App\Http\Controllers\Customer\PaymentController::class, 'payosCancel'])->name('customer.payment.payos_cancel');

            // Invoice
            Route::get('/invoice/{id}', [\App\Http\Controllers\Customer\PaymentController::class, 'invoice'])->name('customer.booking.invoice');

            // Rating
            Route::post('/rating/{id}', [\App\Http\Controllers\Customer\RatingController::class, 'store'])->name('customer.booking.rating');
        });

        // Profile
        Route::group(['prefix' => 'customer/profile'], function () {
            Route::get('index', [\App\Http\Controllers\Customer\CustomerProfileController::class, 'index'])->name('customer.profile.index');
            Route::post('upload-avatar', [\App\Http\Controllers\Customer\CustomerProfileController::class, 'uploadAvatar'])->name('customer.profile.upload_avatar');
            Route::post('upload-cover', [\App\Http\Controllers\Customer\CustomerProfileController::class, 'uploadCover'])->name('customer.profile.upload_cover');
            Route::post('update-info', [\App\Http\Controllers\Customer\CustomerProfileController::class, 'updateInfo'])->name('customer.profile.update_info');
            Route::post('change-password', [\App\Http\Controllers\Customer\CustomerProfileController::class, 'changePassword'])->name('customer.profile.change_password');
            Route::post('delete-account', [\App\Http\Controllers\Customer\CustomerProfileController::class, 'deleteAccount'])->name('customer.profile.delete_account');
        });

        // Favorites
        Route::group(['prefix' => 'customer/favorites'], function () {
            Route::get('/', [\App\Http\Controllers\Customer\FavoriteController::class, 'index'])->name('customer.favorites.index');
            Route::post('/toggle', [\App\Http\Controllers\Customer\FavoriteController::class, 'toggle'])->name('customer.favorites.toggle');
        });
    });

    // Messages and Notifications (For both Photographer and Customer)
    Route::group(['prefix' => 'messages'], function () {
        Route::get('/', [\App\Http\Controllers\MessageController::class, 'index'])->name('messages.index');
        Route::get('/unread-count', [\App\Http\Controllers\MessageController::class, 'unreadCount'])->name('messages.unread_count');
        Route::get('/{id}', [\App\Http\Controllers\MessageController::class, 'show'])->name('messages.show');
        Route::post('/{id}', [\App\Http\Controllers\MessageController::class, 'store'])->name('messages.store');
    });

    Route::group(['prefix' => 'notifications'], function () {
        Route::get('/', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
        Route::get('/unread-count', [\App\Http\Controllers\NotificationController::class, 'unreadCount'])->name('notifications.unread_count');
        Route::post('/{id}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.mark_read');
    });
});

use App\Http\Controllers\GoogleAuthController;

Route::get('/google/auth', [GoogleAuthController::class, 'auth']);
Route::get('/google/callback', [GoogleAuthController::class, 'callback']);
