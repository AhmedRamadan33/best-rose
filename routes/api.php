<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ContactMessageController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\Auth\AuthApiController;
use App\Http\Controllers\Api\FavoriteController;

/*|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
*/


// مسارات المصادقة العامة
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthApiController::class, 'register']);
    Route::post('/login', [AuthApiController::class, 'login']);
    Route::post('/send-otp', [AuthApiController::class, 'sendOtp']);
    Route::post('/verify-otp', [AuthApiController::class, 'verifyOtp']);
    Route::post('/reset-password', [AuthApiController::class, 'resetPassword']);
    Route::post('/check-deleted-account', [AuthApiController::class, 'checkDeletedAccount']);
    Route::post('/activate-account', [AuthApiController::class, 'activateAccount']);
    Route::post('/secure-account', [AuthApiController::class, 'secureAccount']);
    Route::get('/check-token', [AuthApiController::class, 'checkToken']);
});


Route::middleware(['auth:api', 'check.user.active'])->group(function () {

    // auth Routes
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthApiController::class, 'logout']);
        Route::post('/refresh', [AuthApiController::class, 'refresh']);
        Route::get('/me', [AuthApiController::class, 'me']);
    });

    // Category Routes
    Route::prefix('categories')->group(function () {

        // التصنيفات الرئيسية
        Route::get('/roots', [CategoryController::class, 'rootCategories']);

        // شجرة التصنيفات
        Route::get('/tree', [CategoryController::class, 'tree']);

        // جميع الأبناء (متكرر)
        Route::get('/{category}/all-children', [CategoryController::class, 'allChildren']);
    });

    Route::apiResource('categories', CategoryController::class);


    // Product Routes
    Route::prefix('products')->group(function () {
        Route::get('/', [ProductController::class, 'index']);
        Route::get('/search', [ProductController::class, 'search']);

        // عرض منتج واحد (باستخدام ID أو Slug)
        Route::get('/{product}', [ProductController::class, 'show'])->where('product', '.*');
    });

    // Contact Message Route
    Route::post('/contact', [ContactMessageController::class, 'store']);

    // Profile Routes
    Route::prefix('profile')->group(function () {
        Route::get('/', [ProfileController::class, 'show']);
        Route::put('/', [ProfileController::class, 'update']);
        Route::delete('/', [ProfileController::class, 'destroy']);

        // Change password
        Route::post('/change-password', [ProfileController::class, 'changePassword']);

        // Update profile image only
        Route::post('/update-image', [ProfileController::class, 'updateProfileImage']);
    });

    Route::prefix('favorites')->group(function () {

        // إدارة المنتجات المفضلة
        Route::post('/addProduct', [FavoriteController::class, 'addFavoriteProduct']);
        Route::post('/removeProduct', [FavoriteController::class, 'removeFavoriteProduct']);
        Route::delete('/removeProduct/{productId}', [FavoriteController::class, 'removeFavoriteProduct']);
        Route::get('/getProducts', [FavoriteController::class, 'getFavoriteProducts']);

        Route::post('/addCategory', [FavoriteController::class, 'addFavoriteCategory']);
        Route::post('/removeCategory', [FavoriteController::class, 'removeFavoriteCategory']);
        Route::delete('/removeCategory/{categoryId}', [FavoriteController::class, 'removeFavoriteCategory']);
        Route::get('/getCategories', [FavoriteController::class, 'getFavoriteCategories']);
    });
});
