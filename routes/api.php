<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LoginLogController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AccesslevelController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PreparationController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StoreUserController;
use App\Http\Controllers\MultiStoreMappingController;
use App\Http\Controllers\RequisitionController;
use App\Http\Controllers\RequisitionDetailController;
use App\Http\Controllers\RequisitionApprovalController;
use App\Http\Controllers\RequisitionIssueController;
use App\Http\Controllers\ProductPricingController;
use App\Http\Controllers\ProductPricingDetailController;
use App\Http\Controllers\OutOfStockRequestController;
use App\Http\Controllers\ManualInvoiceEntryController;
// use App\Http\Controllers\ToggleValueController;
use App\Http\Controllers\PresentationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\StockLevelController;
use App\Http\Controllers\ClosingBalanceController;
use App\Http\Controllers\OrderDetailController;
use App\Http\Controllers\CompanyInfoController;
use App\Http\Controllers\UserRoleController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\MarkupController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\VatController;
use App\Http\Controllers\AddToSetupController;
use App\Http\Controllers\StockedItemController;
use App\Http\Controllers\WarehouseStockedItemsController;
use App\Http\Controllers\PurchaseOrderDetailController;
use App\Http\Controllers\PurchaseOrderRequestController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\OrderPaymentController;
use App\Http\Controllers\StockAdjustmentController;
use App\Http\Controllers\StockAdjustmentDetailController;
use App\Http\Controllers\StockAdjustmentWarehouseController;
use App\Http\Controllers\StockAdjustmentWarehouseDetailController;
use App\Http\Controllers\InternalUsageController;
use App\Http\Controllers\InternalUsageDetailController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\AdmitCorpseController;
use App\Http\Controllers\DischargeCorpseController;
use App\Http\Controllers\MortuaryServiceController;
use App\Http\Controllers\CompartmentController;
use App\Http\Controllers\ServicePlaceController;
use App\Http\Controllers\ItemTypeController;
use App\Http\Controllers\ServiceCenterController;
use App\Http\Controllers\DepositPaymentController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\DiscountController;
use App\Http\Controllers\UndertakingController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\SmsController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\RoomTypeController;
use App\Http\Controllers\UtilityController;
use App\Http\Controllers\CheckinController;

Route::group([
    'middleware' => 'api',
    'prefix' => 'auth'
], function ($router) {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('register', [AuthController::class, 'register']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);
    Route::put('users/{id}', [AuthController::class, 'update']);
    Route::get('user-profile', [AuthController::class, 'userProfile']);
    Route::get('userSales', [AuthController::class, 'userSales']);
    Route::get('authUserNote', [AuthController::class, 'authUserNote']);
});

// LOGIN LOG
Route::get('loginLog', [LoginLogController::class, 'index']);
Route::get('loginLog/{id}', [LoginLogController::class, 'show']);
Route::post('loginLog', [LoginLogController::class, 'store']);
Route::put('loginLog/{id}', [LoginLogController::class, 'update']);
Route::delete('loginLog/{id}', [LoginLogController::class, 'delete']);
Route::put('loginLog/{id}', [LoginLogController::class, 'restore']);

// USERS
Route::get('users', [UserController::class, 'index']);
Route::get('userLastId', [UserController::class, 'userLastId']);
Route::get('storeUsers', [UserController::class, 'storeUsers']);
Route::get('userAccesslevels', [UserController::class, 'userAccesslevels']);
Route::get('editUserAccessPermission/{id}', [UserController::class, 'editUserAccessPermission']);
Route::get('cashierSales/{id}', [UserController::class, 'cashierSales']);
Route::get('cashierDetailSales/{id}', [UserController::class, 'cashierDetailSales']);
Route::get('userAccessLevel', [UserController::class, 'userAccessLevel']);
Route::get('authWithAccesslevel', [UserController::class, 'authWithAccesslevel']);
Route::get('users/{id}', [UserController::class, 'show']);
Route::get('getDistinctStores/{id}', [UserController::class, 'getDistinctStores']);
Route::post('users', [UserController::class, 'store']);
Route::put('statusUpdate/{id}', [UserController::class, 'statusUpdate']);
Route::delete('users/{id}', [UserController::class, 'delete']);
Route::put('userRestore/{id}', [UserController::class, 'restore']);
Route::delete('userSoftDelete/{id}', [UserController::class, 'softDelete']);
Route::delete('deleteSoftDeletedUserPermanent/{id}', [UserController::class, 'permanentDeleteSoftDeleted']);
Route::get('userSoftDeleted', [UserController::class, 'softDeleted']);

// USERS ACCESS LEVELS
Route::get('access', [AccesslevelController::class, 'index']);
Route::get('authAccess/{id}', [AccesslevelController::class, 'authAccess']);
Route::get('accesslevelData/{id}', [AccesslevelController::class, 'accesslevelData']);
Route::get('access/{id}', [AccesslevelController::class, 'show']);
Route::post('access', [AccesslevelController::class, 'store']);
Route::put('access/{id}', [AccesslevelController::class, 'update']);
Route::delete('access/{id}', [AccesslevelController::class, 'delete']);
Route::put('accessRestore/{id}', [AccesslevelController::class, 'restore']);
Route::delete('accessSoftDelete/{id}', [AccesslevelController::class, 'softDelete']);
Route::delete('accessDeleteSoftDeletedPermanent/{id}', [AccesslevelController::class, 'permanentDeleteSoftDeleted']);
Route::get('accessSoftDeleted', [AccesslevelController::class, 'softDeleted']);

// USER PERMISSION
Route::get('permissions', [PermissionController::class, 'index']);
Route::get('permissions/{id}', [PermissionController::class, 'show']);
Route::get('authPermission/{id}', [PermissionController::class, 'authPermission']);
Route::post('permissions', [PermissionController::class, 'store']);
Route::put('permissions/{id}', [PermissionController::class, 'update']);
Route::delete('permissions/{id}', [PermissionController::class, 'delete']);

// CATEGORIES
Route::get('categories', [CategoryController::class, 'index']);
Route::get('categories/{id}', [CategoryController::class, 'show']);
Route::get('activeCategory', [CategoryController::class, 'activeCategory']);
Route::post('categories', [CategoryController::class, 'store']);
Route::put('categories/{id}', [CategoryController::class, 'update']);
Route::delete('categories/{id}', [CategoryController::class, 'delete']);
Route::put('restoreCategory/{id}', [CategoryController::class, 'restore']);
Route::delete('softDeleteCategory/{id}', [CategoryController::class, 'softDelete']);
Route::delete('deleteCategoryPermanently/{id}', [CategoryController::class, 'permanentDeleteSoftDeleted']);
Route::get('softDeletedCategory', [CategoryController::class, 'softDeleted']);

// Preparation
Route::get('preparation', [PreparationController::class, 'index']);
Route::get('preparation/{id}', [PreparationController::class, 'show']);
Route::get('activePreparation', [PreparationController::class, 'activePreparation']);
Route::post('preparation', [PreparationController::class, 'store']);
Route::put('preparation/{id}', [PreparationController::class, 'update']);
Route::delete('preparation/{id}', [PreparationController::class, 'delete']);
Route::put('restorePreparation/{id}', [PreparationController::class, 'restore']);
Route::delete('softDeletePreparation/{id}', [PreparationController::class, 'softDelete']);
Route::delete('deletePreparationPermanently/{id}', [PreparationController::class, 'permanentDeleteSoftDeleted']);
Route::get('softDeletedPreparation', [PreparationController::class, 'softDeleted']);

