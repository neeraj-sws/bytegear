<?php

use App\Http\Controllers\Cron\Campion\CampionCronCronController;
use App\Http\Controllers\Cron\JobCard\JobCardCronController;
use App\Http\Controllers\Cron\MonthalyTarget\MonthalySalseTargetCronController;
use App\Http\Controllers\Cron\MonthalyTarget\MonthalyTragetCronController;
use App\Http\Controllers\Cron\Primary\PrimaryOrderCronController;
use App\Http\Controllers\Cron\Secondary\SecondanryOrderCronController;
use App\Http\Controllers\Cron\Today\TodaySalseTargetCronController;
use App\Http\Controllers\Cron\Today\TodayTargetCronController;
use App\Livewire\Admin\ProductStock\GeneratePdf;
use App\Livewire\Erp\AdminComponentList;
use App\Livewire\Erp\Auth\Login;
use App\Livewire\Erp\CampionController;
use App\Livewire\Erp\CampionDetailController;
use App\Livewire\Erp\CampionPartyController;
use App\Livewire\Erp\CityController;
use App\Livewire\Erp\Claim\ClaimAddController;
use App\Livewire\Erp\Claim\ClaimUserDetail;
use App\Livewire\Erp\ClaimController;
use App\Livewire\Erp\ClaimUserController;
use App\Livewire\Erp\ComplaintController;
use App\Livewire\Erp\CourierController;
use App\Livewire\Erp\CustomerContoller;
use App\Livewire\Erp\Dashboard;
use App\Livewire\Erp\Distributor\AddDistributorController;
use App\Livewire\Erp\Distributor\DetailController;
use App\Livewire\Erp\Distributor\DistributorController;
use App\Livewire\Erp\Distributor\Step2Controller;
use App\Livewire\Erp\Distributor\Step3Controller;
use App\Livewire\Erp\Distributor\Step4Controller;
use App\Livewire\Erp\Distributor\StepController;
use App\Livewire\Erp\EditRoleController;
use App\Livewire\Erp\EdmCategoryController;
use App\Livewire\Erp\EdmController;
use App\Livewire\Erp\HolidayController;
use App\Livewire\Erp\ImportLogController;
use App\Livewire\Erp\Order\OrderDetailController;
use App\Livewire\Erp\Order\OrdersController;
use App\Livewire\Erp\Order\OrderStatus;
use App\Livewire\Erp\Order\OrderStatusController;
use App\Livewire\Erp\OrderViewController;
use App\Livewire\Erp\Primary\PrimaryOrderAddController;
use App\Livewire\Erp\Primary\PrimaryOrderController;
use App\Livewire\Erp\Primary\PrimaryOrderDetailController;
use App\Livewire\Erp\Primary\StatusController;
use App\Livewire\Erp\PrimaryViewController;
use App\Livewire\Erp\ProductCategoryController;
use App\Livewire\Erp\ProductController;
use App\Livewire\Erp\ProductStock\AddJobcardController;
use App\Livewire\Erp\ProductStock\AllStockHistoryController;
use App\Livewire\Erp\ProductStock\DeliveredJobcardController;
use App\Livewire\Erp\ProductStock\EditJobcardProductStockController;
use App\Livewire\Erp\ProductStock\JobcardController;
use App\Livewire\Erp\ProductStock\JobcardStockHistoryController;
use App\Livewire\Erp\ProductStock\PendingJobcardController;
use App\Livewire\Erp\ProductStock\SearchProductSerialNumController;
use App\Livewire\Erp\ProductStock\TransitJobcardController;
use App\Livewire\Erp\ReceiptController;
use App\Livewire\Erp\ReportsController;
use App\Livewire\Erp\ResetPasswordController;
use App\Livewire\Erp\RoleController;
use App\Livewire\Erp\Sales\SalesPersonController;
use App\Livewire\Erp\Sales\SalesPersonCreateController;
use App\Livewire\Erp\Sales\SalesPersonEditController;
use App\Livewire\Erp\Sales\SalseOverviewController;
use App\Livewire\Erp\SalesTarget\SalesTargetController;
use App\Livewire\Erp\SalesTarget\SalesTargetCreateController;
use App\Livewire\Erp\SalesTarget\SalesTargetEditController;
use App\Livewire\Erp\SchemesController;
use App\Livewire\Erp\StaffContoller;
use App\Livewire\Erp\StateController;
use App\Livewire\Erp\ZoneCityController;
use App\Livewire\Erp\ZoneController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use App\Livewire\Erp\BlockSerialNumber;

