<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Auth\{Login, Register};
use App\Livewire\User\Dashboard;
use App\Livewire\User\ResetPasswordController;
use App\Livewire\User\SettingController;
use App\Livewire\IncrementCount;
use App\Livewire\User\ProductStock\{AddJobcardController,JobcardController,EditJobcardController,JobcardStockHistoryController,SearchProductSerialNumController,PendingJobcardController,DeliveredJobcardController,TransitJobcardController};
use App\Livewire\User\Complaint\{ComplaintController, CompletedComplaintController, CreatComplaintController, PendingComplaintController, DetailController};
use App\Livewire\User\Servicecenter\ServiceCenterController;
use App\Http\Controllers\Cron\JobCard\JobCardCronController;
use App\Http\Controllers\ResetJobComplinteController;
use App\Livewire\User\Stock\{AddDefectiveProductStockController, AddGoodProductStockController, DefectiveProductStockController, EditDefectiveProductStockController, EditGoodProductStockController, GoodProductStockController, ProductStockController, StockHistoryController, ViewProductStockController};
use App\Livewire\User\Complaint\PublicComplaintDetail;

Route::get('/clear-cache', function () {
    try{
    \Artisan::call('cache:clear');
    \Artisan::call('route:clear');
    \Artisan::call('config:clear');
    \Artisan::call('view:clear');
    \Artisan::call('route:cache');
    \Artisan::call('optimize');
    }catch(\Exception $e){
    }
    return 'Application cache has been cleared';
});

// Route::get('/login', function () {
//     echo "test";
//     die;
// })->name('login');

Route::get('/', Login::class)->name('login');
Route::get('/login', Login::class)->name('login');
Route::get('/register', Register::class)->name('register');
Route::get('/increment-count', IncrementCount::class);
Route::get('reset-jobcard-complaint', [ResetJobComplinteController::class, 'resetData'])->name('resetjobcomplaint');

Route::get('complaint/detail/{id}', PublicComplaintDetail::class)->name('public-complaint.detail');
Route::get('complaint/detail/pdf/{code}', [PublicComplaintDetail::class, 'downloadJobsheet'])->name('create-public.pdf');

Route::get('cron-jobcard/ready-to-dispatch-due-date', [JobCardCronController::class, 'jobCardReadyToDispatchRelease']);

 
 Route::get('cron-jobcard/ready-to-dispatch-due-date', [JobCardCronController::class, 'jobCardReadyToDispatchRelease']);

Route::middleware('guest:web')->group(function () {
    Route::get('registration-form/{id}', ServiceCenterController::class)->name('ragistrationform');
    Route::get('cron_jobcard/accept', [JobCardCronController::class, 'jobCardServiceCenterAccept']);
    Route::get('cron_jobcard/reject', [JobCardCronController::class, 'jobCardServiceCenterReject']);
    Route::get('cron_jobcard/create', [JobCardCronController::class, 'jobCardServiceCenterCreate']);
    Route::get('cron_jobcard/transaction', [JobCardCronController::class, 'jobCardServiceCenterTransaction']);
});

Route::middleware('auth:web')->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('user.dashboard');
    Route::get('logout',[Login::class,'logout'])->name('logout');

    Route::get('complaints', ComplaintController::class)->name('complaint');
    Route::get('complaint/{id}', DetailController::class)->name('complaint.detail');
    Route::get('complaint-pdf/{code}',[ComplaintController::class,'downloadJobsheet'])->name('create.pdf');
    Route::get('complaint-create', CreatComplaintController::class)->name('create.complaint');
    Route::get('pending-complaint', PendingComplaintController::class)->name('pending.complaint');
    Route::get('completed-complaint', CompletedComplaintController::class)->name('completed.complaint');
    Route::get('stock-history', StockHistoryController::class)->name('stockhistory');
    Route::get('recive-product-stock', ProductStockController::class)->name('productstock');
    Route::get('view-recive-product-stock/{id}', ViewProductStockController::class)->name('view.productstock');
    Route::get('good-product-stock', GoodProductStockController::class)->name('goodproductstock');
    Route::get('add-good-product', AddGoodProductStockController::class)->name('addgoodproduct');
    Route::get('edit-good-product/{id}/{view?}', EditGoodProductStockController::class)->name('editgoodproductstock');
    Route::get('defective-product', DefectiveProductStockController::class)->name('defectiveproduct');
    Route::get('add-defective-product', AddDefectiveProductStockController::class)->name('add.defectiveproduct');
    Route::get('edit-defective-product/{id}/{view?}', EditDefectiveProductStockController::class)->name('editdefectiveproductstock');

    Route::get('jobcard-product-stock',JobcardController::class)->name('jobcard.productstock');
    Route::get('add-jobcard-product-stock',AddJobcardController::class)->name('add.jobcard.productstock');
    Route::get('jobcard-product-stock-details/{id}',EditJobcardController::class)->name('details.jobcard.productstock');
    Route::get('jobcard-product-stock-history',JobcardStockHistoryController::class)->name('jobcard.productstock.history');
    Route::get('search-jobcard-serailnumber', SearchProductSerialNumController::class)->name('search.jobcard.serailnumber');
    Route::get('pending-jobcard-stock',PendingJobcardController::class)->name('pending.jobcard.stock');

    Route::get('deliver-jobcard-product-stock-history',DeliveredJobcardController::class)->name('deliver.jobcard.history');
    Route::get('In-transit-jobcard-product-stock-history',TransitJobcardController::class)->name('Intransit.jobcard.history');
    Route::get('reset-password', ResetPasswordController::class)->name('resetpassword');
    Route::get('setting', SettingController::class)->name('setting');
});

// Route::get('/', Login::class)->name('login');

// Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


require __DIR__.'/admin.php';
require __DIR__.'/erp.php';
require __DIR__.'/api.php';