// STORES
Route::get('stores', [StoreController::class, 'index']);
Route::get('userWareHouseStore', [StoreController::class, 'userWareHouseStore']);
Route::get('userPointOfSaleStore', [StoreController::class, 'userPointOfSaleStore']);
Route::get('getStoreId', [StoreController::class, 'getStoreId']);
Route::get('issueStores', [StoreController::class, 'issueStores']);
Route::get('pointOfSalesStores', [StoreController::class, 'pointOfSalesStores']);
Route::get('warehouseStores', [StoreController::class, 'warehouseStores']);
Route::get('pendingRequisition', [StoreController::class, 'pendingRequisition']);
Route::get('pendingIssue', [StoreController::class, 'pendingIssue']);
Route::get('reverseIssue', [StoreController::class, 'reverseIssue']);
Route::get('pendingPurchaceOrderApprove', [StoreController::class, 'pendingPurchaceOrderApprove']);
Route::get('PendingReceivePurchaseOrder', [StoreController::class, 'PendingReceivePurchaseOrder']);
Route::get('stores/{id}', [StoreController::class, 'show']);
Route::get('lastStoreCreated', [StoreController::class, 'lastStoreCreated']);
Route::post('stores', [StoreController::class, 'store']);
Route::post('activeStores', [StoreController::class, 'activeStores']);
Route::post('inactiveStores', [StoreController::class, 'inactiveStores']);
Route::put('stores/{id}', [StoreController::class, 'update']);
Route::delete('stores/{id}', [StoreController::class, 'delete']);
Route::put('storesRestore/{id}', [StoreController::class, 'restore']);
Route::delete('storesSoftDelete/{id}', [StoreController::class, 'softDelete']);
Route::delete('storesDeleteSoftDeletedPermanent/{id}', [StoreController::class, 'permanentDeleteSoftDeleted']);
Route::get('storesSoftDeleted', [StoreController::class, 'softDeleted']);

// PRODUCT
Route::get('products', [ProductController::class, 'index']);
Route::get('productSummary', [ProductController::class, 'getProductsWithFilters']);
Route::get('usedCategories', [ProductController::class, 'getUsedCategories']);
Route::get('stockBalanceByStore', [ProductController::class, 'stockBalanceByStore']);
Route::get('mainStorePagination', [ProductController::class, 'mainStorePagination']);
Route::get('initialStockProducts', [ProductController::class, 'initialStockProducts']);
Route::get('warehouseInitialStockProducts', [ProductController::class, 'warehouseInitialStockProducts']);
Route::get('initialStockPagination', [ProductController::class, 'initialStockPagination']);
Route::get('warehouseInitialStockPagination', [ProductController::class, 'warehouseInitialStockPagination']);
Route::get('storeContainFilter/{parameter}', [ProductController::class, 'storeContainFilter']);
Route::get('initialStockSearch/{parameter}', [ProductController::class, 'initialStockSearch']);
Route::get('warehouseInitialStockSearch/{parameter}', [ProductController::class, 'warehouseInitialStockSearch']);
Route::get('productStock/{id}', [ProductController::class, 'getProductStock']);
Route::post('upload', [ProductController::class, 'upload']);
Route::get('countAllProducts', [ProductController::class, 'countAllProducts']);
Route::get("startWithFilter/{parameter}", [ProductController::class, "startWithFilter"]);
Route::get("searchSoftDeletedProducts/{parameter}", [ProductController::class, "searchSoftDeletedProducts"]);
Route::get('countFinishedItems', [ProductController::class, 'countFinishedItems']);
Route::get('activeProducts', [ProductController::class, 'activeProducts']);
Route::get('inactiveProducts', [ProductController::class, 'inactiveProducts']);
Route::get('expiredItems', [ProductController::class, 'expiredItems']);
Route::get('countexpiredItems', [ProductController::class, 'countexpiredItems']);
Route::get('aboutToExpireItems', [ProductController::class, 'aboutToExpireItems']);
Route::get('beforeExpiryAlert', [ProductController::class, 'beforeExpiryAlert']);
Route::get('getPurchaseOrderLength', [ProductController::class, 'getPurchaseOrderLength']);
Route::get('monthlyProducts', [ProductController::class, 'monthlyProducts']);
Route::get('expiredProducts', [ProductController::class, 'expiredProducts']);
Route::get('minStockLevel', [ProductController::class, 'minStockLevel']);
Route::get('countMinStockLevel', [ProductController::class, 'countMinStockLevel']);
Route::post('searchProducts', [ProductController::class, 'searchProducts']);
Route::get('products/{id}', [ProductController::class, 'show']);
Route::get('productSalesCategory', [ProductController::class, 'productSalesCategory']);
Route::get('warehouseTallyCard/{id}', [ProductController::class, 'warehouseTallyCard']);
Route::get('stockLevelReport', [ProductController::class, 'stockLevelReport']);
Route::get('otherItemTallyCard/{id}', [ProductController::class, 'otherItemTallyCard']);
Route::get('itemTallyCardId/{id}', [ProductController::class, 'itemTallyCardId']);
Route::delete('products/{id}', [ProductController::class, 'delete']);
Route::post('products', [ProductController::class, 'store']);
Route::put('products/{id}', [ProductController::class, 'update']);
Route::put('productsRestore/{id}', [ProductController::class, 'restore']);
Route::delete('productsSoftDelete/{id}', [ProductController::class, 'softDelete']);
Route::delete('productsDeleteSoftDeletedPermanent/{id}', [ProductController::class, 'permanentDeleteSoftDeleted']);
Route::get('productsSoftDeleted', [ProductController::class, 'softDeleted']);
Route::get('productsGetBothDelAndSoft', [ProductController::class, 'notesWithSoftDelete']);

// STORE USERS 
Route::get('storeUser', [StoreUserController::class, 'index']);
Route::get('getMappedStoreUser/{id}', [StoreUserController::class, 'getMappedStoreUser']);
Route::get('storeUser/{id}', [StoreUserController::class, 'show']);
Route::post('storeUser', [StoreUserController::class, 'store']);
Route::put('storeUser/{id}', [StoreUserController::class, 'update']);
Route::put('updateStoreUser/{id}', [StoreUserController::class, 'updateStoreUser']);
Route::delete('storeUser/{id}', [StoreUserController::class, 'softDelete']);
Route::delete('storeUser/{id}', [StoreUserController::class, 'permanentDeleteSoftDeleted']);
Route::get('storeUser', [StoreUserController::class, 'softDeleted']);
Route::get('storeUser', [StoreUserController::class, 'notesWithSoftDelete']);
Route::get('getStoreUserId/{id}', [StoreUserController::class, 'getStoreUserId']);
Route::post('addStoreUsers', [StoreUserController::class, 'addStoreUsers']);
Route::delete('deleteStoreUser/{userId}/{storeId}', [StoreUserController::class, 'deleteStoreUser']);

// MULTI STORE USERS 
Route::get('multiStoreUser', [MultiStoreMappingController::class, 'index']);
Route::get('multiStoreMappingId/{id}', [MultiStoreMappingController::class, 'multiStoreMappingId']);
Route::post('addMappedStore', [MultiStoreMappingController::class, 'addMappedStore']);
Route::delete('deleteMappedStore/{userId}/{storeId}', [MultiStoreMappingController::class, 'deleteMappedStore']);
Route::get('multiStoreUser/{id}', [MultiStoreMappingController::class, 'show']);
Route::post('saveMultiStore', [MultiStoreMappingController::class, 'saveMultiStore']);
Route::put('multiStoreUser/{id}', [MultiStoreMappingController::class, 'update']);
Route::put('multiStoreUpdate/{id}', [MultiStoreMappingController::class, 'multiStoreUpdate']);
Route::delete('multiStoreUser/{id}', [MultiStoreMappingController::class, 'softDelete']);
Route::delete('multiStoreUser/{id}', [MultiStoreMappingController::class, 'permanentDeleteSoftDeleted']);
Route::get('multiStoreUser', [MultiStoreMappingController::class, 'softDeleted']);
Route::get('multiStoreUser', [MultiStoreMappingController::class, 'notesWithSoftDelete']);

