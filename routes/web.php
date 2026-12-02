<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\DocumentExtractionController;
use App\Http\Controllers\ClassificationController;
use App\Http\Controllers\ClassificationHistoryController;
use App\Http\Controllers\DocumentAiClassificationController;
use App\Http\Controllers\DocumentReviewController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Trang chủ
|--------------------------------------------------------------------------
*/

Route::redirect('/', '/login');


/*
|--------------------------------------------------------------------------
| Các chức năng sau đăng nhập
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Hồ sơ cá nhân (Tất cả tài khoản đã đăng nhập)
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password');

    /*
    |--------------------------------------------------------------------------
    | Quản lý danh mục
    |--------------------------------------------------------------------------
    */

    // Đặt route cố định trước route động {category_id}.
    Route::middleware(['role:administrator'])->group(function () {
        Route::get('/categories/create', [CategoryController::class, 'create'])
            ->name('categories.create');

        Route::post('/categories', [CategoryController::class, 'store'])
            ->name('categories.store');

        Route::get('/categories/{category_id}/edit', [CategoryController::class, 'edit'])
            ->name('categories.edit');

        Route::put('/categories/{category_id}', [CategoryController::class, 'update'])
            ->name('categories.update');

        Route::delete('/categories/{category_id}', [CategoryController::class, 'destroy'])
            ->name('categories.destroy');
    });

    // Administrator và Document Operator được xem danh mục.
    Route::middleware(['role:administrator,document_operator'])->group(function () {
        Route::get('/categories', [CategoryController::class, 'index'])
            ->name('categories.index');

        Route::get('/categories/{category_id}', [CategoryController::class, 'show'])
            ->name('categories.show');
    });

    /*
    |--------------------------------------------------------------------------
    | Quản lý tài liệu
    |--------------------------------------------------------------------------
    */

    // Administrator và Document Operator được xem tài liệu.
    Route::middleware(['role:administrator,document_operator'])->group(function () {

        Route::get('/documents', [DocumentController::class, 'index'])
            ->name('documents.index');

        Route::get('/documents/hidden', [DocumentController::class, 'hidden'])
            ->name('documents.hidden');

        // Đặt route create trước route {document_id}.
        Route::get('/documents/create', [DocumentController::class, 'create'])
            ->middleware('role:document_operator')
            ->name('documents.create');

        Route::get('/documents/{document_id}/file', [DocumentController::class, 'viewFile'])
            ->name('documents.file');

        Route::post('/documents/{document_id}/hide', [DocumentController::class, 'hide'])
            ->name('documents.hide');

        Route::patch('/documents/{document_id}/restore', [DocumentController::class, 'restore'])
            ->name('documents.restore');

        // Route động đặt sau các route cố định.
        Route::get('/documents/{document_id}', [DocumentController::class, 'show'])
            ->name('documents.show');
    });

    // Chỉ Document Operator được cập nhật và xử lý tài liệu.
    Route::middleware(['role:document_operator'])->group(function () {

        Route::post('/documents', [DocumentController::class, 'store'])
            ->name('documents.store');

        Route::get('/documents/{document_id}/edit', [DocumentController::class, 'edit'])
            ->name('documents.edit');

        Route::put('/documents/{document_id}', [DocumentController::class, 'update'])
            ->name('documents.update');

        Route::post(
            '/documents/{document_id}/extract-content',
            [DocumentExtractionController::class, 'extract']
        )->name('documents.extract-content');

        Route::post(
            '/documents/{document_id}/classify-ai',
            [DocumentAiClassificationController::class, 'classify']
        )->name('documents.classify-ai');

        Route::post(
            '/documents/{document_id}/confirm-classification',
            [DocumentReviewController::class, 'confirm']
        )->name('documents.confirm-classification');
    });


    /*
    |--------------------------------------------------------------------------
    | Nhận dạng và phân loại AI
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:administrator,document_operator'])->group(function () {

        Route::get('/classifications', [ClassificationController::class, 'index'])
            ->name('classifications.index');

        Route::get('/classifications/{document_id}', [ClassificationController::class, 'show'])
            ->name('classifications.show');
    });


    /*
    |--------------------------------------------------------------------------
    | Lịch sử xử lý
    |--------------------------------------------------------------------------
    */

    Route::get('/classification-histories', [ClassificationHistoryController::class, 'index'])
        ->middleware('role:administrator,document_operator')
        ->name('classification-histories.index');


    /*
    |--------------------------------------------------------------------------
    | Quản lý tài khoản
    |--------------------------------------------------------------------------
    */

    // Chỉ Administrator được quản lý tài khoản.
    Route::middleware(['role:administrator'])->group(function () {

        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');

        Route::get('/users/create', [UserController::class, 'create'])
            ->name('users.create');

        Route::post('/users', [UserController::class, 'store'])
            ->name('users.store');

        Route::get('/users/{user_id}/edit', [UserController::class, 'edit'])
            ->name('users.edit');

        Route::put('/users/{user_id}', [UserController::class, 'update'])
            ->name('users.update');

        Route::delete('/users/{user_id}', [UserController::class, 'destroy'])
            ->name('users.destroy');

        Route::get('/users/{user_id}', [UserController::class, 'show'])
            ->name('users.show');
    });

});


/*
|--------------------------------------------------------------------------
| Đăng nhập, đăng xuất và đổi mật khẩu
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';