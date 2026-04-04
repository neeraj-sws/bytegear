<?php
use App\Http\Controllers\Admin\{AuthController,UserController};
use App\Livewire\Admin\{BlockSerialNumber, ClaimController, Customers, ClaimUserController, CurrierController, EdmCategoryController, EdmController, OrdersController, PrimaryOrderController, ProductCategoryController, ProductController, ReceiptController, ResetPasswordController, SalesPersonController, SettingController};
use App\Livewire\Admin\Distributor\{AddDistributorController, DistributorController};
use App\Livewire\Admin\ProductStock\AddJobcardController;
use App\Livewire\Admin\ProductStock\AddSupplierJobcardController;
use App\Livewire\Admin\ProductStock\AllStockHistoryController;
use App\Livewire\Admin\ProductStock\AllStockSupplierHistoryController;
use App\Livewire\Admin\ProductStock\DeliveredJobcardController;
use App\Livewire\Admin\ProductStock\EditJobcardController;
use App\Livewire\Admin\ProductStock\JobcardController;
use App\Livewire\Admin\ProductStock\JobcardStockHistoryController;
use App\Livewire\Admin\ProductStock\PendingJobcardController;
use App\Livewire\Admin\ProductStock\TransitJobcardController;
use App\Livewire\Admin\ProductStock\ServiceCenterProductHistoryController;
use App\Livewire\Admin\ServiceCenter\{ActiveServiceCenterController, CreatServiceCenterController, InActiveServiceCenterController, ServiceCenterController, UpdateServiceCenterController, ServiceCenterDetailController};
use App\Livewire\Admin\Complaint\{ComplaintController, TdDoaComplaintController, DetailController};
use App\Livewire\Admin\Product\{ProductSerialController};
use App\Livewire\Admin\Stock\{AddProductStockController, DefectiveProductStockController, EditProductStockController, GoodProductStockController, ProductStockController, ServiceCenterStockHistoryController, StockController, StockHistoryController, ViewDefectiveProductStockController, ViewGoodProductStockController};
use App\Http\Controllers\Admin\VendorController;
use App\Livewire\Admin\Auth\Login;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\ProductStock\SearchProductSerialNumController;
use App\Http\Controllers\Cron\JobCard\JobCardCronController;
use App\Livewire\Admin\Supplier\Suppliers;
use Illuminate\Support\Facades\Route;



// Route::get('service-center', CreatServiceCenterController::class,)->name('webcenter');
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('cron_jobcard/accept', [JobCardCronController::class, 'jobCardAdminAccept']);
    Route::get('cron_jobcard/reject', [JobCardCronController::class, 'jobCardAdminReject']);
    Route::get('cron_jobcard/return_accept', [JobCardCronController::class, 'jobCardReturnAdminAccept']);
    Route::get('cron_jobcard/return_reject', [JobCardCronController::class, 'jobCardReturnAdminReject']);
    Route::get('cron_jobcard/create', [JobCardCronController::class, 'jobCardAdminCreate']);
    Route::get('cron_jobcard/transaction', [JobCardCronController::class, 'jobCardAdminTransaction']);
    Route::get('cron_jobcard/return_create', [JobCardCronController::class, 'jobCardReturnAdminCreate']);
    Route::get('cron_jobcard/return_transaction', [JobCardCronController::class, 'jobCardReturnAdminTransaction']);

    Route::middleware('guest:admin')->group(function () {
        Route::get('/', Login::class)->name('login');
        Route::get('login', Login::class)->name('login');
    });

    Route::middleware('auth.guard:admin')->group(function () {  
        Route::get('dashboard', Dashboard::class)->name('dashboard');
        Route::get('logout', [Login::class, 'logout'])->name('logout');

        Route::get('product-category', ProductCategoryController::class)->name('product.category');
        Route::get('product', ProductController::class)->name('product');
        Route::get('reset-password', ResetPasswordController::class)->name('resetpassword');
        Route::get('setting', SettingController::class)->name('setting');
        Route::get('service-center', ServiceCenterController::class)->name('servicecenter');
        Route::get('service-center/{id}', ServiceCenterDetailController::class)->name('servicecenter.detail');
        Route::get('In-active-service-center',InActiveServiceCenterController::class)->name('inactive.servicecenter');
        Route::get('active-service-center', ActiveServiceCenterController::class)->name('active.servicecenter');
        Route::get('complaints',ComplaintController::class)->name('complaints');
        Route::get('complaint/{id}', DetailController::class)->name('complaint.detail');
        Route::get('complaint-pdf/{code}',[ComplaintController::class,'downloadJobsheet'])->name('create.pdf');

        Route::get('product-serial',ProductSerialController::class)->name('product.serial');
        Route::get('courier',CurrierController::class)->name('currier');
        Route::get('td-doa-complaints',TdDoaComplaintController::class)->name('td-doa.complaints');
        Route::get('stock-history',StockHistoryController::class)->name('stockhistory');
        Route::get('service-center-stock-history',ServiceCenterStockHistoryController::class)->name('servicecenter.stockhistory');
        Route::get('stock',StockController::class)->name('stock');
        Route::get('product-stock',ProductStockController::class)->name('productstock');
        Route::get('add-product-stock',AddProductStockController::class)->name('add.productstock');
        Route::get('edit-product-stock/{id}/{view?}',EditProductStockController::class)->name('edit.productstock');
        Route::get('good-product-stock',GoodProductStockController::class)->name('good.productstock');
        Route::get('view-good-product-stock/{id}',ViewGoodProductStockController::class)->name('view.good.productstock');
        Route::get('defective-product-stock',DefectiveProductStockController::class)->name('defective.productstock');
        Route::get('view-defective-product-stock/{id}',ViewDefectiveProductStockController::class)->name('view.defective.productstock');

        Route::get('jobcard-product-stock',JobcardController::class)->name('jobcard.productstock');
        Route::get('add-jobcard-product-stock',AddJobcardController::class)->name('add.jobcard.productstock');
        Route::get('add-supplier-jobcard-product-stock',AddSupplierJobcardController::class)->name('add.supplier.jobcard.productstock');
        Route::get('jobcard-product-stock-details/{id}',EditJobcardController::class)->name('details.jobcard.productstock');
        Route::get('jobcard-product-stock-history',JobcardStockHistoryController::class)->name('jobcard.productstock.history');
        Route::get('search-jobcard-serailnumber', SearchProductSerialNumController::class)->name('search.jobcard.serailnumber');
        Route::get('pending-jobcard-stock',PendingJobcardController::class)->name('pending.jobcard.stock');
        // Route::get('jobcard-product-stock-history',JobcardStockHistoryController::class)->name('jobcard.productstock.history');
        Route::get('all-jobcard-product-stock-history',AllStockHistoryController::class)->name('all.jobcard.history');
        Route::get('all-jobcard-product-stock-supplier-history',AllStockSupplierHistoryController::class)->name('all.jobcard.supplier.history');
        Route::get('deliver-jobcard-product-stock-history',DeliveredJobcardController::class)->name('deliver.jobcard.history');
        Route::get('In-transit-jobcard-product-stock-history',TransitJobcardController::class)->name('Intransit.jobcard.history');
        Route::get('service-center-product-history/{id}',ServiceCenterProductHistoryController::class)->name('servicecenter.producthistory');
        
        Route::get('suppliers',Suppliers::class)->name('suppliers');
        Route::get('customers',Customers::class)->name('customer');

         Route::get('block-serial-number', BlockSerialNumber::class)->name('block-serial-number');
    });
});