// REQUISITION 
Route::get('requisition', [RequisitionController::class, 'index']);
Route::get('findRequisition', [RequisitionController::class, 'findRequisition']);
Route::get('requisitionAndDetail', [RequisitionController::class, 'requisitionAndDetail']);
Route::get('pendingIssueId/{id}', [RequisitionController::class, 'pendingIssueId']);
Route::get('reverseIssueId/{id}', [RequisitionController::class, 'reverseIssueId']);
Route::get('getRequisitionId', [RequisitionController::class, 'getRequisitionId']);
Route::get('requisition/{id}', [RequisitionController::class, 'show']);
Route::post('initialStock', [RequisitionController::class, 'initialStock']);
Route::post('warehouseInitialStock', [RequisitionController::class, 'warehouseInitialStock']);
Route::post('requisition', [RequisitionController::class, 'store']);
Route::get('checkDuplicate', [RequisitionController::class, 'checkDuplicate']);
Route::put('updateRequisitionApproval/{id}', [RequisitionController::class, 'updateRequisitionApproval']);
Route::put('updateRequisitionIssues/{id}', [RequisitionController::class, 'updateRequisitionIssues']);
Route::put('reverseRequisitionIssues/{id}', [RequisitionController::class, 'reverseRequisitionIssues']);
Route::delete('requisition/{id}', [RequisitionController::class, 'delete']);
// REQUISITION REPORT 
Route::get('getInitialStockReport', [RequisitionController::class, 'getInitialStockReport']);
Route::get('getAllRequisitionReport', [RequisitionController::class, 'getAllRequisitionReport']);
Route::get('requisitionApprovalReport', [RequisitionController::class, 'requisitionApprovalReport']);
Route::get('getRequisitioIssuenReport', [RequisitionController::class, 'getRequisitioIssuenReport']);

// REQUISITION DETAIL
Route::get('requisitionDetail', [RequisitionDetailController::class, 'index']);
Route::get('requisitionDetail/{id}', [RequisitionDetailController::class, 'show']);
Route::post('requisitionDetail', [RequisitionDetailController::class, 'store']);
Route::post('saveBulkItemRequisitionDetail', [RequisitionDetailController::class, 'saveBulkItemRequisitionDetail']);
Route::put('requisitionDetail/{id}', [RequisitionDetailController::class, 'update']);
Route::delete('requisitionDetail/{id}', [RequisitionDetailController::class, 'delete']);

// REQUISITION APPROVAL
Route::get('requisitionApproval', [RequisitionApprovalController::class, 'index']);
Route::get('requisitionApproval/{id}', [RequisitionApprovalController::class, 'show']);
Route::post('requisitionApproval', [RequisitionApprovalController::class, 'store']);
Route::put('requisitionApproval/{id}', [RequisitionApprovalController::class, 'update']);
Route::delete('requisitionApproval/{id}', [RequisitionApprovalController::class, 'delete']);

// REQUISITION ISSUES
Route::get('requisitionIssue', [RequisitionIssueController::class, 'index']);
Route::get('requisitionIssue/{id}', [RequisitionIssueController::class, 'show']);
Route::post('requisitionIssue', [RequisitionIssueController::class, 'store']);
Route::put('requisitionIssue/{id}', [RequisitionIssueController::class, 'update']);
Route::delete('requisitionIssue/{id}', [RequisitionIssueController::class, 'delete']);

// PRODUCT PRICING
Route::get('productPricing', [ProductPricingController::class, 'index']);
Route::get('itemPricingId', [ProductPricingController::class, 'productPricingId']);
Route::get('productPricing/{id}', [ProductPricingController::class, 'show']);
Route::post('productPricing', [ProductPricingController::class, 'store']);
Route::put('productPricing/{id}', [ProductPricingController::class, 'update']);
Route::put('productPricingRestore/{id}', [ProductPricingController::class, 'restore']);
Route::delete('productPricingSoftDelete/{id}', [ProductPricingController::class, 'softDelete']);
Route::delete('productPricingDeleteSoftDeletedPermanent/{id}', [ProductPricingController::class, 'permanentDeleteSoftDeleted']);
Route::get('productPricingSoftDeleted', [ProductPricingController::class, 'softDeleted']);
Route::get('productPricingGetBothDelAndSoft', [ProductPricingController::class, 'notesWithSoftDelete']);

// PRODUCT PRICING DETAIL
Route::get('PricingDetail', [ProductPricingDetailController::class, 'index']);
Route::get('PricingDetail/{id}', [ProductPricingDetailController::class, 'show']);
Route::post('PricingDetail', [ProductPricingDetailController::class, 'store']);
Route::put('PricingDetail/{id}', [ProductPricingDetailController::class, 'update']);
Route::put('PricingDetailRestore/{id}', [ProductPricingDetailController::class, 'restore']);
Route::delete('PricingDetailSoftDelete/{id}', [ProductPricingDetailController::class, 'softDelete']);
Route::delete('PricingDetailDeleteSoftDeletedPermanent/{id}', [ProductPricingDetailController::class, 'permanentDeleteSoftDeleted']);
Route::get('PricingDetailSoftDeleted', [ProductPricingDetailController::class, 'softDeleted']);
Route::get('PricingDetailGetBothDelAndSoft', [ProductPricingDetailController::class, 'notesWithSoftDelete']);

// PRODUCT OUT OF STOCK REQUEST
Route::get('outOfStockRequest', [OutOfStockRequestController::class, 'index']);
Route::get('pendingRequest', [OutOfStockRequestController::class, 'pendingRequest']);
Route::get('completedRequest', [OutOfStockRequestController::class, 'completedRequest']);
Route::get('outOfStockRequest/{id}', [OutOfStockRequestController::class, 'show']);
Route::post('outOfStockRequest', [OutOfStockRequestController::class, 'store']);
Route::put('outOfStockRequest/{id}', [OutOfStockRequestController::class, 'update']);
Route::put('outOfStockRequestRestore/{id}', [OutOfStockRequestController::class, 'restore']);
Route::delete('outOfStockRequestSoftDelete/{id}', [OutOfStockRequestController::class, 'softDelete']);
Route::delete('outOfStockRequestDeleteSoftDeletedPermanent/{id}', [OutOfStockRequestController::class, 'permanentDeleteSoftDeleted']);
Route::get('outOfStockRequestSoftDeleted', [OutOfStockRequestController::class, 'softDeleted']);
Route::get('outOfStockRequestGetBothDelAndSoft', [OutOfStockRequestController::class, 'notesWithSoftDelete']);

// manual Invoice Entry
Route::get('manualInvoiceEntry', [ManualInvoiceEntryController::class, 'index']);
Route::get('manualInvoiceEntry/{id}', [ManualInvoiceEntryController::class, 'show']);
Route::post('manualInvoiceEntry', [ManualInvoiceEntryController::class, 'store']);
Route::put('manualInvoiceEntry/{id}', [ManualInvoiceEntryController::class, 'update']);
Route::delete('manualInvoiceEntry/{id}', [ManualInvoiceEntryController::class, 'delete']);
Route::put('restoreEntry/{id}', [ManualInvoiceEntryController::class, 'restore']);
Route::delete('softDeleteEntry/{id}', [ManualInvoiceEntryController::class, 'softDelete']);
Route::delete('deleteEntryPermanently/{id}', [ManualInvoiceEntryController::class, 'permanentDeleteSoftDeleted']);
Route::get('softDeletedEntry', [ManualInvoiceEntryController::class, 'softDeleted']);

//  TOGGLE VALUE 
// Route::get('toggleValue', [ToggleValueController::class, 'index']);

//  PRESENTATION
Route::get('presentations', [PresentationController::class, 'index']);
Route::get('countPresentation', [PresentationController::class, 'countPresentation']);
Route::get('activePresentation', [PresentationController::class, 'activePresentation']);
Route::get('presentations/{id}', [PresentationController::class, 'show']);
Route::post('presentations', [PresentationController::class, 'store']);
Route::put('presentations/{id}', [PresentationController::class, 'update']);
Route::delete('presentations/{id}', [PresentationController::class, 'delete']);
Route::put('presentationsRestore/{id}', [PresentationController::class, 'restore']);
Route::delete('presentationsSoftDelete/{id}', [PresentationController::class, 'softDelete']);
Route::delete('presentationsDeleteSoftDeletedPermanent/{id}', [PresentationController::class, 'permanentDeleteSoftDeleted']);
Route::get('presentationsSoftDeleted', [PresentationController::class, 'softDeleted']);

