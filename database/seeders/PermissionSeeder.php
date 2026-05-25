<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Dashboard
        Permission::firstOrCreate(['name' => 'Dashboard']);

        // Customer
        Permission::firstOrCreate(['name' => 'Customer-Index']);
        Permission::firstOrCreate(['name' => 'Customer-Create']);
        Permission::firstOrCreate(['name' => 'Customer-Edit']);
        Permission::firstOrCreate(['name' => 'Customer-View']);
        Permission::firstOrCreate(['name' => 'Customer-Delete']);

        // Customer
        // Permission::firstOrCreate(['name' => 'Party-Index']);
        // Permission::firstOrCreate(['name' => 'Party-Create']);
        // Permission::firstOrCreate(['name' => 'Party-Edit']);
        // Permission::firstOrCreate(['name' => 'Party-View']);
        // Permission::firstOrCreate(['name' => 'Party-Delete']);

        // Sales-Order
        Permission::firstOrCreate(['name' => 'Sales-Order-Index']);
        Permission::firstOrCreate(['name' => 'Sales-Order-Create']);
        Permission::firstOrCreate(['name' => 'Sales-Order-Edit']);
        Permission::firstOrCreate(['name' => 'Sales-Order-AfterApprove-Edit']);
        Permission::firstOrCreate(['name' => 'Sales-Order-View']);
        Permission::firstOrCreate(['name' => 'Sales-Order-Delete']);
        Permission::firstOrCreate(['name' => 'Sales-Order-Approve']);
        Permission::firstOrCreate(['name' => 'Sales-Order-Approve-All']);
        Permission::firstOrCreate(['name' => 'Sales-Order-Change-Status']);
        Permission::firstOrCreate(['name' => 'Sales-Order-PDF']);

        // Stock
        Permission::firstOrCreate(['name' => 'Stock-Index']);
        Permission::firstOrCreate(['name' => 'Stock-Create']);
        Permission::firstOrCreate(['name' => 'Stock-SunilSponge-PDF']);
        Permission::firstOrCreate(['name' => 'Stock-SunilSteel-PDF']);
        Permission::firstOrCreate(['name' => 'Stock-Import/Export']);

        // Stock Adjustment
        Permission::firstOrCreate(['name' => 'StockAdjustment-Index']);
        Permission::firstOrCreate(['name' => 'StockAdjustment-Create']);
        Permission::firstOrCreate(['name' => 'StockAdjustment-Edit']);
        // Permission::firstOrCreate(['name' => 'StockAdjustment-View']);
        Permission::firstOrCreate(['name' => 'StockAdjustment-Delete']);
        Permission::firstOrCreate(['name' => 'StockAdjustment-Approve']);
        Permission::firstOrCreate(['name' => 'StockAdjustment-Approve-All']);


        // Dispatch
        Permission::firstOrCreate(['name' => 'Dispatch-Index']);
        Permission::firstOrCreate(['name' => 'Dispatch-Create']);
        Permission::firstOrCreate(['name' => 'Dispatch-Edit']);
        // Permission::firstOrCreate(['name' => 'Dispatch-Direct-Edit']);
        Permission::firstOrCreate(['name' => 'Dispatch-View']);
        Permission::firstOrCreate(['name' => 'Dispatch-Delete']);
        Permission::firstOrCreate(['name' => 'Dispatch-Approve']);
        Permission::firstOrCreate(['name' => 'Dispatch-PDF']);

        // Invoice
        Permission::firstOrCreate(['name' => 'Invoice-Index']);
        Permission::firstOrCreate(['name' => 'Invoice-Create']);
        Permission::firstOrCreate(['name' => 'Invoice-Edit']);
        Permission::firstOrCreate(['name' => 'Invoice-View']);
        Permission::firstOrCreate(['name' => 'Invoice-Delete']);
        Permission::firstOrCreate(['name' => 'Invoice-Approve']);
        Permission::firstOrCreate(['name' => 'Invoice-Change-Status']);
        Permission::firstOrCreate(['name' => 'Invoice-Approve-All']);
        Permission::firstOrCreate(['name' => 'Invoice-Payment-Create']);
        Permission::firstOrCreate(['name' => 'Invoice-PDF']);

        // Payment
        Permission::firstOrCreate(['name' => 'Payment-Index']);
        Permission::firstOrCreate(['name' => 'Payment-Create']);
        Permission::firstOrCreate(['name' => 'Payment-Edit']);
        Permission::firstOrCreate(['name' => 'Payment-View']);
        Permission::firstOrCreate(['name' => 'Payment-Delete']);
        Permission::firstOrCreate(['name' => 'Payment-Approve']);
        Permission::firstOrCreate(['name' => 'Payment-Approve-All']);

        // App User Management
        Permission::firstOrCreate(['name' => 'AppUserMgmt-Index']);
        Permission::firstOrCreate(['name' => 'AppUserMgmt-Create']);
        Permission::firstOrCreate(['name' => 'AppUserMgmt-Edit']);
        Permission::firstOrCreate(['name' => 'AppUserMgmt-View']);
        // Permission::firstOrCreate(['name' => 'AppUserMgmt-Delete']);
        Permission::firstOrCreate(['name' => 'AppUserMgmt-InActive']);
        Permission::firstOrCreate(['name' => 'AppUserMgmt-Active']);

        // Rolling Program
        Permission::firstOrCreate(['name' => 'RollingProgram-Index']);
        Permission::firstOrCreate(['name' => 'RollingProgram-Create']);
        Permission::firstOrCreate(['name' => 'RollingProgram-Edit']);
        Permission::firstOrCreate(['name' => 'RollingProgram-View']);
        Permission::firstOrCreate(['name' => 'RollingProgram-Delete']);
        Permission::firstOrCreate(['name' => 'RollingProgram-Approve']);
        Permission::firstOrCreate(['name' => 'RollingProgram-Approve-All']);

        // Item Name
        Permission::firstOrCreate(['name' => 'ItemName-Index']);
        // Permission::firstOrCreate(['name' => 'ItemName-Create']);
        Permission::firstOrCreate(['name' => 'ItemName-Edit']);
        Permission::firstOrCreate(['name' => 'ItemName-View']);
        // Permission::firstOrCreate(['name' => 'ItemName-InActive']);
        // Permission::firstOrCreate(['name' => 'ItemName-Active']);
        Permission::firstOrCreate(['name' => 'ItemName-Import/Export']);

        Permission::firstOrCreate(['name' => 'ItemBasicPrice-Create']);
        Permission::firstOrCreate(['name' => 'ItemBasicPrice-Edit']);
        Permission::firstOrCreate(['name' => 'ItemBasicPrice-View']);
        Permission::firstOrCreate(['name' => 'ItemBasicPrice-Approve']);
        Permission::firstOrCreate(['name' => 'ItemBasicPrice-Delete']);
        Permission::firstOrCreate(['name' => 'ItemBasicPrice-ApproveAll']);

        // Item Size
        Permission::firstOrCreate(['name' => 'ItemSize-Index']);
        Permission::firstOrCreate(['name' => 'ItemSize-Create']);
        Permission::firstOrCreate(['name' => 'ItemSize-Edit']);
        Permission::firstOrCreate(['name' => 'ItemSize-View']);
        Permission::firstOrCreate(['name' => 'ItemSize-InActive']);
        Permission::firstOrCreate(['name' => 'ItemSize-Active']);
        // Permission::firstOrCreate(['name' => 'ItemSize-Import/Export']);

        // Item Category
        Permission::firstOrCreate(['name' => 'ItemCategory-Index']);
        Permission::firstOrCreate(['name' => 'ItemCategory-Create']);
        Permission::firstOrCreate(['name' => 'ItemCategory-Edit']);
        Permission::firstOrCreate(['name' => 'ItemCategory-View']);
        Permission::firstOrCreate(['name' => 'ItemCategory-Delete']);
        // Permission::firstOrCreate(['name' => 'ItemCategory-InActive']);
        // Permission::firstOrCreate(['name' => 'ItemCategory-Active']);

        // Reports
        // Permission::firstOrCreate(['name' => 'ReportOverview-Index']);
        Permission::firstOrCreate(['name' => 'SalesOrderReport-Index']);
        // Permission::firstOrCreate(['name' => 'SalesOrderItemReport-Index']);
        Permission::firstOrCreate(['name' => 'SalesOrderPendingReport-Index']);
        Permission::firstOrCreate(['name' => 'StockTransactionReport-Index']);
        Permission::firstOrCreate(['name' => 'DispatchReport-Index']);
        Permission::firstOrCreate(['name' => 'DispatchItemReport-Index']);
        Permission::firstOrCreate(['name' => 'InvoiceReport-Index']);
        Permission::firstOrCreate(['name' => 'CustomerReport-Index']);
        // Permission::firstOrCreate(['name' => 'PaymentReport-Index']);
        Permission::firstOrCreate(['name' => 'BasicPriceReport-Index']);

        // User Management
        Permission::firstOrCreate(['name' => 'UserManagement-Index']);
        Permission::firstOrCreate(['name' => 'UserManagement-Create']);
        Permission::firstOrCreate(['name' => 'UserManagement-Edit']);
        Permission::firstOrCreate(['name' => 'UserManagement-View']);
        Permission::firstOrCreate(['name' => 'UserManagement-InActive']);
        Permission::firstOrCreate(['name' => 'UserManagement-Active']);

        // Access Management
        Permission::firstOrCreate(['name' => 'AccessManagement-Index']);
        Permission::firstOrCreate(['name' => 'AccessManagement-Create']);
        Permission::firstOrCreate(['name' => 'AccessManagement-Edit']);
        Permission::firstOrCreate(['name' => 'AccessManagement-View']);
        Permission::firstOrCreate(['name' => 'AccessManagement-Delete']);

        // Company & Email
        Permission::firstOrCreate(['name' => 'Company-Index']);
        Permission::firstOrCreate(['name' => 'Company-edit']);
        // Permission::firstOrCreate(['name' => 'Email-Index']);

        // GST
        Permission::firstOrCreate(['name' => 'GST-Index']);
        Permission::firstOrCreate(['name' => 'GST-Create']);
        Permission::firstOrCreate(['name' => 'GST-Edit']);
        // Permission::firstOrCreate(['name' => 'GST-View']);
        Permission::firstOrCreate(['name' => 'GST-InActive']);
        Permission::firstOrCreate(['name' => 'GST-Active']);



        $admin = Role::where('name', 'Admin')->first();
        $operator = Role::where('name', 'Operator')->first();

        $admin->givePermissionTo([

            'Dashboard',

            'Customer-Index',
            'Customer-Create',
            'Customer-Edit',
            'Customer-View',
            'Customer-Delete',

            // 'Party-Index',
            // 'Party-Create',
            // 'Party-Edit',
            // 'Party-View',
            // 'Party-Delete',

            'Sales-Order-Index',
            'Sales-Order-Create',
            'Sales-Order-Edit',
            'Sales-Order-AfterApprove-Edit',
            'Sales-Order-View',
            'Sales-Order-Delete',
            'Sales-Order-Approve',
            'Sales-Order-Approve-All',
            'Sales-Order-Change-Status',
            'Sales-Order-PDF',

            'Stock-Index',
            'Stock-Create',
            'Stock-SunilSponge-PDF',
            'Stock-SunilSteel-PDF',
            'Stock-Import/Export',

            'StockAdjustment-Index',
            'StockAdjustment-Create',
            'StockAdjustment-Edit',
            // 'StockAdjustment-View',
            'StockAdjustment-Delete',
            'StockAdjustment-Approve',
            'StockAdjustment-Approve-All',

            'Dispatch-Index',
            'Dispatch-Create',
            // 'Dispatch-Direct-Edit',
            'Dispatch-Edit',
            'Dispatch-View',
            'Dispatch-Delete',
            'Dispatch-Approve',
            'Dispatch-PDF',

            'Invoice-Index',
            'Invoice-Create',
            'Invoice-Edit',
            'Invoice-View',
            'Invoice-Delete',
            'Invoice-Approve',
            'Invoice-Approve-All',
            'Invoice-Change-Status',
            'Invoice-Payment-Create',
            'Invoice-PDF',

            'Payment-Index',
            'Payment-Create',
            'Payment-Edit',
            'Payment-View',
            'Payment-Delete',
            'Payment-Approve',
            'Payment-Approve-All',

            'AppUserMgmt-Index',
            'AppUserMgmt-Create',
            'AppUserMgmt-Edit',
            'AppUserMgmt-View',
            // 'AppUserMgmt-Delete',
            'AppUserMgmt-InActive',
            'AppUserMgmt-Active',

            'RollingProgram-Index',
            'RollingProgram-Create',
            'RollingProgram-Edit',
            'RollingProgram-View',
            'RollingProgram-Delete',
            'RollingProgram-Approve',
            'RollingProgram-Approve-All',

            'ItemName-Index',
            // 'ItemName-Create',
            'ItemName-Edit',
            'ItemName-View',
            // 'ItemName-Active',
            // 'ItemName-InActive',
            'ItemName-Import/Export',

            'ItemBasicPrice-Create',
            'ItemBasicPrice-Edit',
            'ItemBasicPrice-View',
            'ItemBasicPrice-Delete',
            'ItemBasicPrice-Approve',
            'ItemBasicPrice-ApproveAll',

            'ItemSize-Index',
            'ItemSize-Create',
            'ItemSize-Edit',
            'ItemSize-View',
            'ItemSize-InActive',
            'ItemSize-Active',
            // 'ItemSize-Import/Export',

            'ItemCategory-Index',
            'ItemCategory-Create',
            'ItemCategory-Edit',
            'ItemCategory-View',
            'ItemCategory-Delete',
            // 'ItemCategory-InActive',
            // 'ItemCategory-Active',

            // 'ReportOverview-Index',
            'SalesOrderReport-Index',
            // 'SalesOrderItemReport-Index',
            'SalesOrderPendingReport-Index',
            'StockTransactionReport-Index',
            'DispatchReport-Index',
            'DispatchItemReport-Index',
            'InvoiceReport-Index',
            'CustomerReport-Index',
            // 'PaymentReport-Index',
            'BasicPriceReport-Index',

            'UserManagement-Index',
            'UserManagement-Create',
            'UserManagement-Edit',
            'UserManagement-View',
            'UserManagement-InActive',
            'UserManagement-Active',

            'AccessManagement-Index',
            'AccessManagement-Create',
            'AccessManagement-Edit',
            'AccessManagement-View',
            'AccessManagement-Delete',

            'Company-Index',
            'Company-edit',
            // 'Email-Index',

            'GST-Index',
            'GST-Create',
            'GST-Edit',
            // 'GST-View',
            'GST-InActive',
            'GST-Active',
        ]);
    }
}
