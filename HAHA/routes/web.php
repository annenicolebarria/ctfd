<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Admin\Orders\Index as AdminOrdersIndex;
use App\Livewire\Admin\Orders\ProductSales;
use App\Livewire\Admin\Pages\ContactUs as PagesContactUs;
use App\Livewire\Admin\Pages\Dashboard;
use App\Livewire\Admin\Pages\Profile as PagesProfile;
use App\Livewire\Admin\Products\Index as AdminProductsIndex;
use App\Livewire\Admin\Users\Index as UsersIndex;

// Include debug routes
require_once __DIR__ . '/debug.php';
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Auth\ResetPassword;
use App\Livewire\Auth\Verification;
use App\Livewire\NormalView\Carts\Index;
use App\Livewire\NormalView\Favorites\Index as FavoritesIndex;
use App\Livewire\NormalView\Orders\Index as OrdersIndex;
use App\Livewire\NormalView\Orders\RecentOrders;
use App\Livewire\NormalView\Pages\About;
use App\Livewire\NormalView\Pages\ContactUs;
use App\Livewire\NormalView\Pages\Home;
use App\Livewire\NormalView\Pages\Testimonials;
use App\Livewire\NormalView\Pages\TermsAndConditions;
use App\Livewire\NormalView\Pages\Profile;
use App\Livewire\NormalView\Products\Index as ProductsIndex;
use App\Livewire\NormalView\Products\ViewOnly;
use App\Livewire\Admin\ProductionTracker;
use App\Livewire\Admin\SalesHistoryIndex;
use App\Http\Controllers\Admin\SalesHistoryController;
use App\Http\Controllers\Admin\ProductSalesController;
use App\Http\Controllers\User\OrderSofController;
use App\Http\Controllers\OrderDetailsController;
use App\Http\Controllers\Admin\OrderDetailsController as AdminOrderDetailsController;
use App\Livewire\NormalView\Orders\ReturnRequestForm;
use App\Livewire\Admin\FinishedGoodsChecker;
use App\Livewire\Admin\TimeCalculator;
use App\Livewire\Admin\ProductionSummaryPage;

Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/production-summary', ProductionSummaryPage::class)
        ->name('admin.production-summary');
});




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

Route::get('/profile', function () {
    return view('profile');  // This can be any Blade view you want
});

Route::get('/login', Login::class)->name('login');
Route::get('/register', Register::class);

// Traditional logout route as fallback
Route::post('/logout', function () {
    Auth::logout();
    session()->invalidate();
    session()->regenerateToken();
    return redirect('/login');
})->name('logout');

// GET logout route as additional fallback
Route::get('/logout', function () {
    Auth::logout();
    session()->invalidate();
    session()->regenerateToken();
    return redirect('/login');
})->name('logout.get');

Route::get('/', Home::class);
Route::get('/about-us', About::class);
Route::get('/testimonials', Testimonials::class);
Route::get('/feedbacks', ContactUs::class);
Route::get('/view-products', ViewOnly::class);
Route::get('/terms-and-conditions', TermsAndConditions::class);
Route::get('/reset-password', ResetPassword::class)->name('password.reset');

Route::group(['middleware' => ['auth', 'verified']], function () {
    Route::get('/products', ProductsIndex::class);
    Route::get('/profile', Profile::class);
    Route::get('/orders', OrdersIndex::class)->name('orders');
    Route::get('/orders/return/{orderId}', ReturnRequestForm::class)
        ->middleware(['auth', 'verified'])
        ->name('orders.return-request');


    Route::get('/favorites', FavoritesIndex::class);
    Route::get('/recent-orders', RecentOrders::class);
    Route::get('/carts', Index::class);
    Route::get('/notifications', \App\Livewire\Notifications\Index::class)->name('notifications');
    Route::get('/orders/{order}/sof-pdf', [OrderSofController::class, 'downloadSofPdf'])->name('user.orders.sof-pdf');
    Route::get('/orders/{order}/details', [OrderDetailsController::class, 'show'])->name('orders.details');

    Route::post('/orders/{orderId}/cancel', [OrderDetailsController::class, 'cancelOrder'])->name('orders.cancel');
    Route::get('/test-cancel/{orderId}', [OrderDetailsController::class, 'testCancel'])->name('test.cancel');
    // 🟩 ADD THIS BELOW
    Route::post('/orders/return/{orderId}', [OrderDetailsController::class, 'submitReturnRequest'])
        ->name('orders.submitReturn');
});