// ORDER
Route::get('orders', [OrderController::class, 'index']);
Route::get('OrdersPendingPayment', [OrderController::class, 'OrdersPendingPayment']);
Route::get('OrdersUndertakingPayment', [OrderController::class, 'OrdersUndertakingPayment']);
Route::get('allSalesByDateRange', [OrderController::class, 'allSalesByDateRange']);
Route::get('allSalesByDateRangeFilter', [OrderController::class, 'allSalesByDateRangeFilter']);
Route::get('allSalesByDateRangeReport', [OrderController::class, 'allSalesByDateRangeReport']);
Route::get('posSalesByDateRange', [OrderController::class, 'posSalesByDateRange']);
Route::get('dailyReturnSales', [OrderController::class, 'dailyReturnSales']);
Route::get('returnSales', [OrderController::class, 'returnSales']);
Route::get('posReturnSales', [OrderController::class, 'posReturnSales']);
Route::get('cashierItemReport', [OrderController::class, 'cashierItemReport']);
Route::get('cashierItemReportFilter', [OrderController::class, 'cashierItemReportFilter']);
Route::get('orderWithDetails', [OrderController::class, 'orderWithDetails']);
Route::get('orderDetailList', [OrderController::class, 'orderDetailList']);
Route::get('dailySales', [OrderController::class, 'dailySales']);
Route::get('dailySalesCalculation', [OrderController::class, 'dailySalesCalculation']);
Route::get("posStartWithFilter/{parameter}", [OrderController::class, "posStartWithFilter"]);
Route::get("posContainFilter/{parameter}", [OrderController::class, "posContainFilter"]);
Route::get("adminPosContainFilter/{parameter}", [OrderController::class, "adminPosContainFilter"]);
Route::get("cashierSalesDetail/{id}", [OrderController::class, "cashierSalesDetail"]);
Route::get('orderItems/{id}', [OrderController::class, 'orderItems']);
Route::get('weeklySales', [OrderController::class, 'weeklySales']);
Route::get('monthlySales', [OrderController::class, 'monthlySales']);
Route::get('lastMonthlySales', [OrderController::class, 'lastMonthlySales']);
Route::get('cashiers', [OrderController::class, 'cashiers']);
Route::get('checkout', [OrderController::class, 'checkout']);
Route::get('salesInvoice', [OrderController::class, 'salesInvoice']);
Route::get('topOneSales', [OrderController::class, 'topOneSales']);
Route::get('cashiersTotal', [OrderController::class, 'cashiersTotal']);
Route::get('orders/{id}', [OrderController::class, 'show']);
Route::post('orders', [OrderController::class, 'store']);
Route::post('hotelOrders', [OrderController::class, 'hotelOrders']);
Route::post('orderPayment', [OrderController::class, 'orderPayment']);
Route::put('orders/{id}', [OrderController::class, 'update']);
Route::delete('orders/{id}', [OrderController::class, 'delete']);
Route::put('ordersRestore/{id}', [OrderController::class, 'restore']);
Route::delete('ordersSoftDelete/{id}', [OrderController::class, 'softDelete']);
Route::delete('ordersDeleteSoftDeletedPermanent/{id}', [OrderController::class, 'permanentDeleteSoftDeleted']);
Route::get('ordersSoftDeleted', [OrderController::class, 'softDeleted']);

// Stock Level
Route::get('getStockLevel', [StockLevelController::class, 'getStockLevel']);

// CLOSING BALANCE
Route::get('closingBalance', [ClosingBalanceController::class, 'index']);
Route::get('closingBalance/{id}', [ClosingBalanceController::class, 'show']);
Route::post('closingBalance', [ClosingBalanceController::class, 'store']);
Route::put('closingBalance/{id}', [ClosingBalanceController::class, 'update']);
Route::delete('closingBalance/{id}', [ClosingBalanceController::class, 'delete']);
Route::put('closingBalRestore/{id}', [ClosingBalanceController::class, 'restore']);
Route::delete('closingBalSoftDelete/{id}', [ClosingBalanceController::class, 'softDelete']);
Route::delete('closingBalDeleteSoftDeletedPermanent/{id}', [ClosingBalanceController::class, 'permanentDeleteSoftDeleted']);
Route::get('closingBalSoftDeleted', [ClosingBalanceController::class, 'softDeleted']);

// ORDER DETAIL
Route::get('orderDetail', [OrderDetailController::class, 'index']);
Route::get('topSales', [OrderDetailController::class, 'topSales']);
Route::get('commonlySoldItem', [OrderDetailController::class, 'commonlySoldItem']);
Route::get('softDeleteByOrderId/{id}', [OrderDetailController::class, 'softDeleteByOrderId']);
Route::get('orderDetail/{id}', [OrderDetailController::class, 'show']);
Route::post('saveBulkOrderDetails', [OrderDetailController::class, 'saveBulkOrderDetails']);
Route::post('orderDetail', [OrderDetailController::class, 'store']);
Route::put('orderDetail/{id}', [OrderDetailController::class, 'update']);
Route::put('orderDetailOrder/{order_id}', [OrderDetailController::class, 'orderDetailOrder']);
Route::delete('orderDetail/{id}', [OrderDetailController::class, 'delete']);
Route::put('orderDetailRestore/{id}', [OrderDetailController::class, 'restore']);
Route::delete('orderDetailSoftDelete/{id}', [OrderDetailController::class, 'softDelete']);
Route::delete('orderDetailDeleteSoftDeletedPermanent/{id}', [OrderDetailController::class, 'permanentDeleteSoftDeleted']);
Route::get('orderDetailSoftDeleted', [OrderDetailController::class, 'softDeleted']);

// COMPANY INFO
Route::get('companyInfo', [CompanyInfoController::class, 'index']);
Route::get('companyInfo/{id}', [CompanyInfoController::class, 'show']);
Route::post('companyInfo', [CompanyInfoController::class, 'store']);
Route::put('companyInfo/{id}', [CompanyInfoController::class, 'update']);
Route::delete('companyInfo/{id}', [CompanyInfoController::class, 'delete']);
Route::put('companyInfoRestore/{id}', [CompanyInfoController::class, 'restore']);
Route::delete('companyInfoSoftDelete/{id}', [CompanyInfoController::class, 'softDelete']);
Route::delete('companyInfoDeleteSoftDeletedPermanent/{id}', [CompanyInfoController::class, 'permanentDeleteSoftDeleted']);
Route::get('companyInfoSoftDeleted', [CompanyInfoController::class, 'softDeleted']);

// USER ROLE
Route::get('userRole', [UserRoleController::class, 'index']);
Route::get('roleSetup', [UserRoleController::class, 'roleSetup']);
Route::get('activeRole', [UserRoleController::class, 'activeRole']);
Route::get('userRole/{id}', [UserRoleController::class, 'show']);
Route::post('userRole', [UserRoleController::class, 'store']);
Route::put('userRole/{id}', [UserRoleController::class, 'update']);
Route::delete('userRole/{id}', [UserRoleController::class, 'delete']);
Route::put('userRoleRestore/{id}', [UserRoleController::class, 'restore']);
Route::delete('userRoleSoftDelete/{id}', [UserRoleController::class, 'softDelete']);
Route::delete('userRoleDeleteSoftDeletedPermanent/{id}', [UserRoleController::class, 'permanentDeleteSoftDeleted']);
Route::get('userRoleSoftDeleted', [UserRoleController::class, 'softDeleted']);

// SUPPLIERS
Route::get('suppliers', [SupplierController::class, 'index']);
Route::get('supplierOrders', [SupplierController::class, 'supplierOrders']);
Route::get('paidSupplierOrders', [SupplierController::class, 'paidSupplierOrders']);
Route::get('activeSuppliers', [SupplierController::class, 'activeSuppliers']);
Route::get('suppliers/{id}', [SupplierController::class, 'show']);
Route::post('suppliers', [SupplierController::class, 'store']);
Route::put('suppliers/{id}', [SupplierController::class, 'update']);
Route::delete('suppliers/{id}', [SupplierController::class, 'delete']);
Route::put('restore/{id}', [SupplierController::class, 'restore']);
Route::delete('softDelete/{id}', [SupplierController::class, 'softDelete']);
Route::delete('deleteSoftDeletedPermanent/{id}', [SupplierController::class, 'permanentDeleteSoftDeleted']);
Route::get('softDeleted', [SupplierController::class, 'softDeleted']);

