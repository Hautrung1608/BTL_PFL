<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MyBorrowingController;
use App\Http\Controllers\ReaderController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ----- Khách (chưa đăng nhập) -----
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    // Trang chủ theo vai trò
    Route::get('/', fn () => auth()->user()->isStaff()
        ? redirect()->route('dashboard')
        : redirect()->route('books.index'))->name('home');

    // ----- Admin + Thủ thư: quản lý sách, độc giả, phiếu mượn và trả sách -----
    Route::middleware('can:manage-library')->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('books', BookController::class)->except(['index', 'show']);
        Route::resource('readers', ReaderController::class);

        Route::get('borrowings/overdue', [BorrowingController::class, 'overdue'])->name('borrowings.overdue');
        Route::patch('borrowings/{borrowing}/return', [BorrowingController::class, 'returnAll'])->name('borrowings.return');
        Route::patch('borrowing-details/{detail}/return', [BorrowingController::class, 'returnDetail'])->name('borrowing-details.return');
        Route::patch('borrowing-details/{detail}/undo', [BorrowingController::class, 'undoReturn'])->name('borrowing-details.undo');
        Route::resource('borrowings', BorrowingController::class);
    });

    // ----- Chỉ Admin: quản lý toàn bộ hệ thống -----
    Route::middleware('can:admin')->group(function () {
        Route::resource('categories', CategoryController::class)->except('show');
        Route::resource('authors', AuthorController::class);
        Route::resource('users', UserController::class)->except('show');
    });

    // ----- Mọi người dùng: tra cứu sách -----
    Route::get('books', [BookController::class, 'index'])->name('books.index');
    Route::get('books/{book}', [BookController::class, 'show'])->name('books.show');

    // ----- Độc giả: lịch sử mượn của mình -----
    Route::get('my-borrowings', [MyBorrowingController::class, 'index'])
        ->middleware('can:reader')->name('my-borrowings');
});
