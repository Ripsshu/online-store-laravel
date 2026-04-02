<?php

use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PurchaseController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = Auth::user();

    if (!$user) {
        return redirect()->route('login');
    }

    if ($user->role === 'Admin') {
        return redirect()->route('admin.users.index');
    }

    if ($user->role === 'Employee') {
        return redirect()->route('products.manage');
    }

    return redirect()->route('customer.dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware(['auth'])->group(function () {

    Route::get('/products', [ProductController::class, 'index'])->name('products.index');

    Route::middleware(['role:Admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', UserManagementController::class);

        Route::get('/roles-permissions', function () {
            $roles = [
                'Admin' => [
                    'Create employee accounts',
                    'View all registered customers',
                    'Add, edit, and delete customers',
                    'Add, edit, and delete products',
                    'View roles and permissions',
                ],
                'Employee' => [
                    'Add products',
                    'Edit products',
                    'Delete products',
                ],
                'Customer' => [
                    'View available products',
                    'Buy products',
                    'View purchase history',
                ],
            ];

            return view('admin.roles', compact('roles'));
        })->name('roles');
    });

    Route::middleware(['role:Admin,Employee'])->group(function () {
        Route::get('/products/manage', [ProductController::class, 'adminIndex'])->name('products.manage');
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    });

    Route::middleware(['role:Customer'])->group(function () {
        Route::get('/shop', [CustomerController::class, 'dashboard'])->name('customer.dashboard');
        Route::post('/buy/{product}', [PurchaseController::class, 'buy'])->name('products.buy');
        Route::get('/purchase-history', [PurchaseController::class, 'history'])->name('purchase.history');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';