// MARKUP
Route::get('markup', [MarkupController::class, 'index']);
Route::get('markup/{id}', [MarkupController::class, 'show']);
Route::post('markup', [MarkupController::class, 'store']);
Route::put('markup/{id}', [MarkupController::class, 'update']);
Route::delete('markup/{id}', [MarkupController::class, 'delete']);
Route::put('restore/{id}', [MarkupController::class, 'restore']);
Route::delete('softDelete/{id}', [MarkupController::class, 'softDelete']);
Route::delete('deleteSoftDeletedPermanent/{id}', [MarkupController::class, 'permanentDeleteSoftDeleted']);
Route::get('softDeleted', [MarkupController::class, 'softDeleted']);

// CUSTOMER
Route::get('customer', [CustomerController::class, 'index']);
Route::get('customer/{id}', [CustomerController::class, 'show']);
Route::post('customer', [CustomerController::class, 'store']);
Route::put('customer/{id}', [CustomerController::class, 'update']);
Route::delete('customer/{id}', [CustomerController::class, 'delete']);
Route::put('restore/{id}', [CustomerController::class, 'restore']);
Route::delete('softDelete/{id}', [CustomerController::class, 'softDelete']);
Route::delete('deleteSoftDeletedPermanent/{id}', [CustomerController::class, 'permanentDeleteSoftDeleted']);
Route::get('softDeleted', [CustomerController::class, 'softDeleted']);

// VAT
Route::get('vat', [VatController::class, 'index']);
Route::get('vat/{id}', [VatController::class, 'show']);
Route::post('vat', [VatController::class, 'store']);
Route::put('vat/{id}', [VatController::class, 'update']);
Route::delete('vat/{id}', [VatController::class, 'delete']);

// Add To Setup
Route::get('addToSetup', [AddToSetupController::class, 'index']);
Route::get('addToSetup/{id}', [AddToSetupController::class, 'show']);
Route::post('addToSetup', [AddToSetupController::class, 'store']);
Route::put('addToSetup/{id}', [AddToSetupController::class, 'update']);
Route::delete('addToSetup/{id}', [AddToSetupController::class, 'delete']);

// STOCKED ITEMS 
Route::get('stockedItem', [StockedItemController::class, 'index']);
Route::get('selectAllStockedItems', [StockedItemController::class, 'selectAllStockedItems']);
Route::get('PosStockBalance', [StockedItemController::class, 'PosStockBalance']);
Route::get('unfinishedStock', [StockedItemController::class, 'unfinishedStock']);
Route::get('finishedStock', [StockedItemController::class, 'finishedStock']);
Route::get('getPosProducts', [StockedItemController::class, 'getPosProducts']);
Route::get('getPoolProducts', [StockedItemController::class, 'getPoolProducts']);
Route::get('issueStoreProducts/{storeId}', [StockedItemController::class, 'issueStoreProducts']);
Route::get('issueStoreContainFilter/{storeId}/{parameter}', [StockedItemController::class, 'issueStoreContainFilter']);
Route::get('issueStorePagination/{storeId}', [StockedItemController::class, 'issueStorePagination']);
Route::get('pharmacyPagination', [StockedIteemController::class, 'pharmacyPagination']);
Route::get("containFilter/{parameter}", [StockedItemController::class, "containFilter"]);
Route::get('stockedItem/{id}', [StockedItemController::class, 'show']);
Route::post('initiateStock', [StockedItemController::class, 'initiateStock']);
Route::post('stockedItem', [StockedItemController::class, 'store']);
Route::put('stockedItem/{id}', [StockedItemController::class, 'update']);
Route::delete('stockedItem/{id}', [StockedItemController::class, 'delete']);
Route::put('stockedItemRestore/{id}', [StockedItemController::class, 'restore']);
Route::delete('stockedItemSoftDelete/{id}', [StockedItemController::class, 'softDelete']);
Route::delete('stockedItemDeleteSoftDeletedPermanent/{id}', [StockedItemController::class, 'permanentDeleteSoftDeleted']);
Route::get('stockedItemSoftDeleted', [StockedItemController::class, 'softDeleted']);
// INITIAL STOCK REPORT
Route::get('initiateStockReport/{storeId}', [StockedItemController::class, 'initiateStockReport']);

// WAREHOUSE STOCKED ITEMS
Route::get('warehouseStockedItems', [WarehouseStockedItemsController::class, 'index']);
Route::get('allWarehouseStockedItems', [WarehouseStockedItemsController::class, 'allWarehouseStockedItems']);
Route::get('unfinishedWarehouseStock', [WarehouseStockedItemsController::class, 'unfinishedWarehouseStock']);
Route::get('finishedWarehouseStock', [WarehouseStockedItemsController::class, 'finishedWarehouseStock']);
Route::get('warehouseProducts', [WarehouseStockedItemsController::class, 'warehouseProducts']);
Route::get('warehouseProductsStockBalance', [WarehouseStockedItemsController::class, 'warehouseProductsStockBalance']);
Route::get('warehousePagination', [WarehouseStockedItemsController::class, 'warehousePagination']);
Route::get("warehouseContainFilter/{parameter}", [WarehouseStockedItemsController::class, "warehouseContainFilter"]);
Route::get("getWarehouseContainFilter/{parameter}", [WarehouseStockedItemsController::class, "getWarehouseContainFilter"]);
Route::get('warehouseStockedItems/{id}', [WarehouseStockedItemsController::class, 'show']);
Route::post('warehouseInitiateStock', [WarehouseStockedItemsController::class, 'warehouseInitiateStock']);
Route::post('warehouseStockedItems', [WarehouseStockedItemsController::class, 'store']);
Route::put('warehouseStockedItems/{id}', [WarehouseStockedItemsController::class, 'update']);
Route::delete('warehouseStockedItems/{id}', [WarehouseStockedItemsController::class, 'delete']);
Route::put('restoreWarehouseDelItems/{id}', [WarehouseStockedItemsController::class, 'restore']);
Route::delete('warehouseDelItemsSoftDelete/{id}', [WarehouseStockedItemsController::class, 'softDelete']);
Route::delete('warehouseDeleteSoftDeletedPermanent/{id}', [WarehouseStockedItemsController::class, 'permanentDeleteSoftDeleted']);
Route::get('warehouseSoftDeleted', [WarehouseStockedItemsController::class, 'softDeleted']);
// INITIAL STOCK REPORT
Route::get('warehouseInitiateStockReport/{storeId}', [WarehouseStockedItemsController::class, 'warehouseInitiateStockReport']);

// PURCHASE ORDER DETAIL
Route::get('purchaseOrderDetail', [PurchaseOrderDetailController::class, 'index']);
Route::get('purchaseOrderDetail/{id}', [PurchaseOrderDetailController::class, 'show']);
Route::post('purchaseOrderDetail', [PurchaseOrderDetailController::class, 'store']);
Route::put('purchaseOrderDetail/{id}', [PurchaseOrderDetailController::class, 'update']);
Route::delete('purchaseOrderDetail/{id}', [PurchaseOrderDetailController::class, 'delete']);

// PURCHASE ORDER REQUEST
Route::get('purchaseOrderRequest', [PurchaseOrderRequestController::class, 'index']);
Route::get('purchaseOrderRequestNo', [PurchaseOrderRequestController::class, 'PurchaseOrderRequestNo']);
Route::get('purchaseOrderRequest/{id}', [PurchaseOrderRequestController::class, 'show']);
Route::post('purchaseOrderRequest', [PurchaseOrderRequestController::class, 'store']);
Route::put('purchaseOrderRequest/{id}', [PurchaseOrderRequestController::class, 'update']);
Route::delete('purchaseOrderRequest/{id}', [PurchaseOrderRequestController::class, 'delete']);

