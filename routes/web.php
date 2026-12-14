<?php

use App\Http\Controllers\Apps\CashCategoryController;
use App\Http\Controllers\Apps\CashTransactionController;
use App\Http\Controllers\Apps\ComplaintController;
use App\Http\Controllers\Apps\DashboardController;
use App\Http\Controllers\Apps\DuesTypeController;
use App\Http\Controllers\Apps\FundController;
use App\Http\Controllers\Apps\InvoiceController;
use App\Http\Controllers\Apps\NewsCommentController;
use App\Http\Controllers\Apps\NewsController;
use App\Http\Controllers\Apps\PaymentController;
use App\Http\Controllers\Apps\UnitController;
use App\Http\Controllers\Apps\UserController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Landing page publik (berita)
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/berita/{news:slug}', [LandingController::class, 'show'])->name('landing.news.show');

// prefix "apps"
Route::prefix('apps')->group(function () {

    // middleware "auth"
    Route::group(['middleware' => ['auth']], function () {

        /*
        |----------------------------------------------------------------------
        | DASHBOARD
        |----------------------------------------------------------------------
        */
        Route::get('dashboard', DashboardController::class)
            ->middleware('permission:dashboard.view')
            ->name('apps.dashboard');

        /*
        |----------------------------------------------------------------------
        | MASTER DATA
        |----------------------------------------------------------------------
        */
        Route::resource('units', UnitController::class, ['as' => 'apps'])
            ->except(['show'])
            ->middleware('permission:units.view|units.create|units.edit|units.delete');

        Route::resource('users', UserController::class, ['as' => 'apps'])
            ->except(['show'])
            ->middleware('permission:users.view|users.create|users.edit|users.delete');

        Route::resource('funds', FundController::class, ['as' => 'apps'])
            ->except(['show', 'create', 'store', 'destroy'])
            ->middleware('permission:funds.view|funds.edit');

        /*
        |----------------------------------------------------------------------
        | KEUANGAN
        |----------------------------------------------------------------------
        */
        Route::resource('dues_types', DuesTypeController::class, ['as' => 'apps'])
            ->except(['show'])
            ->middleware('permission:dues_types.view|dues_types.create|dues_types.edit|dues_types.delete');

        Route::resource('invoices', InvoiceController::class, ['as' => 'apps'])
            ->except(['show'])
            ->middleware('permission:invoices.view|invoices.create|invoices.edit|invoices.delete');

        Route::resource('cash_categories', CashCategoryController::class, ['as' => 'apps'])
            ->except(['show'])
            ->middleware('permission:cash_categories.view|cash_categories.create|cash_categories.edit|cash_categories.delete');

        Route::resource('cash_transactions', CashTransactionController::class, ['as' => 'apps'])
            ->except(['show'])
            ->middleware('permission:cash_transactions.view|cash_transactions.create|cash_transactions.edit|cash_transactions.delete');

        Route::post('cash_transactions/{cash_transaction}/reverse', [CashTransactionController::class, 'reverse'])
            ->middleware('permission:cash_transactions.create')
            ->name('apps.cash_transactions.reverse');

        Route::post('payments/{payment}/verify', [PaymentController::class, 'verify'])
            ->middleware('permission:payments.verify')
            ->name('apps.payments.verify');

        Route::post('payments/{payment}/reject', [PaymentController::class, 'reject'])
            ->middleware('permission:payments.verify')
            ->name('apps.payments.reject');

        /*
        |----------------------------------------------------------------------
        | PEMBAYARAN (semua role; warga hanya melihat miliknya)
        |----------------------------------------------------------------------
        */
        Route::get('payments', [PaymentController::class, 'index'])
            ->middleware('permission:payments.view')
            ->name('apps.payments.index');

        Route::get('payments/create', [PaymentController::class, 'create'])
            ->middleware('permission:payments.create')
            ->name('apps.payments.create');

        Route::post('payments', [PaymentController::class, 'store'])
            ->middleware('permission:payments.create')
            ->name('apps.payments.store');

        Route::get('payments/{payment}', [PaymentController::class, 'show'])
            ->middleware('permission:payments.view')
            ->name('apps.payments.show');

        /*
        |----------------------------------------------------------------------
        | KELUHAN / COMPLAINTS
        |----------------------------------------------------------------------
        */
        Route::get('complaints', [ComplaintController::class, 'index'])
            ->middleware('permission:complaints.view')
            ->name('apps.complaints.index');

        Route::get('complaints/create', [ComplaintController::class, 'create'])
            ->middleware('permission:complaints.create')
            ->name('apps.complaints.create');

        Route::post('complaints', [ComplaintController::class, 'store'])
            ->middleware('permission:complaints.create')
            ->name('apps.complaints.store');

        Route::get('complaints/{complaint}', [ComplaintController::class, 'show'])
            ->middleware('permission:complaints.view')
            ->name('apps.complaints.show');

        Route::post('complaints/{complaint}/status', [ComplaintController::class, 'updateStatus'])
            ->middleware('permission:complaints.manage')
            ->name('apps.complaints.updateStatus');

        Route::delete('complaints/{complaint}', [ComplaintController::class, 'destroy'])
            ->middleware('permission:complaints.manage')
            ->name('apps.complaints.destroy');

        /*
        |----------------------------------------------------------------------
        | BERITA / NEWS
        |----------------------------------------------------------------------
        */
        Route::get('news', [NewsController::class, 'index'])
            ->middleware('permission:news.view')
            ->name('apps.news.index');

        Route::get('news/create', [NewsController::class, 'create'])
            ->middleware('permission:news.manage')
            ->name('apps.news.create');

        Route::post('news', [NewsController::class, 'store'])
            ->middleware('permission:news.manage')
            ->name('apps.news.store');

        Route::get('news/{news}/edit', [NewsController::class, 'edit'])
            ->middleware('permission:news.manage')
            ->name('apps.news.edit');

        Route::put('news/{news}', [NewsController::class, 'update'])
            ->middleware('permission:news.manage')
            ->name('apps.news.update');

        Route::delete('news/{news}', [NewsController::class, 'destroy'])
            ->middleware('permission:news.manage')
            ->name('apps.news.destroy');

        Route::get('news/{news}', [NewsController::class, 'show'])
            ->middleware('permission:news.view')
            ->name('apps.news.show');

        // komentar berita
        Route::post('news/{news}/comments', [NewsCommentController::class, 'store'])
            ->middleware('permission:news_comments.create')
            ->name('apps.news.comments.store');

        Route::delete('news/{news}/comments/{comment}', [NewsCommentController::class, 'destroy'])
            ->middleware('permission:news_comments.delete')
            ->name('apps.news.comments.destroy');
    });
});
