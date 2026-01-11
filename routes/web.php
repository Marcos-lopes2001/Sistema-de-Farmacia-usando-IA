<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\StockController;
use App\Http\Middleware\CheckRole;
use App\Http\Middleware\AutoLogoutOnLogin;

// Controller do vendedor
use App\Http\Controllers\Vendedor\VendedorController;

/*
|--------------------------------------------------------------------------
| Página Inicial
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    if (Auth::check()) {
        return match (Auth::user()->role) {
            'admin'    => redirect()->route('admin.dashboard'),
            'vendedor' => redirect()->route('vendedor.dashboard'),
            default    => redirect()->route('dashboard'),
        };
    }
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Login
|--------------------------------------------------------------------------
*/
Route::get('/login', function () {
    return view('auth.login');
})->name('login')->middleware(AutoLogoutOnLogin::class);

/*
|--------------------------------------------------------------------------
| Rotas Autenticadas (Dashboard genérico + Perfil)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', function () {
        return match (Auth::user()->role) {
            'admin'    => redirect()->route('admin.dashboard'),
            'vendedor' => redirect()->route('vendedor.dashboard'),
            default    => abort(403),
        };
    })->name('dashboard');

    Route::prefix('profile')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });
});

/*
|--------------------------------------------------------------------------
| ROTAS ADMIN
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', CheckRole::class . ':admin'])
    ->group(function () {

    // Dashboard
    Route::get('/dashboard', fn() => view('admin.dashboard'))->name('dashboard');

    // Produtos
    Route::get('/products', [ProductController::class, 'index'])->name('products');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    // Stock
    Route::get('/stock', [StockController::class, 'index'])->name('stock');
    Route::post('/stock', [StockController::class, 'store'])->name('stock.store');
    Route::put('/stock/{stock}', [StockController::class, 'update'])->name('stock.update');
    Route::delete('/stock/{stock}', [StockController::class, 'destroy'])->name('stock.destroy');

    // Produtos a expirar
    Route::get('/expiring', fn() => view('admin.expiring'))->name('expiring');

    // Vendas
    Route::get('/sales', fn() => view('admin.sales'))->name('sales');

    // Lucro
    Route::get('/profit', fn() => view('admin.profit'))->name('profit');

    // Relatório de vendas
    Route::get('/sales-report', fn() => view('admin.sales-report'))->name('sales.report');

    // Fluxo de caixa
    Route::get('/cashflow', fn() => view('admin.cashflow'))->name('cashflow');

    // Contas a pagar / receber
    Route::get('/accounts', fn() => view('admin.accounts'))->name('accounts');

    // Usuários
    Route::get('/users', [UserController::class, 'index'])->name('users');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    // Fornecedores
    Route::get('/suppliers', [SupplierController::class, 'index'])->name('suppliers');
    Route::post('/suppliers', [SupplierController::class, 'store'])->name('suppliers.store');
    Route::put('/suppliers/{supplier}', [SupplierController::class, 'update'])->name('suppliers.update');
    Route::delete('/suppliers/{supplier}', [SupplierController::class, 'destroy'])->name('suppliers.destroy');

    // Categorias
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    // Sobre mim
    Route::get('/about', fn() => view('admin.about'))->name('about');
});

/*
|--------------------------------------------------------------------------
| ROTAS VENDEDOR
|--------------------------------------------------------------------------
*/
Route::prefix('vendedor')
    ->name('vendedor.')
    ->middleware(['auth', CheckRole::class . ':vendedor'])
    ->group(function () {

    // Dashboard do vendedor
    Route::get('/dashboard', [VendedorController::class, 'dashboard'])->name('dashboard');

    // Produtos do vendedor
    Route::get('/produtos', [VendedorController::class, 'produtosIndex'])->name('produtos.index');
    Route::get('/produtos/{produto}', [VendedorController::class, 'produtosShow'])->name('produtos.show');

    // Vendas do vendedor
    Route::get('/vendas', [VendedorController::class, 'vendasIndex'])->name('vendas.index');
    Route::get('/vendas/create', [VendedorController::class, 'vendasCreate'])->name('vendas.create');
    Route::get('/vendas/{venda}', [VendedorController::class, 'vendasShow'])->name('vendas.show');
    Route::post('/vendas', [VendedorController::class, 'vendasStore'])->name('vendas.store');
});

/*
|--------------------------------------------------------------------------
| Logout Seguro
|--------------------------------------------------------------------------
*/
Route::post('/logout', function (Request $request) {

    $userId = Auth::id();
    Auth::logout();

    if (config('session.driver') === 'database' && $userId) {
        DB::table('sessions')->where('user_id', $userId)->delete();
    }

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->name('logout');

/*
|--------------------------------------------------------------------------
| Rotas Fortify
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';