// PURCHASE ORDER
Route::get('purchaseOrder', [PurchaseOrderController::class, 'index']);
Route::get('unapprovedOrders', [PurchaseOrderController::class, 'unapprovedOrders']);
Route::get('purchaseOrderSerial', [PurchaseOrderController::class, 'purchaseOrderSerial']);
Route::get('topOneOrder', [PurchaseOrderController::class, 'topOneOrder']);
Route::get('purchaseOrderNo', [PurchaseOrderController::class, 'purchaseOrderNo']);
Route::get('purchaseOrder/{id}', [PurchaseOrderController::class, 'show']);

Route::get('purchaseOrderReceiveDetail/{id}',[PurchaseOrderController::class, 'purchaseOrderReceiveDetail']);
Route::get('purchaseOrderReceiveDetailReport/{id}',[PurchaseOrderController::class, 'getPurchaseOrderReceiveDetailReport']);
Route::get('purchaseOrderDetailReport/{id}',[PurchaseOrderController::class, 'getPurchaseOrderDetailReport']);

// Route::get('purchaseOrderReceiveDetail/{id}', [PurchaseOrderController::class, 'purchaseOrderReceiveDetail']);
Route::get('noWarehousePurchaseOrderReceiveDetail/{id}', [PurchaseOrderController::class, 'noWarehousePurchaseOrderReceiveDetail']);
Route::post('savePurchaseOrder', [PurchaseOrderController::class, 'purchaseOrder']);
Route::post('purchaseOrder', [PurchaseOrderController::class, 'store']);
Route::post('saveNoWarehousePurchaseOrder', [PurchaseOrderController::class, 'saveNoWarehousePurchaseOrder']);
Route::put('purchaseOrderApproval/{id}', [PurchaseOrderController::class, 'purchaseOrderApproval']);
Route::put('noWarehousePurchaseOrderApproval/{id}', [PurchaseOrderController::class, 'noWarehousePurchaseOrderApproval']);
Route::put('purchaseOrderReceived/{id}', [PurchaseOrderController::class, 'purchaseOrderReceived']);
Route::put('noWarehousePurchaseOrderReceived/{id}', [PurchaseOrderController::class, 'noWarehousePurchaseOrderReceived']);
Route::delete('purchaseOrder/{id}', [PurchaseOrderController::class, 'delete']);
Route::put('restore/{id}', [PurchaseOrderController::class, 'restore']);
Route::delete('softDelete/{id}', [PurchaseOrderController::class, 'softDelete']);
Route::delete('deleteSoftDeletedPermanent/{id}', [PurchaseOrderController::class, 'permanentDeleteSoftDeleted']);
Route::get('softDeleted', [PurchaseOrderController::class, 'softDeleted']);
// PURCHASE ORDER REPORT
Route::get('getPurchaseOrderReport', [PurchaseOrderController::class, 'getPurchaseOrderReport']);
Route::get('getPurchaseOrderReceiveReport', [PurchaseOrderController::class, 'getPurchaseOrderReceiveReport']);

// PURCHASE ORDER PAYMENT 
Route::get('orderPayment', [OrderPaymentController::class, 'index']);
Route::get('orderPaymentId', [OrderPaymentController::class, 'orderPaymentId']);
Route::get('paymentWithOrder', [OrderPaymentController::class, 'paymentWithOrder']);
Route::get('unapprovedPayments', [OrderPaymentController::class, 'unapprovedPayments']);
Route::get('purchaseOPaymentNo', [OrderPaymentController::class, 'purchaseOPaymentNo']);
Route::get('orderPayment/{id}', [OrderPaymentController::class, 'show']);
Route::post('orderPayment', [OrderPaymentController::class, 'store']);
Route::put('orderPayment/{id}', [OrderPaymentController::class, 'update']);
Route::delete('orderPayment/{id}', [OrderPaymentController::class, 'delete']);
Route::put('restore/{id}', [OrderPaymentController::class, 'restore']);
Route::delete('softDelete/{id}', [OrderPaymentController::class, 'softDelete']);
Route::delete('deleteSoftDeletedPermanent/{id}', [OrderPaymentController::class, 'permanentDeleteSoftDeleted']);
Route::get('softDeleted', [OrderPaymentController::class, 'softDeleted']);

// STOCK ADJUSTMENT 
Route::get('adjustment', [StockAdjustmentController::class, 'index']);
Route::get('otherStoresAdjustments', [StockAdjustmentController::class, 'otherStoresAdjustments']);
Route::get('unapprovedAdjustments', [StockAdjustmentController::class, 'unapprovedAdjustments']);
Route::get('stockAdjustmentId', [StockAdjustmentController::class, 'stockAdjustmentId']);
Route::get('lastAdjustedItem', [StockAdjustmentController::class, 'lastAdjustedItem']);
Route::get('adjustment/{id}', [StockAdjustmentController::class, 'show']);
Route::post('adjustment', [StockAdjustmentController::class, 'store']);
Route::put('adjustment/{id}', [StockAdjustmentController::class, 'update']);
Route::delete('adjustment/{id}', [StockAdjustmentController::class, 'delete']);
Route::put('stockAdjustRestore/{id}', [StockAdjustmentController::class, 'restore']);
Route::delete('stockAdjustSoftDelete/{id}', [StockAdjustmentController::class, 'softDelete']);
Route::delete('stockAdjustDeleteSoftDeletedPermanent/{id}', [StockAdjustmentController::class, 'permanentDeleteSoftDeleted']);
Route::get('stockAdjustSoftDeleted', [StockAdjustmentController::class, 'softDeleted']);

// STOCK ADJUSTMENT DETAIL
Route::get('adjustmentDetail', [StockAdjustmentDetailController::class, 'index']);
Route::get('adjustmentDetail/{id}', [StockAdjustmentDetailController::class, 'show']);
Route::post('adjustmentDetail', [StockAdjustmentDetailController::class, 'store']);
Route::put('adjustmentDetail/{id}', [StockAdjustmentDetailController::class, 'update']);
Route::delete('adjustmentDetail/{id}', [StockAdjustmentDetailController::class, 'delete']);
Route::put('adjustDetailRestore/{id}', [StockAdjustmentDetailController::class, 'restore']);
Route::delete('adjustDetailSoftDelete/{id}', [StockAdjustmentDetailController::class, 'softDelete']);
Route::delete('adjustDetailDeleteSoftDeletedPermanent/{id}', [StockAdjustmentDetailController::class, 'permanentDeleteSoftDeleted']);
Route::get('adjustDetailSoftDeleted', [StockAdjustmentDetailController::class, 'softDeleted']);

// WAREHOUSE STOCK ADJUSTMENT 
Route::get('warehouseAdjustments', [StockAdjustmentWarehouseController::class, 'index']);
Route::get('warehouseAdjustmentsDetail', [StockAdjustmentWarehouseController::class, 'warehouseAdjustmentsDetail']);
Route::get('warehouseAdjustmentsDetailByStore/{storeId}', [StockAdjustmentWarehouseController::class, 'warehouseAdjustmentsDetailByStore']);
Route::get('warehouseAdjustmentsDetailByStoreId/{storeId}', [StockAdjustmentWarehouseController::class, 'warehouseAdjustmentsDetailByStoreId']);
Route::get('unapprovedWarehouseAdjustments', [StockAdjustmentWarehouseController::class, 'unapprovedAdjustments']);
Route::get('warehouseAdjustments/{id}', [StockAdjustmentWarehouseController::class, 'show']);
Route::post('warehouseAdjustments', [StockAdjustmentWarehouseController::class, 'store']);
Route::put('warehouseAdjustments/{id}', [StockAdjustmentWarehouseController::class, 'update']);
Route::delete('warehouseAdjustments/{id}', [StockAdjustmentWarehouseController::class, 'delete']);
Route::put('warehouseAdjustmentsRestore/{id}', [StockAdjustmentWarehouseController::class, 'restore']);
Route::delete('warehouseAdjustmentsAdjustSoftDelete/{id}', [StockAdjustmentWarehouseController::class, 'softDelete']);
Route::delete('warehouseAdjustmentsDeleteSoftDeletedPermanent/{id}', [StockAdjustmentWarehouseController::class, 'permanentDeleteSoftDeleted']);
Route::get('warehouseAdjustmentsSoftDeleted', [StockAdjustmentWarehouseController::class, 'softDeleted']);

