<?php

use App\Http\Controllers\Api\Auth\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Distributer\{DistributerController};
use App\Http\Controllers\Api\Saler\{SalerController};
use App\Http\Controllers\Api\Common\{CommonController};
use App\Http\Controllers\Api\Freight\{FreightController};


Route::prefix('api')->group(function () {
    
    // Auth 
    Route::post('request-otp', [AuthController::class, 'requestOtp']);
    Route::post('submit-otp', [AuthController::class, 'submitOtp']);
    Route::get('user-info', [AuthController::class, 'userInfo']);

    // Get Apis 
    Route::get('user-list', [DistributerController::class, 'userList']);
    Route::get('city-name', [DistributerController::class, 'cityName']);
    Route::get('product-list/{id}', [DistributerController::class, 'productList']);


    // Saler 
    Route::post('get-distributor-order', [SalerController::class, 'getOrder']);
    Route::post('order-detail', [SalerController::class, 'orderDetailPost']);
    Route::get('get-dashboarddata', [SalerController::class, 'getDashboardData']);
    Route::get('sales-target-monthly', [SalerController::class, 'salesMonthlyTarget']);
    Route::get('distributor-name-sales', [SalerController::class, 'distributorSales']);
    Route::get('distributor-order/{id}', [SalerController::class, 'distributorOrder']);
    Route::post('add-today-target', [SalerController::class, 'addTodayTarget']);
    Route::post('get-seller-all-target', [SalerController::class, 'getAllSellerTarget']);
    Route::post('get-today-target', [SalerController::class, 'getTodayTarget']);
    Route::get('expenses-category', [SalerController::class, 'getExpenseCategory']);
    Route::post('save-expenses', [SalerController::class, 'saveExpenses']);
    Route::get('expenses', [SalerController::class, 'getExpenses']);
    Route::get('expenses', [SalerController::class, 'getExpenses']);
    Route::post('add-customer', [SalerController::class, 'addCustomer']);
    Route::post('getsellertarget', [SalerController::class, 'getSellerTargetData']);
    Route::post('get-today-distributer-target', [SalerController::class, 'getTodayTargetDistributer']);
    Route::post('change-distributor', [SalerController::class, 'changeDistributorInOrder']);
    Route::post('secondary-order-cencel', [SalerController::class, 'cancelSecondaryOrder']);
       Route::post('recent-secondary-order', [SalerController::class, 'resenOrder']);

    // Distributor 
    Route::post('primary-order', [DistributerController::class, 'primaryOrder']);
    Route::post('primary-order-items', [DistributerController::class, 'primaryOrderItem']);
    Route::post('getdistributor-Order', [DistributerController::class, 'getdistributorOrder']);
    Route::post('order-detail-distributor', [DistributerController::class, 'orderDetailfordistributor']);
    Route::post('get-suggestion', [DistributerController::class, 'getSuggestion']);

    // Tour 
    Route::post('tour', [SalerController::class, 'tourplaining_post']);
    Route::post('tour-details', [SalerController::class, 'tourPlainingDetailsPost']);
    Route::get('tour-data/{id}', [SalerController::class, 'tourDataGet']);
    Route::post('remove-details', [SalerController::class, 'removeTourDetailsPost']);
    // Route::post('check-tour-plan-enable', [SalerController::class, 'checkTourPlanEnable']);
    Route::post('check-tour-plan-enable', [SalerController::class, 'checkTourPlanEnable']);

    // Order Process 
    Route::post('get-items', [SalerController::class, 'getItems']);
    Route::get('productItem-list', [CommonController::class, 'productItemlist']);
    Route::post('save-item', [SalerController::class, 'saveItem']);
    Route::post('update-item', [SalerController::class, 'updateItem']);
    Route::post('delete-item', [SalerController::class, 'deleteItem']);
    Route::post('save-order', [SalerController::class, 'saveOrder']);

    Route::post('dispending-Order', [SalerController::class, 'dispendingOrder']);



    // Schemes 
    Route::get('get-scheme-distributor', [CommonController::class, 'getDistSchemes']);
    Route::post('schemes/scheme_products', [CommonController::class, 'schemeProducts']);


    // Edm 
    Route::get('edm-category', [CommonController::class, 'getEdmCategory']);
    Route::get('edms/{id}', [CommonController::class, 'getEdms']);

    // Common
    Route::get('cities', [CommonController::class, 'allCity']);

    // Distributer 
    Route::get('getdistributorDashboard-Data', [DistributerController::class, 'getDistributorDashboardData']);
    Route::get('distributor-Zone', [DistributerController::class, 'distributorZone_get']);
    Route::post('edit-primary-order', [DistributerController::class, 'editPrimaryOrder_post']);
    Route::get('get-scheme-distributor', [DistributerController::class, 'getdistschemes_get']);
    
    //New Common Change Order Status 
    Route::post('secondary-order-status', [CommonController::class, 'secondaryOrderStatus']);
});

Route::prefix('api/freight')->group(function () {
    // Common in Both Apps 
    Route::get('productItem-list', [CommonController::class, 'productItemlist']);

    //    Get Apis 
    Route::get('count-status', [FreightController::class, 'countStatus']);
    Route::get('state-list', [FreightController::class, 'stateList']);
    Route::get('distributor-name', [FreightController::class, 'distributorName_get']);

    Route::post('search-status', [FreightController::class, 'searchStatus']);
    Route::post('zone-city-list', [FreightController::class, 'zoneCityList']);
    Route::post('claim-history', [FreightController::class, 'claimHistory_post']);

    // Claim Create Steps 
    Route::post('save-product', [FreightController::class, 'saveProduct']);
    Route::post('get-products', [FreightController::class, 'getProducts']);
    Route::post('update-item-user', [FreightController::class, 'updateItemUser']);
    Route::post('delete-product', [FreightController::class, 'deleteProduct']);
    Route::post('add-claim', [FreightController::class, 'addClaim']);

    // Sing Up 
    Route::post('sign-up', [FreightController::class, 'signUp_post']);
    Route::post('send-otp', [FreightController::class, 'sendOtp']);
    Route::post('user-ResendOtp', [FreightController::class, 'userResendOtp']);

    // Auth 
    Route::post('resend-otp', [FreightController::class, 'resendOtpPost']);
    Route::post('requestUser-otp', [FreightController::class, 'requestUserOtp']);
    Route::post('user-login', [FreightController::class, 'userLogin']);

    // Log Out Api 
    Route::post('claimuser-logout', [FreightController::class, 'claimuserLogout']);


    // New 
    Route::post('get-order', [FreightController::class, 'getOrder']);
    Route::post('get-order-detail', [FreightController::class, 'orderDetail']);

    // Schemes 
    Route::get('get_schemes', [CommonController::class, 'getDistSchemes']);
    Route::get('schemes/get_schemes', [CommonController::class, 'getDistSchemes']);
    Route::post('schemes/scheme_products', [CommonController::class, 'schemeProducts']);
    Route::post('schemes/add-schemes', [FreightController::class, 'addSchemes']);

    // Edm 
    Route::get('edm-category', [CommonController::class, 'getEdmCategory']);
    Route::get('edms/{id}', [CommonController::class, 'getEdms']);


    // Change Order Status 
    Route::post('secondary-order-status', [CommonController::class, 'secondaryOrderStatus']);
    
    // Image Upload 
    Route::post('file-Upload', [FreightController::class, 'fileUpload']);
     Route::post('multi-file', [FreightController::class, 'multiFile']);
 
});