Route::group(['middleware' => ['auth', 'role:courier_admin']], function () {
    Route::get('/courier/dashboard', \App\Livewire\Courier\Dashboard::class)->name('courier.dashboard');
});

Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {

    // Core admin pages
    Route::get('/dashboard', Dashboard::class)->name('admin.dashboard');
    Route::get('/feedbacks', PagesContactUs::class)->name('admin.feedbacks');
    Route::get('/profile', PagesProfile::class)->name('admin.profile');

    // ✅ Time Calculator (with jobOrderId) – dito na siya nakasaloob
    Route::get('/time-calculator/{jobOrderId}', \App\Livewire\Admin\TimeCalculator::class)
        ->name('admin.time-calculator');

    // ✅ Finished Goods – dinala natin dito
    Route::get('/finished-goods', FinishedGoodsChecker::class)->name('admin.finished-goods');

    Route::get('/users', UsersIndex::class)->name('admin.users');
    Route::get('/products', AdminProductsIndex::class)->name('admin.products');
    Route::get('/orders', \App\Livewire\Admin\Orders\Index::class)->name('admin.orders');
    Route::get('/product-sales', ProductSales::class)->name('admin.product-sales');
    Route::get('/sales-history', [SalesHistoryController::class, 'index'])->name('admin.sales-history');
    Route::get('/product-sales/{order}/sof-pdf', [ProductSalesController::class, 'downloadSofPdf'])->name('admin.product-sales.sof-pdf');
    Route::get('/raw-materials', App\Livewire\Admin\RawMaterials\Index::class)->name('admin.raw-materials');
    Route::get('/returns', App\Livewire\Admin\Returns\Index::class)->name('admin.returns');
    Route::get('/returns/{orderId}', App\Livewire\Admin\Returns\View::class)->name('admin.returns.view');
    Route::get('/orders/{order}/details', [AdminOrderDetailsController::class, 'show'])->name('admin.orders.details');
    Route::get('/orders/{order}/couriers', App\Livewire\Admin\Orders\Couriers::class)->name('admin.orders.couriers');
    Route::get('/job-orders', App\Livewire\Admin\JobOrders\Index::class)->name('admin.job-orders');
    Route::get('/production-ticket/create', App\Livewire\Admin\ProductionTicket\Create::class)->name('admin.production-ticket.create');
    Route::get('/production-ticket/{jobOrder}/edit', App\Livewire\Admin\ProductionTicket\Create::class)->name('admin.production-ticket.edit');
    Route::get('/suppliers', App\Livewire\Admin\Suppliers\Index::class)->name('admin.suppliers');
    Route::get('/purchase-orders', App\Livewire\Admin\PurchaseOrders\Index::class)->name('admin.purchase-orders');
    Route::get('/out-of-stock-tracker', App\Livewire\Admin\OutOfStockTracker::class)->name('admin.out-of-stock-tracker');
    Route::get('/audit-logs', App\Livewire\Admin\AuditLogs\Index::class)->name('admin.audit-logs');
    Route::get('/performance-tracker', function () {
        return redirect('/admin/performance-report?tab=tracker');
    })->name('admin.performance-tracker');
    Route::get('/performance-report', App\Livewire\Admin\PerformanceManagement::class)->name('admin.performance-report');

    // Quality Control Routes
    Route::get('/quality-control/analytics', App\Livewire\Admin\QualityControl\Analytics::class)->name('admin.quality-control.analytics');
    Route::get('/quality-control/issues', App\Livewire\Admin\QualityControl\Issues::class)->name('admin.quality-control.issues');

    // Dashboard Export Routes
    Route::get('/dashboard/export/pdf', [\App\Http\Controllers\DashboardExportController::class, 'exportPdf'])->name('admin.dashboard.export.pdf');
    Route::get('/dashboard/export/excel', [\App\Http\Controllers\DashboardExportController::class, 'exportExcel'])->name('admin.dashboard.export.excel');


});

Route::get('/download/{filename}', function ($filename) {
    // Try different possible locations for the file
    $possiblePaths = [
        public_path('images/' . $filename),
        storage_path('app/public/returns/' . $filename),
        storage_path('app/public/cancellations/' . $filename),
        storage_path('app/public/profile/' . $filename),
        storage_path('app/public/product/' . $filename),
    ];

    foreach ($possiblePaths as $path) {
        if (file_exists($path)) {
            return response()->download($path);
        }
    }

    abort(404, 'File not found: ' . $filename);
})->name('file.download');

// Specific route for return media files
Route::get('/download/return/{filename}', function ($filename) {
    $path = storage_path('app/public/returns/' . $filename);
    if (file_exists($path)) {
        return response()->download($path);
    }
    abort(404, 'Return file not found: ' . $filename);
})->name('file.download.return');

Route::get('/test-auto-suggestion', function () {
    return view('test-auto-suggestion');
});

// Cart API Routes for AJAX requests
Route::middleware(['auth'])->group(function () {
    Route::post('/cart/increase/{id}', function ($id) {
        try {
            $cart = \App\Models\Cart::where('user_id', auth()->id())
                ->where('id', $id)
                ->with('product')
                ->first();

            if (!$cart) {
                return response()->json(['success' => false, 'message' => 'Cart item not found']);
            }

            $newQuantity = $cart->quantity + 1;

            if ($newQuantity > $cart->product->product_stock) {
                return response()->json(['success' => false, 'message' => 'Insufficient stock']);
            }

            $cart->update(['quantity' => $newQuantity]);

            return response()->json(['success' => true, 'message' => 'Quantity updated']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error updating quantity']);
        }
    });

    Route::post('/cart/decrease/{id}', function ($id) {
        try {
            $cart = \App\Models\Cart::where('user_id', auth()->id())
                ->where('id', $id)
                ->first();

            if (!$cart) {
                return response()->json(['success' => false, 'message' => 'Cart item not found']);
            }

            $updatedQuantity = $cart->quantity - 1;

            if ($updatedQuantity > 0) {
                $cart->update(['quantity' => $updatedQuantity]);
                return response()->json(['success' => true, 'message' => 'Quantity updated']);
            } else {
                $cart->delete();
                return response()->json(['success' => true, 'message' => 'Item removed from cart']);
            }
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error updating quantity']);
        }
    });

    Route::post('/cart/delete/{id}', function ($id) {
        try {
            $cart = \App\Models\Cart::where('user_id', auth()->id())
                ->where('id', $id)
                ->first();

            if (!$cart) {
                return response()->json(['success' => false, 'message' => 'Cart item not found']);
            }

            $cart->delete();

            return response()->json(['success' => true, 'message' => 'Item removed from cart']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error deleting item']);
        }
    });
});