// WAREHOUSE STOCK ADJUSTMENT DETAIL
Route::get('ajustmentWarehouseDetail', [StockAdjustmentWarehouseDetailController::class, 'index']);
Route::get('ajustmentWarehouseDetail/{id}', [StockAdjustmentWarehouseDetailController::class, 'show']);
Route::post('ajustmentWarehouseDetail', [StockAdjustmentWarehouseDetailController::class, 'store']);
Route::put('ajustmentWarehouseDetail/{id}', [StockAdjustmentWarehouseDetailController::class, 'update']);
Route::delete('ajustmentWarehouseDetail/{id}', [StockAdjustmentWarehouseDetailController::class, 'delete']);
Route::put('ajustmentWarehouseDetailRestore/{id}', [StockAdjustmentWarehouseDetailController::class, 'restore']);
Route::delete('ajustmentWarehouseDetailSoftDelete/{id}', [StockAdjustmentWarehouseDetailController::class, 'softDelete']);
Route::delete('ajustmentWarehouseDetailDeleteSoftDeletedPermanent/{id}', [StockAdjustmentWarehouseDetailController::class, 'permanentDeleteSoftDeleted']);
Route::get('ajustmentWarehouseDetailSoftDeleted', [StockAdjustmentWarehouseDetailController::class, 'softDeleted']);

// INTERNAL ITEM USAGE 
Route::get('internalUsage', [InternalUsageController::class, 'index']);
Route::get('usageId', [InternalUsageController::class, 'getUsageId']);
Route::get('lastItemUsed', [InternalUsageController::class, 'lastItemUsed']);
Route::get('internalUsage/{id}', [InternalUsageController::class, 'show']);
Route::post('internalUsage', [InternalUsageController::class, 'store']);
Route::put('internalUsage/{id}', [InternalUsageController::class, 'update']);
Route::delete('internalUsage/{id}', [InternalUsageController::class, 'delete']);
Route::put('usageRestore/{id}', [InternalUsageController::class, 'restore']);
Route::delete('usageSoftDelete/{id}', [InternalUsageController::class, 'softDelete']);
Route::delete('usageDeleteSoftDeletedPermanent/{id}', [InternalUsageController::class, 'permanentDeleteSoftDeleted']);
Route::get('usageSoftDeleted', [InternalUsageController::class, 'softDeleted']);

// INTERNAL ITEM USAGE DETAIL
Route::get('internalUsageDetail', [InternalUsageDetailController::class, 'index']);
Route::get('internalUsageDetail/{id}', [InternalUsageDetailController::class, 'show']);
Route::post('internalUsageDetail', [InternalUsageDetailController::class, 'store']);
Route::post('saveBulkItemUsageDetails', [InternalUsageDetailController::class, 'saveBulkItemUsageDetails']);
Route::put('internalUsageDetail/{id}', [InternalUsageDetailController::class, 'update']);
Route::delete('internalUsageDetail/{id}', [InternalUsageDetailController::class, 'delete']);
Route::put('usageDetailRestore/{id}', [InternalUsageDetailController::class, 'restore']);
Route::delete('usageSoftDelete/{id}', [InternalUsageDetailController::class, 'softDelete']);
Route::delete('usageDetailDeleteSoftDeletedPermanent/{id}', [InternalUsageDetailController::class, 'permanentDeleteSoftDeleted']);
Route::get('usageDetailSoftDeleted', [InternalUsageDetailController::class, 'softDeleted']);

// NOTE
Route::get('note', [NoteController::class, 'index']);
Route::get('note/{id}', [NoteController::class, 'show']);
Route::post('note', [NoteController::class, 'store']);
Route::put('note/{id}', [NoteController::class, 'update']);
Route::delete('note/{id}', [NoteController::class, 'delete']);
Route::put('restoreNote/{id}', [NoteController::class, 'restore']);
Route::delete('softDeleteNote/{id}', [NoteController::class, 'softDelete']);
Route::delete('deleteNotePermanently/{id}', [NoteController::class, 'permanentDeleteSoftDeleted']);
Route::get('softDeletedNote', [NoteController::class, 'softDeleted']);

// servicePlace
Route::get('servicePlace', [ServicePlaceController::class, 'index']);
Route::get('servicePlace/{id}', [ServicePlaceController::class, 'show']);
Route::post('servicePlace', [ServicePlaceController::class, 'store']);
Route::put('servicePlace/{id}', [ServicePlaceController::class, 'update']);
Route::delete('servicePlace/{id}', [ServicePlaceController::class, 'delete']);
Route::put('servicePlaceRestore/{id}', [ServicePlaceController::class, 'restore']);
Route::delete('servicePlaceSoftDelete/{id}', [ServicePlaceController::class, 'softDelete']);
Route::delete('SPdeleteSoftDeletedPermanent/{id}', [ServicePlaceController::class, 'permanentDeleteSoftDeleted']);
Route::get('servicePlaceSoftDeleted', [ServicePlaceController::class, 'softDeleted']);

// Item Type
Route::get('itemType', [ItemTypeController::class, 'index']);
Route::get('itemType/{id}', [ItemTypeController::class, 'show']);
Route::post('itemType', [ItemTypeController::class, 'store']);
Route::put('itemType/{id}', [ItemTypeController::class, 'update']);
Route::delete('itemType/{id}', [ItemTypeController::class, 'delete']);
Route::put('itemTypeRestore/{id}', [ItemTypeController::class, 'restore']);
Route::delete('softDeleteItemType/{id}', [ItemTypeController::class, 'softDelete']);
Route::delete('itemTypedeleteSoftDeletedPermanent/{id}', [ItemTypeController::class, 'permanentDeleteSoftDeleted']);
Route::get('itemTypeSoftDeleted', [ItemTypeController::class, 'softDeleted']);

// serviceCenter
Route::get('serviceCenter', [ServiceCenterController::class, 'index']);
Route::get('serviceCenter/{id}', [ServiceCenterController::class, 'show']);
Route::post('serviceCenter', [ServiceCenterController::class, 'store']);
Route::put('serviceCenter/{id}', [ServiceCenterController::class, 'update']);
Route::delete('serviceCenter/{id}', [ServiceCenterController::class, 'delete']);
Route::put('serviceCenterRestore/{id}', [ServiceCenterController::class, 'restore']);
Route::delete('serviceCenterSoftDelete/{id}', [ServiceCenterController::class, 'softDelete']);
Route::delete('SCdeleteSoftDeletedPermanent/{id}', [ServiceCenterController::class, 'permanentDeleteSoftDeleted']);
Route::get('serviceCenterSoftDeleted', [ServiceCenterController::class, 'softDeleted']);

// DEPOSIT PAYMENT
Route::get('depositPayment', [DepositPaymentController::class, 'index']);
Route::get('countDepositPayment', [DepositPaymentController::class, 'countDepositPayment']);
Route::get('depositPaymentByRange', [DepositPaymentController::class, 'depositPaymentByRange']);
Route::get('depositPaymentFilter/{parameter}', [DepositPaymentController::class, 'depositPaymentFilter']);
Route::get('cashierDepositTotal', [DepositPaymentController::class, 'cashierDepositTotal']);
Route::get('totalDeposit', [DepositPaymentController::class, 'totalDeposit']);
Route::get('depositPayment/{id}', [DepositPaymentController::class, 'show']);
Route::post('depositPayment', [DepositPaymentController::class, 'store']);
Route::put('depositPayment/{id}', [DepositPaymentController::class, 'update']);
Route::delete('depositPayment/{id}', [DepositPaymentController::class, 'delete']);
Route::put('depositPaymentRestore/{id}', [DepositPaymentController::class, 'restore']);
Route::delete('softDeleteDeposit/{id}', [DepositPaymentController::class, 'softDelete']);
Route::delete('deleteDepositPermanent/{id}', [DepositPaymentController::class, 'permanentDeleteSoftDeleted']);
Route::get('softDeletedDeposit', [DepositPaymentController::class, 'softDeleted']);

