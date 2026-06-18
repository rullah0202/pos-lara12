<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\CustomerController;
use App\Http\Controllers\Backend\OrderController;
use App\Http\Controllers\Backend\PosController;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\RoleController;
use App\Http\Controllers\Backend\SupplierController;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/dashboard', [AdminController::class, 'AdminDashboard'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/admin/logout', [AdminController::class, 'AdminDestroy'])->name('admin.logout');

Route::get('/logout', [AdminController::class, 'AdminLogoutPage'])->name('admin.logout.page');
    
Route::middleware(['auth'])->group(function(){ 
    Route::get('/admin/profile', [AdminController::class, 'AdminProfile'])->name('admin.profile');
    Route::post('/admin/profile/store', [AdminController::class, 'AdminProfileStore'])->name('admin.profile.store');
    Route::get('/change/password', [AdminController::class, 'ChangePassword'])->name('change.password');
    Route::post('/update/password', [AdminController::class, 'UpdatePassword'])->name('update.password');


    /// Supplier All Route 
    Route::middleware(['auth', 'permission:supplier.menu'])->group(function () {
        Route::controller(SupplierController::class)->group(function(){
            Route::get('/all/supplier','AllSupplier')->name('all.supplier');
            Route::get('/add/supplier','AddSupplier')->name('add.supplier');
            Route::post('/store/supplier','StoreSupplier')->name('supplier.store');
            Route::get('/edit/supplier/{id}','EditSupplier')->name('edit.supplier');
            Route::post('/update/supplier','UpdateSupplier')->name('supplier.update');
            Route::get('/delete/supplier/{id}','DeleteSupplier')->name('delete.supplier');
            Route::get('/details/supplier/{id}','DetailsSupplier')->name('details.supplier');
        });
    });

    ///Category All Route 
    Route::middleware(['auth', 'permission:category.menu'])->group(function () {
        Route::controller(CategoryController::class)->group(function(){
            Route::get('/all/category','AllCategory')->name('all.category');
            Route::post('/store/category','StoreCategory')->name('category.store');  
            Route::get('/edit/category/{id}','EditCategory')->name('edit.category');
            Route::post('/update/category','UpdateCategory')->name('category.update'); 
            Route::get('/delete/category/{id}','DeleteCategory')->name('delete.category'); 
        });
    });


    ///Product All Route 
    Route::middleware(['auth', 'permission:product.menu'])->group(function () {
        Route::controller(ProductController::class)->group(function(){
            Route::get('/all/product','AllProduct')->name('all.product');
            Route::get('/add/product','AddProduct')->name('add.product');
            Route::post('/store/product','StoreProduct')->name('product.store');
            Route::get('/edit/product/{id}','EditProduct')->name('edit.product');
            Route::post('/update/product','UpdateProduct')->name('product.update');
            Route::get('/delete/product/{id}','DeleteProduct')->name('delete.product');
            Route::get('/barcode/product/{id}','BarcodeProduct')->name('barcode.product');
            Route::get('/import/product','ImportProduct')->name('import.product');
            Route::get('/export','Export')->name('export');
            Route::post('/import','Import')->name('import');
        });
    });
    /// Customer All Route 
    Route::middleware(['auth', 'permission:customer.menu'])->group(function () {
        Route::controller(CustomerController::class)->group(function(){
            Route::get('/all/customer','AllCustomer')->name('all.customer');
            Route::get('/add/customer','AddCustomer')->name('add.customer');
            Route::post('/store/customer','StoreCustomer')->name('customer.store');
            Route::get('/edit/customer/{id}','EditCustomer')->name('edit.customer');
            Route::post('/update/customer','UpdateCustomer')->name('customer.update');
            Route::get('/delete/customer/{id}','DeleteCustomer')->name('delete.customer');
        });
    });

    ///Pos All Route 
    Route::middleware(['auth', 'permission:pos.menu'])->group(function () {
        Route::controller(PosController::class)->group(function(){
            Route::get('/pos','Pos')->name('pos');
            Route::post('/add-cart','AddCart');
            Route::get('/allitem','AllItem');
            Route::post('/cart-update/{rowId}','CartUpdate');
            Route::get('/cart-remove/{rowId}','CartRemove');
            Route::post('/create-invoice','CreateInvoice');
        });
    });

    ///Order All Route 
    Route::middleware(['auth', 'permission:orders.menu'])->group(function () {
        Route::controller(OrderController::class)->group(function(){
            Route::post('/final-invoice','FinalInvoice');
            Route::get('/pending/order','PendingOrder')->name('pending.order');
            Route::get('/order/details/{order_id}','OrderDetails')->name('order.details');
            Route::post('/order/status/update','OrderStatusUpdate')->name('order.status.update');
            Route::get('/complete/order','CompleteOrder')->name('complete.order');
            Route::get('/stock','StockManage')->name('stock.manage');
            Route::get('/order/invoice-download/{order_id}','OrderInvoice')->name('order.invoice.download');

            //// Due All Route 

            Route::get('/pending/due','PendingDue')->name('pending.due');
            Route::get('/order/due/{id}','OrderDueAjax');
            Route::post('/update/due','UpdateDue')->name('update.due');
        });
    });

    ///Permission All Route 
    Route::middleware(['auth', 'permission:roles.menu'])->group(function () {
        Route::controller(RoleController::class)->group(function(){
            Route::get('/all/permission','AllPermission')->name('all.permission');
            Route::get('/add/permission','AddPermission')->name('add.permission');
            Route::post('/store/permission','StorePermission')->name('permission.store');
            Route::get('/edit/permission/{id}','EditPermission')->name('edit.permission');
            Route::post('/update/permission','UpdatePermission')->name('permission.update');
            Route::get('/delete/permission/{id}','DeletePermission')->name('delete.permission');
        });
    });


    ///Roles All Route 
    Route::middleware(['auth', 'permission:roles.menu'])->group(function () {
        Route::controller(RoleController::class)->group(function(){
            Route::get('/all/roles','AllRoles')->name('all.roles');
            Route::get('/add/roles','AddRoles')->name('add.roles');
            Route::post('/store/roles','StoreRoles')->name('roles.store');
            Route::get('/edit/roles/{id}','EditRoles')->name('edit.roles');
            Route::post('/update/roles','UpdateRoles')->name('roles.update');
            Route::get('/delete/roles/{id}','DeleteRoles')->name('delete.roles');
        });
    });

    ///Add Roles in Permission All Route 
    Route::middleware(['auth', 'permission:roles.menu'])->group(function () {
        Route::controller(RoleController::class)->group(function(){
            Route::get('/add/roles/permission','AddRolesPermission')->name('add.roles.permission');
            Route::post('/role/permission/store','StoreRolesPermission')->name('role.permission.store');
            Route::get('/all/roles/permission','AllRolesPermission')->name('all.roles.permission');
            Route::get('/admin/edit/roles/{id}','AdminEditRoles')->name('admin.edit.roles');
            Route::post('/role/permission/update/{id}','RolePermissionUpdate')->name('role.permission.update');
            Route::get('/admin/delete/roles/{id}','AdminDeleteRoles')->name('admin.delete.roles');
        });
    });

    ///Admin User All Route 
    Route::middleware(['auth', 'permission:admin.menu'])->group(function () {
        Route::controller(AdminController::class)->group(function () {
            Route::get('/all/admin', 'AllAdmin')->name('all.admin');
            Route::get('/add/admin', 'AddAdmin')->name('add.admin');
            Route::post('/store/admin', 'StoreAdmin')->name('admin.store');
            Route::get('/edit/admin/{id}', 'EditAdmin')->name('edit.admin');
            Route::post('/update/admin', 'UpdateAdmin')->name('admin.update');
            Route::get('/delete/admin/{id}', 'DeleteAdmin')->name('delete.admin');
        });
    });

});