Route::prefix('erp')->name('erp.')->group(function () {

    Route::get('/optimize', function () {
        try {
            Artisan::call('cache:clear');
            Artisan::call('route:clear');
            Artisan::call('config:clear');
            Artisan::call('view:clear');
            Artisan::call('route:cache');
            Artisan::call('optimize:clear');
            Artisan::call('config:clear');
        } catch (\Exception $e) {
        }

        return 'Application cache has been cleared';
    });

    Route::get('secondaryOrder_cron/NewDistributor', [SecondanryOrderCronController::class, 'NewDistributor']);
    Route::get('secondaryOrder_cron/Reminder', [SecondanryOrderCronController::class, 'secondaryOrderReminder']);

    Route::get('secondaryOrder_cron/sencondaryOrderForcedApproved', [SecondanryOrderCronController::class, 'secondaryOrderForcedApproved']);

    Route::get('secondaryOrder_cron/sencondaryOrderApprovedCustomer', [SecondanryOrderCronController::class, 'sencondaryOrderApprovedCustomer']);

    Route::get('secondaryOrder_cron/sencondaryOrderRejectCustomer', [SecondanryOrderCronController::class, 'sencondaryOrderRejectCustomer']);

    Route::get('secondaryOrder_cron/secondaryOrderPlaced', [SecondanryOrderCronController::class, 'secondaryOrderPlaced']);

    Route::get('secondaryOrder_cron/sencondaryOrderHold', [SecondanryOrderCronController::class, 'sencondaryOrderHold']);

    Route::get('secondaryOrder_cron/sencondaryOrderDelivered', [SecondanryOrderCronController::class, 'secondaryOrderDelivered']);

    Route::get('secondaryOrder_cron/secondaryOrderRejectDistributer', [SecondanryOrderCronController::class, 'secondaryOrderRejectDistributer']);

    Route::get('secondaryOrder_cron/sencondaryOrderReject', [SecondanryOrderCronController::class, 'secondaryOrderReject']);

    Route::get('secondaryOrder_cron/secondaryOrderRejectCustomer', [SecondanryOrderCronController::class, 'secondaryOrderRejectCustomer']);

    Route::get('secondaryOrder_cron/sencondaryOrderNewDistributor', [SecondanryOrderCronController::class, 'secondaryOrderNewDistributor']);

    Route::get('Cron_primary/orderComplete', [PrimaryOrderCronController::class, 'orderComplete']);
    Route::get('Cron_primary/order_pending', [PrimaryOrderCronController::class, 'orderPending']);
    Route::get('Cron_primary/order_approved', [PrimaryOrderCronController::class, 'orderApproved']);
    Route::get('Cron_primary/order_reject', [PrimaryOrderCronController::class, 'orderReject']);
    Route::get('Cron_primary/orderPlased', [PrimaryOrderCronController::class, 'orderPlased']);
    Route::get('cron_jobcard/create', [JobCardCronController::class, 'jobCardErpCreate']);
    Route::get('cron_jobcard/transaction', [JobCardCronController::class, 'jobCardErpTransaction']);
    Route::get('cron_jobcard/return_accept', [JobCardCronController::class, 'jobCardReturnErpAccept']);
    Route::get('cron_jobcard/return_reject', [JobCardCronController::class, 'jobCardReturnErpReject']);

    Route::get('campion_cron', [CampionCronCronController::class, 'create_table_image']);

    Route::get('secondaryOrder_cron/sencondaryOrderApproved', [SecondanryOrderCronController::class, 'sencondaryOrderApproved']);
    //       Route::get('/secondary-order-status/{data}/{id}', OrderStatus::class)
    // ->name('secondary-order-status');
    Route::get('secondary-order-status/{status}/{id}', OrderStatusController::class)->name('secondary-order-status');

    Route::get('order-view/{id}', OrderViewController::class)->name('order-view');
    Route::get('priorder-view/{id}', PrimaryViewController::class)->name('priorder-view');
    Route::get('campion_image_download/{id}', [CampionCronCronController::class, 'campionImageDownload']);

    // Today Traget
    Route::get('cron-today-sales-target', [TodaySalseTargetCronController::class, 'create_table_image']);
    Route::get('cron-today-target', [TodayTargetCronController::class, 'createTableImage']);

    // Monthaly Target
    Route::get('cron-monthly-target', [MonthalyTragetCronController::class, 'createTableImage']);
    Route::get('cron-monthly-sales-target', [MonthalySalseTargetCronController::class, 'createTableImage']);

    Route::middleware('guest:erp')->group(function () {

        Route::get('/', Login::class)->name('login');
        Route::get('login', Login::class)->name('login');
        Route::get('order-status/{status}/{id}', StatusController::class)->name('order-status');

        // Secondary
        Route::get('SecondaryOrder_cron/sencondaryOrderNewDistributor', [SecondanryOrderCronController::class, 'secondaryOrderNewDistributor']);

    });

    Route::middleware('auth.guard:erp')->group(function () {
        Route::get('dashboard', Dashboard::class)->name('dashboard');
        Route::get('logout', [Login::class, 'logout'])->name('logout');

        Route::get('role', RoleController::class)->name('role');
        Route::get('edit-role/{id}', EditRoleController::class)->name('role.edit');
        Route::get('staff', StaffContoller::class)->name('staff');
        Route::get('admin-list', AdminComponentList::class)->name('adminList');
        Route::get('receipt', ReceiptController::class)->name('receipt');
        Route::get('product-category', ProductCategoryController::class)->name('product.category');
        Route::get('courier', CourierController::class)->name('courier');
        Route::get('complaint', ComplaintController::class)->name('complaint');
        Route::get('product', ProductController::class)->name('product');
        Route::get('customer', CustomerContoller::class)->name('customer');
        Route::get('campion-party', CampionPartyController::class)->name('campion_party');
        Route::get('import-log', ImportLogController::class)->name('import_log');
        Route::get('campion', CampionController::class)->name('campion');
        Route::get('campion-detail', CampionDetailController::class)->name('campion_detail');
        Route::get('schemes', SchemesController::class)->name('schemes');
        Route::get('state', StateController::class)->name('state');
        Route::get('city', CityController::class)->name('city');
        Route::get('zone', ZoneController::class)->name('zone');
        Route::get('zone-city', ZoneCityController::class)->name('zonecity');
        Route::get('edm-category', EdmCategoryController::class)->name('edncategory');
        Route::get('edm', EdmController::class)->name('edm');

        Route::get('sales-person', SalesPersonController::class)->name('sales_person');
        Route::get('sales-person-create', SalesPersonCreateController::class)->name('sales_person_create');
        Route::get('sales-person-edit/{id}', SalesPersonEditController::class)->name('sales_person_edit');

        Route::get('orders', OrdersController::class)->name('orders');
        Route::get('orders/detail/{id}', OrderDetailController::class)->name('order.detail');

        Route::get('primary-order', PrimaryOrderController::class)->name('primary_order');
        Route::get('primary-order/detail/{id}', PrimaryOrderDetailController::class)->name('primary_order.detail');

        Route::get('/order/print/{id}', [PrimaryOrderDetailController::class, 'print'])->name('order.print');

        Route::get('claim', ClaimController::class)->name('claim');
        Route::get('claim-user', ClaimUserController::class)->name('claim_user');
        Route::get('reset-password', ResetPasswordController::class)->name('resetpassword');
        // Route::get('distributor-add/{type}', AddDistributorController::class,'create')->name('add.distributor');

        Route::get('sales-target', SalesTargetController::class)->name('sales_target');
        Route::get('sales-target/create', SalesTargetCreateController::class)->name('sales_target.create');
        Route::get('sales-target/edit/{id}', SalesTargetEditController::class)->name('sales_target.edit');

        Route::get('distributor-add/{type}', AddDistributorController::class, 'create')->name('add.distributor');
        Route::get('distributor', DistributorController::class)->name('distributor');
        Route::get('distributor-steps/{id?}/{type?}', StepController::class)->name('distributoraddsteps');
        Route::get('distributor-add-personl-info/{id}/{type?}', Step2Controller::class)->name('distributoraddpersonlinfo');
        Route::get('distributor-add-bank-info/{id}/{type?}', Step3Controller::class)->name('distributoraddbaankinfo');
        Route::get('distributor-add-partner-info/{id}/{type?}', Step4Controller::class)->name('distributoraddprtnerinfo');
        Route::get('distributor-detail/{id}', DetailController::class)->name('distributordetail');

        Route::get('salesowerview/{id}', SalseOverviewController::class)->name('salesowerview');

        Route::get('holiday', HolidayController::class)->name('holiday');
        Route::get('reports', ReportsController::class)->name('reports');

        Route::get('add-primary-order', PrimaryOrderAddController::class)->name('primary_order_add');
        Route::get('primary-order/edit/{edit?}', PrimaryOrderAddController::class)->name('primary_order_edit');

        Route::get('add-claim/{id?}', ClaimAddController::class)->name('claim_add');

        Route::get('job-card', JobcardController::class)->name('job_card');
        Route::get('add-job-card', AddJobcardController::class)->name('add.job_card');
        Route::get('job-card-details/{id}', EditJobcardProductStockController::class)->name('details.job_card');
        Route::get('search-jobcard-serailnumber', SearchProductSerialNumController::class)->name('search.jobcard.serailnumber');
        Route::get('jobcard-product-stock-history', JobcardStockHistoryController::class)->name('jobcard.history');

        Route::get('pending-jobcard-stock', PendingJobcardController::class)->name('pending.jobcard.stock');

        Route::get('all-jobcard-product-stock-history', AllStockHistoryController::class)->name('all.jobcard.history');

        Route::get('deliver-jobcard-product-stock-history', DeliveredJobcardController::class)->name('deliver.jobcard.history');
        Route::get('In-transit-jobcard-product-stock-history', TransitJobcardController::class)->name('Intransit.jobcard.history');

        Route::get('pdf-jobcard-product', GeneratePdf::class)->name('pdf.jobcard');

        Route::get('claim-user-detail/{id}', ClaimUserDetail::class)->name('claim_user_detail');

        Route::get('block-serial-number', BlockSerialNumber::class)->name('block-serial-number');

    });
});