// PURCHASE ORDER PAYMENT 
Route::get('payment', [PaymentController::class, 'index']);
Route::get('allPayments', [PaymentController::class, 'payments']);
Route::get('allPaymentReport', [PaymentController::class, 'allPaymentReport']);
Route::get('countDailyPayment', [PaymentController::class, 'countDailyPayment']);
Route::get('paymentByRange', [PaymentController::class, 'PaymentByRange']);
Route::get('paymentFilter/{parameter}', [PaymentController::class, 'paymentFilter']);
Route::get('cashierPaymentTotal', [PaymentController::class, 'cashierPaymentTotal']);
Route::get('cashierDailyTotalByServicePlace', [PaymentController::class, 'cashierDailyTotalByServicePlace']);
Route::get('totalPayment', [PaymentController::class, 'totalPayment']);
Route::get("searchSoftDeletedPayment/{parameter}", [PaymentController::class, "searchSoftDeletedPayment"]);
Route::get('payment/{id}', [PaymentController::class, 'show']);
Route::post('payment', [PaymentController::class, 'store']);
Route::post('processRoomPayment', [PaymentController::class, 'processRoomPayment']);
Route::post('processOrderPayment', [PaymentController::class, 'processOrderPayment']);
Route::post('processCombinedPayment', [PaymentController::class, 'processCombinedPayment']);
Route::post('payPendingPayment', [PaymentController::class, 'payPendingPayment']);
Route::post('payPendingUndertakingPayment', [PaymentController::class, 'payPendingUndertakingPayment']);
Route::put('payment/{id}', [PaymentController::class, 'update']);
Route::delete('payment/{id}', [PaymentController::class, 'delete']);
Route::put('paymentRestore/{id}', [PaymentController::class, 'restore']);
Route::delete('softDeletePayment/{id}', [PaymentController::class, 'softDelete']);
Route::delete('deletePaymentPermanent/{id}', [PaymentController::class, 'permanentDeleteSoftDeleted']);
Route::get('softDeletedPayment', [PaymentController::class, 'softDeleted']);

// INVOICE AND UDERTAKING
Route::get('invoice', [InvoiceController::class, 'index']);
Route::get('getUndertakingList', [InvoiceController::class, 'getUndertakingList']);
Route::get('invoice', [InvoiceController::class, 'undertakingList']);
Route::get('invoice/{id}', [InvoiceController::class, 'show']);
Route::post('invoice', [InvoiceController::class, 'store']);
Route::put('invoice/{id}', [InvoiceController::class, 'update']);
Route::delete('invoice/{id}', [InvoiceController::class, 'delete']);
Route::put('invoiceRestore/{id}', [InvoiceController::class, 'restore']);
Route::delete('softDeleteInvoice/{id}', [InvoiceController::class, 'softDelete']);
Route::delete('deleteInvoicePermanent/{id}', [InvoiceController::class, 'permanentDeleteSoftDeleted']);
Route::get('softDeletedInvoice', [InvoiceController::class, 'softDeleted']);

// DISCOUNT  
Route::get('discount', [DiscountController::class, 'index']);
Route::get('countDiscounts', [DiscountController::class, 'countDiscounts']);
Route::get('cashierDiscounttTotal', [DiscountController::class, 'cashierDiscounttTotal']);
Route::put('discount/{id}', [DiscountController::class, 'update']);
Route::delete('discount/{id}', [DiscountController::class, 'delete']);
Route::get('totalDiscount', [DiscountController::class, 'totalDiscount']);
Route::post('discount', [DiscountController::class, 'store']);

// UNDERTAKING  
Route::get('undertaking', [UndertakingController::class, 'index']);
Route::get('undertaking/{id}', [UndertakingController::class, 'show']);
Route::delete('undertaking/{id}', [UndertakingController::class, 'delete']);
Route::put('undertaking/{id}', [UndertakingController::class, 'update']);
Route::post('undertaking', [UndertakingController::class, 'store']);

// prescription  
Route::get('prescription', [PrescriptionController::class, 'index']);
Route::get('prescription/{id}', [PrescriptionController::class, 'show']);
Route::delete('prescription/{id}', [PrescriptionController::class, 'delete']);
Route::put('prescription/{id}', [PrescriptionController::class, 'update']);
Route::post('prescription', [PrescriptionController::class, 'store']);

// SMS  
Route::get('sendTestSms', [SmsController::class, 'index']);
Route::get('getRemainingBalance', [SmsController::class, 'getRemainingBalance']);
Route::get('sendTestSms/{id}', [SmsController::class, 'show']);
Route::delete('sendTestSms/{id}', [SmsController::class, 'delete']);
Route::put('sendTestSms/{id}', [SmsController::class, 'update']);
Route::post('sendTestSms', [SmsController::class, 'sendSingleSms']);
Route::post('sendMultipleSms', [SmsController::class, 'sendMultipleSms']);
Route::post('send-personalized', [SmsController::class, 'sendPersonalizedSms']);
Route::post('balance-alert', [SmsController::class, 'sendBalanceAlert']);

// Hotel
Route::prefix('rooms')->group(function () {
    Route::post('/generate', [RoomController::class, 'generate']);
    Route::get('/freeRoom', [RoomController::class, 'freeRoom']);
    Route::get('/freeRoomCount', [RoomController::class, 'freeRoomCount']);
    Route::get('/', [RoomController::class, 'index']);
    Route::get('/activeRooms', [RoomController::class, 'activeRooms']);
    Route::put('/{room}', [RoomController::class, 'update']);
    Route::post('/submit', [RoomController::class, 'submit']);
    Route::get('/detail/{id}', [RoomController::class, 'show']);
});

Route::get('roomType', [RoomTypeController::class, 'index']);
Route::post('roomType', [RoomTypeController::class, 'store']);
Route::get('roomType/{id}', [RoomTypeController::class, 'show']);
Route::put('roomType/{id}', [RoomTypeController::class, 'update']);
Route::delete('roomType/{id}', [RoomTypeController::class, 'delete']);

// UTILITY
Route::get('utility', [UtilityController::class, 'index']);
Route::post('utility', [UtilityController::class, 'store']);
Route::get('utility/{id}', [UtilityController::class, 'show']);
Route::put('utility/{id}', [UtilityController::class, 'update']);
Route::delete('utility/{id}', [UtilityController::class, 'delete']);

// CHECKIN
Route::get('checkins', [CheckinController::class, 'index']);
Route::get('checkinListByDateRanget', [CheckinController::class, 'checkinListByDateRanget']);
Route::get('checkinOnly', [CheckinController::class, 'checkinOnly']);
Route::get('checkinPaymentList', [CheckinController::class, 'checkinPaymentList']);
Route::get('checkinUndertakingtList', [CheckinController::class, 'checkinUndertakingtList']);
Route::get('pendingCheckoutList', [CheckinController::class, 'pendingCheckoutList']);
Route::get('pendingCheckoutNotificationList', [CheckinController::class, 'pendingCheckoutNotificationList']);
Route::get('checkinCount', [CheckinController::class, 'checkinCount']);
Route::get('pendingCheckoutCount', [CheckinController::class, 'pendingCheckoutCount']);
Route::get('checkinOut', [CheckinController::class, 'checkinOut']);
Route::get('checkinOuListByDateRanget', [CheckinController::class, 'checkinOuListByDateRanget']);
Route::get('undertakingListByDateRanget', [CheckinController::class, 'undertakingListByDateRanget']);
Route::get('dailyCheckoutCount', [CheckinController::class, 'dailyCheckoutCount']);
Route::get('dailyCheckinOut', [CheckinController::class, 'dailyCheckinOut']);
Route::post('checkins', [CheckinController::class, 'store']);
Route::get('checkins/{id}', [CheckinController::class, 'show']);
Route::put('checkins/{id}', [CheckinController::class, 'update']);
Route::put('extendStay/{id}', [CheckinController::class, 'extendStay']);
Route::put('checkout/{id}', [CheckinController::class, 'checkout']);
Route::delete('checkins/{id}', [CheckinController::class, 'delete']);