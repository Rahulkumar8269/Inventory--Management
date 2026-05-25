<?php

use App\Http\Controllers\AppUserController;
use App\Http\Controllers\CompanySettingController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DirectDispatchController;
use App\Http\Controllers\DispatchController;
use App\Http\Controllers\EmailSettingController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\GstSettingController;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ItemGroupController;
use App\Http\Controllers\ItemNameBasicPriceController;
use App\Http\Controllers\ItemNameController;
use App\Http\Controllers\ItemSizeController;
use App\Http\Controllers\LengthMasterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PartyController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuotationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\RollingProgramController;
use App\Http\Controllers\SaudaController;
use App\Http\Controllers\StockAdjustmentController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WareHouseController;
use App\Http\Controllers\BrandingController;
use App\Models\ItemName;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    return view('auth.login');
})->name('login');

Route::get('/logs', [HomeController::class, 'logs']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/edit-profile', [ProfileController::class, 'index'])->name('profile_edit');
    Route::post('/profile-update/{id}', [ProfileController::class, 'pro_update'])->name('profile_update');
    Route::post('/password-update/{id}', [ProfileController::class, 'password_reset'])->name('pass_update');

    Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');

    // ............................................user............................................
    Route::get('user', [UserController::class, 'index'])->name('users.index');
    Route::get('/user-create', [UserController::class, 'create'])->name('users.create');
    Route::post('user-store', [UserController::class, 'store'])->name('users.store');
    Route::get('user-show-{id}', [UserController::class, 'show'])->name('users.show');
    Route::get('user-edit-{id}', [UserController::class, 'edit'])->name('users.edit');
    Route::put('user-update-{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/user-delete/{id}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::delete('/user-resoter/{id}', [UserController::class, 'resoter'])->name('users.resoter');

    // ............................................role............................................
    Route::get('role', [RoleController::class, 'index'])->name('roles.index');
    Route::get('/role-create', [RoleController::class, 'create'])->name('roles.create');
    Route::post('role-store', [RoleController::class, 'store'])->name('roles.store');
    Route::get('role-show-{id}', [RoleController::class, 'show'])->name('roles.show');
    Route::get('role-edit-{id}', [RoleController::class, 'edit'])->name('roles.edit');
    Route::put('role-update-{id}', [RoleController::class, 'update'])->name('roles.update');
    Route::get('/role-delete/{id}', [RoleController::class, 'destroy'])->name('roles.destroy');

    /*
   |--------------------------------------------------------------------------
   | Customer Management Routes
   |--------------------------------------------------------------------------
   */

    Route::prefix('app_users')->group(function () {
        Route::get('/', [AppUserController::class, 'index'])->name('app_users.index');
        Route::get('/create', [AppUserController::class, 'create'])->name('app_users.create');
        Route::post('/store', [AppUserController::class, 'store'])->name('app_users.store');
        Route::get('/{id}', [AppUserController::class, 'show'])->name('app_users.show');
        Route::get('/{id}/edit', [AppUserController::class, 'edit'])->name('app_users.edit');
        Route::delete('/{id}', [AppUserController::class, 'destroy'])->name('app_users.destroy');
        Route::put('/{id}', [AppUserController::class, 'update'])->name('app_users.update');
        Route::put('/{id}/toggle-status', [AppUserController::class, 'toggleStatus'])->name('app_users.toggleStatus');
        Route::post('/activate/{id}', [AppUserController::class, 'activate'])->name('app_users.activate');
    });

    Route::get('/customers/export/csv', [CustomerController::class, 'exportCSV'])->name('customers.export.csv');
    Route::resource('customers', CustomerController::class);
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');

    // Routs For Customer Management
    Route::get('/customers/export/csv', [CustomerController::class, 'exportCSV'])->name('customers.export.csv');

    Route::resource('customers', CustomerController::class);
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/create', [CustomerController::class, 'create'])->name('customers.create');
    Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
    Route::get('/customers/{id}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
    Route::put('/customers/{id}', [CustomerController::class, 'update'])->name('customers.update');
    Route::delete('/customers/{id}', [CustomerController::class, 'destroy'])->name('customers.destroy');
    Route::get('/ajax/customer-form', [CustomerController::class, 'ajaxCreate'])->name('customers.ajax-create');
    Route::post('/get_city_list', [CustomerController::class, 'get_city_list'])->name('get_city_list');

    // For getting stock item sizes
    Route::get('/get-stock-details/{item}', [StockController::class, 'getSizes']);

    // For party route
    Route::resource('party', PartyController::class);

    //  enqury
    Route::get('/enquiries', [EnquiryController::class, 'index'])->name('enquiries.index');
    Route::get('/enquiries/export/csv', [EnquiryController::class, 'exportCSV'])->name('enquiries.export.csv');
    Route::resource('enquiries', EnquiryController::class);
    Route::get('/enquiries/create', [EnquiryController::class, 'create'])->name('enquiries.create');
    // Route::get('/enquiries/create', [EnquiryController::class, 'create'])->name('enquiries.create');
    Route::resource('enquiries', EnquiryController::class);
    // or at minimum:
    Route::get('enquiries/{id}', [EnquiryController::class, 'show'])->name('enquiries.show');
    Route::put('/enquiries/{id}', [EnquiryController::class, 'update'])->name('enquiries.update');
    Route::get('/get-sizes-by-item/{itemId}', [EnquiryController::class, 'getSizesByItem'])->name('enquiry.getSizes');
    Route::delete('/enquiries/{id}', [EnquiryController::class, 'destroy'])->name('enquiries.destroy');
    Route::post('/check-size-data', [EnquiryController::class, 'get_size_list']);
    Route::post('/check-size-details-data', [EnquiryController::class, 'size_details']);
    Route::post('/enquiries/approve/{id}', [EnquiryController::class, 'approve'])->name('enquiries.approve');

    // Route for Quotation
    Route::resource('quotation', QuotationController::class);
    Route::get('/direct/quotation/create/{enq_id}/{c_id}', [QuotationController::class, 'direct_create']);
    Route::post('/quotation/approve/{id}', [QuotationController::class, 'approve'])->name('quotation.approve');
    Route::get('/customer/{id}/enquiries', [QuotationController::class, 'getEnquiries']);

    // for Item name
    Route::resource('item-name', ItemNameController::class);
    Route::patch('/item-name-activate/{id}', [ItemNameController::class, 'activate'])->name('item-name.activate');
    Route::get('/item-name-export', [ItemNameController::class, 'export'])->name('item-name.export');
    Route::post('/item-name-import', [ItemNameController::class, 'import'])->name('item-name.import');
    Route::post('/update-item-basic-rpice/{id}', [ItemNameController::class, 'basic_price']);
    Route::post('/get-group-price', [ItemNameController::class, 'getGroupPrice'])->name('group_price');

    Route::resource('item-price', ItemNameBasicPriceController::class);
    Route::post('/approve-item-price/{id}', [ItemNameBasicPriceController::class, 'approve'])->name('item-price.approve');
    Route::post('/approve-all-price', [ItemNameBasicPriceController::class, 'all_prices_approve'])->name('approve.all.prices');

    // for Item Size
    Route::resource('item-size', ItemSizeController::class);
    Route::delete('/item-size/activate/{id}', [ItemSizeController::class, 'activate'])->name('item-size.activate');
    Route::get('/item-size-export', [ItemSizeController::class, 'export'])->name('item-size.export');
    Route::post('/item-size-import', [ItemSizeController::class, 'import'])->name('item-size.import');
    Route::get('/get-sizes-by-item/{item_id}', [ItemSizeController::class, 'getSizesByItem']);
    Route::get('/get-weight-by-item/{size_id}', [ItemSizeController::class, 'getWeightByItem']);
    Route::get('/get-sizes-by-item-name/{itemName}', [ItemSizeController::class, 'getSizesByItemName']);

    // for Item Group
    Route::resource('item-group', ItemGroupController::class);
    Route::delete('/item-group/activate/{id}', [ItemGroupController::class, 'activate'])->name('item-group.activate');

    // for Length
    Route::resource('length', LengthMasterController::class);
    Route::delete('/length-activate/{id}', [LengthMasterController::class, 'activate'])->name('length.activate');

    // for Stock Controller
    Route::resource('stocks', StockController::class);
    Route::get('/beam-channel-stock-create', [StockController::class, 'beam_channel_stock_create'])->name('beam-channel-stock.create');
    Route::get('/get-sizes-for-stock/{item_id}', [StockController::class, 'getSizesByItem']);
    Route::get('/get-weight-by-size/{id}', [StockController::class, 'getWeightBySize']);
    Route::get('/export-stock-template', [StockController::class, 'exportTemplate'])->name('stocks.template');
    Route::post('/stock/import', [StockController::class, 'importStock'])->name('stock.import');
    Route::get('/sunil-steel/download/stocks/pdf', [StockController::class, 'downloadPDF'])->name('download_stocks.pdf');
    Route::get('/sunil-sponge/download/stocks/pdf', [StockController::class, 'SunilSponge_downloadPDF'])->name('SunilSponge_download_stocks.pdf');
    Route::post('/stock-check-size-data', [StockController::class, 'get_size_list']);

    Route::get('/stock_report/template/download', [StockController::class, 'downloadExcel'])->name('stock_report_template.download');

    // for Stock Adjustment Controller
    Route::resource('stocks-adjustment', StockAdjustmentController::class);
    Route::post('/check/stock/qyt/', [StockAdjustmentController::class, 'qty'])->name('check_stk_qty');
    Route::post('/stocks-adjustment/approve/{id}', [StockAdjustmentController::class, 'approve'])->name('stocks-adjustment.approve');
    Route::post('/approve/all/stocks/adjustment', [StockAdjustmentController::class, 'approve_all_stocks_adjustment'])->name('approve.all.stocks-adjustment');
    Route::get('/create-approve-stock_adj', [StockAdjustmentController::class, 'create_approve'])->name('create.approve.stock_adj');
    Route::post('/store-approve-stock_adj', [StockAdjustmentController::class, 'store_approve_stock_adj'])->name('store.approve.stock_adj');

    // Rooling Program Routs
    Route::resource('rolling_programs', RollingProgramController::class);
    Route::post('/rolling_programs/{id}/approve', [RollingProgramController::class, 'approve'])->name('rolling_programs.approve');
    Route::post('/approve-all-rolling-program', [RollingProgramController::class, 'approve_all_rolling_program'])->name('approve.all.rolling.program');
    Route::post('/rolling_programs/{id}/reject', [RollingProgramController::class, 'reject'])->name('rolling_programs.reject');
    Route::get('/create-approve-rolling-programs', [RollingProgramController::class, 'create_approve'])->name('create.approve.rolling_programs');
    Route::post('/store-approve-rolling-programs', [RollingProgramController::class, 'store_approve_rolling_programs'])->name('store.approve.rolling_programs');

    // ............................................WareHouse Setting............................................
    Route::resource('warehouse', WareHouseController::class);

    // Route For sales-order Controller
    Route::resource('sales-order', SaudaController::class);
    Route::post('/check-basic_price-data', [SaudaController::class, 'basic_price']);
    Route::get('/sales/order/edit/reason/{id}', [SaudaController::class, 'edit_reason'])->name('sauda.edit_reason');
    Route::post('/sales/order/approve/{id}', [SaudaController::class, 'approve'])->name('sauda.approve');
    Route::post('/sales/order/status/', [SaudaController::class, 'change_status'])->name('sauda.status');
    Route::post('/approve/all/sales/order/', [SaudaController::class, 'approved_all_so'])->name('approve.all.so');
    Route::get('/sales/order/pdf/download/{id}', [SaudaController::class, 'downloadSaudaPDF'])
        ->name('sauda.pdf.download');
    Route::post('/sales/order/status/update/{id}', [SaudaController::class, 'updateSaudaStatus'])
        ->name('sauda.status.update');
    Route::get('/create-approve-sales-order', [SaudaController::class, 'create_approved'])->name('create.approve.individual.so');
    Route::post('/store-individual-approve', [SaudaController::class, 'store_approved'])
        ->name('store.individual.so.approve');
    Route::get('/change/sales/order/status', [SaudaController::class, 'change_status_individual'])
        ->name('change.status.individual.so');
    Route::post('/store/sales/order/status', [SaudaController::class, 'store_sales_order_status'])
        ->name('store.sales.order.status');

    // Route For Dispatch Controller
    Route::resource('dispatch', DispatchController::class);
    Route::resource('direct-dispatch', DirectDispatchController::class);
    Route::post('/direct-dispatch/approve/{id}', [DispatchController::class, 'approve'])->name('dispatch.approve');
    Route::post('/approve-all-dispatches', [DispatchController::class, 'approve_all_dispatches'])->name('approve.all.dispatches');
    Route::post('/dispatch/check-size-details-data', [DispatchController::class, 'size_details']);
    Route::post('group-data-check', [DispatchController::class, 'group_data'])->name('group_data');
    Route::post('sauda-data-check', [DispatchController::class, 'sauda_data'])->name('sauda_data');
    Route::post('item-data-check', [DispatchController::class, 'item_data'])->name('item_data');
    Route::post('item-size-check', [DispatchController::class, 'item_size'])->name('item_size.check');
    Route::post('get-stcok-data', [DispatchController::class, 'stock_data'])->name('stock_data');
    Route::get('/get-saudas/{dispatchId}', [DispatchController::class, 'getSaudasByDispatch']);
    Route::get('/get-dispatch-by-sauda/{saudaId}', [DispatchController::class, 'getDispatchBySauda']);
    Route::get('/dispatch/pdf/download/{id}', [DispatchController::class, 'downloadDispatchPDF'])
        ->name('dispatch.pdf.download');
    Route::get('/party/details/{id}', [DispatchController::class, 'getPartyDetails'])->name('party.details');
    Route::get('/dispatch/customer/details/{id}/{disp_id}', [DispatchController::class, 'getSelfCustomer']);
    Route::post('/get-party-dispatch', [DispatchController::class, 'get_party_dispatch'])->name('get_party_dispatch');
    Route::post('/get-party-customer-dispatch', [DispatchController::class, 'get_dispatch_by_customer_party'])->name('get_dispatch_by_customer_party');
    Route::post('/get_dispatch_by_customer', [DispatchController::class, 'getDispatchByCustomer'])->name('get_dispatch_by_customer');
    Route::get('/create-approve-dispatch', [DispatchController::class, 'create_approve_individual_dispatch'])->name('create.approve.individual.dispatch');
    Route::post('/store-approve-dispatch', [DispatchController::class, 'store_approve_dispatch'])->name('store.approve.dispatch');

    // Route For Invoice Controller
    Route::resource('invoice', InvoiceController::class);
    Route::post('/invoice/approve/{id}', [InvoiceController::class, 'approve'])->name('invoice.approve');
    Route::post('/approve-all-invoices', [InvoiceController::class, 'approve_all_invoices'])->name('approve.all.invoices');
    Route::get('/invoice/pdf/download/{id}', [InvoiceController::class, 'downloadInvoicePDF'])
        ->name('invoice.pdf.download');
    Route::post('/invoice/status/update/{id}', [InvoiceController::class, 'updateInvoiceStatus'])
        ->name('invoice.status.update');
    Route::get('/create-approve-invoice', [InvoiceController::class, 'create_approve'])->name('create.approve.invoice');
    Route::post('/store-approve-invoice', [InvoiceController::class, 'store_approve_invoice'])->name('store.approve.invoice');

    // Route For Payment Controller
    Route::resource('payment', PaymentController::class);
    Route::post('/payment/approve/{id}', [PaymentController::class, 'approve'])->name('payment.approve');
    Route::post('/approve-all-payments', [PaymentController::class, 'approve_all_payments'])->name('approve.all.payments');
    Route::get('/create-approve-payment', [PaymentController::class, 'create_approve'])->name('create.approve.payment');
    Route::post('/store-approve-payment', [PaymentController::class, 'store_approve_payments'])->name('store.approve.payment');

    // Route For GstSetting Controller
    Route::resource('gst-setting', GstSettingController::class);
    Route::post('/get_gst_details', [GstSettingController::class, 'get_gst_details'])->name('get_gst_details');
    Route::post('gst-setting-update', [GstSettingController::class, 'update'])->name('gstsetting.update');
    Route::delete('gst-setting-activate/{id}', [GstSettingController::class, 'activate'])->name('gstsetting.activate');

    // ............................................Company Setting............................................
    Route::get('company', [CompanySettingController::class, 'index'])->name('company');
    Route::post('company-update', [CompanySettingController::class, 'update'])->name('setting.company_update');
    
    // Branding Page View
    Route::get('/manage-branding', [BrandingController::class, 'showPage'])->name('branding.view');
Route::post('/update-logo', [BrandingController::class, 'uploadLogo'])->name('branding.save');
    

    

    // ............................................EmailSetting Setting............................................
    Route::get('email-setting', [EmailSettingController::class, 'index'])->name('email_setting.index');
    Route::post('email-setting-update', [EmailSettingController::class, 'update'])->name('email_setting.update');

    // ............................................For Reports............................................
    // Overview Report
    Route::get('/overview-report', [ReportController::class, 'overview_report'])->name('overview.report');
    Route::post('/overview-report', [ReportController::class, 'get_overview_report'])->name('get_overview.report');

    // ............................................For Reports............................................
    // Overview Report
    Route::get('/customer-report', [ReportController::class, 'customer_report'])->name('customer.report');
    Route::post('/customer-report', [ReportController::class, 'get_customer'])->name('get_customer.report');

    // ............................................For Reports............................................
    // Sauda Report
    Route::get('/sales/order/report', [ReportController::class, 'sauda_report'])->name('sauda.report');
    Route::post('/sales-order-report-data', [ReportController::class, 'get_sauda_report'])->name('get_sauda.report');
    Route::get('/sales/order/report/{id}', [ReportController::class, 'sauda_report'])->name('sauda_filter.report');

    Route::get('/sales-order-report', [ReportController::class, 'sauda_item_report'])->name('sauda_item.report');
    Route::post('/sales-order-report', [ReportController::class, 'get_sauda_item_report'])->name('get_sauda_item.report');
    Route::get('/sales-order-report/{id}', [ReportController::class, 'sauda_item_report'])->name('sauda_item__filter.report');

    Route::get('/pending-sales-order-report', [ReportController::class, 'so_pending_report'])->name('sales_order_pending.report');
    Route::post('/pending-sales-order-report', [ReportController::class, 'get_so_pending_report'])->name('get_so_pending_item.report');

    Route::get('/stock-transaction-report', [ReportController::class, 'stk_transaction'])->name('stk_transaction.report');
    Route::post('/get-stk-transaction-report', [ReportController::class, 'get_stock_transaction'])->name('stock-transaction');
    Route::get('/get-sizes/{item_id}', function ($item_id) {
        $item = ItemName::with('sizes')->find($item_id);

        return response()->json($item->sizes);
    });

    // Dispatch Report
    Route::get('/dispatch-report', [ReportController::class, 'dispatch_report'])->name('dispatch.report');
    Route::post('/dispatch-report', [ReportController::class, 'get_dispatch_report'])->name('get_dispatch.report');
    Route::get('/dispatch-report/{id}', [ReportController::class, 'dispatch_report'])->name('dispatch_filter.report');

    // Dispatch Items Report
    Route::get('/dispatch-item-report', [ReportController::class, 'dispatch_item_report'])->name('dispatch_item.report');
    Route::post('/dispatch-item-report', [ReportController::class, 'get_dispatch_item_report'])->name('get_dispatch_item.report');
    Route::get('/dispatch-item-report/{id}', [ReportController::class, 'dispatch_item_report'])->name('dispatch_item__filter.report');

    Route::get('/invoice-report', [ReportController::class, 'invoice_report'])->name('invoice.report');
    Route::post('/invoice-report', [ReportController::class, 'get_invoice_report'])->name('get_invoice.report');
    Route::get(
        '/invoice-report/{invoiceId?}/{dispatchId?}',
        [ReportController::class, 'invoice_report']
    )->name('invoice_filter.report');
    // payment Report
    Route::get('/payment-report', [ReportController::class, 'payment_report'])->name('payment.report');
    Route::post('/payment-report', [ReportController::class, 'get_payment_report'])->name('get_payment.report');
    Route::get('/payment-report/{id}', [ReportController::class, 'payment_report'])->name('payment_filter.report');

    // basic price Report
    Route::get('/basic-price-report', [ReportController::class, 'basic_price_report'])->name('basic_price.report');
    Route::post('/basic-price-report', [ReportController::class, 'get_basic_price_report'])->name('get_basic_price.report');
    Route::get('/basic-price-report/{id}', [ReportController::class, 'basic_price_report'])->name('basic_price_filter.report');
});

require __DIR__.'/auth.php';
