<?php

declare(strict_types=1);

// DIBUAT OTOMATIS dari MODULES setiap generate. Jangan diedit.

return [
    'features' => ['excel', 'pdf'],

    'modules' => [
        'Finance' => [
            'Account' => ['table' => 'accounts', 'module_slug' => 'finance', 'slug' => 'accounts'],
            'JournalEntry' => ['table' => 'journal_entries', 'module_slug' => 'finance', 'slug' => 'journal-entries'],
            'Invoice' => ['table' => 'invoices', 'module_slug' => 'finance', 'slug' => 'invoices'],
            'Payment' => ['table' => 'payments', 'module_slug' => 'finance', 'slug' => 'payments'],
            'Budget' => ['table' => 'budgets', 'module_slug' => 'finance', 'slug' => 'budgets'],
            'TaxRate' => ['table' => 'tax_rates', 'module_slug' => 'finance', 'slug' => 'tax-rates'],
            'CostCenter' => ['table' => 'cost_centers', 'module_slug' => 'finance', 'slug' => 'cost-centers'],
            'Currency' => ['table' => 'currencies', 'module_slug' => 'finance', 'slug' => 'currencies'],
            'FiscalYear' => ['table' => 'fiscal_years', 'module_slug' => 'finance', 'slug' => 'fiscal-years'],
            'BankAccount' => ['table' => 'bank_accounts', 'module_slug' => 'finance', 'slug' => 'bank-accounts'],
            'ExpenseClaim' => ['table' => 'expense_claims', 'module_slug' => 'finance', 'slug' => 'expense-claims'],
        ],
        'HRM' => [
            'Employee' => ['table' => 'employees', 'module_slug' => 'hrm', 'slug' => 'employees'],
            'Department' => ['table' => 'departments', 'module_slug' => 'hrm', 'slug' => 'departments'],
            'Position' => ['table' => 'positions', 'module_slug' => 'hrm', 'slug' => 'positions'],
            'Attendance' => ['table' => 'attendances', 'module_slug' => 'hrm', 'slug' => 'attendances'],
            'Leave' => ['table' => 'leaves', 'module_slug' => 'hrm', 'slug' => 'leaves'],
            'Payroll' => ['table' => 'payrolls', 'module_slug' => 'hrm', 'slug' => 'payrolls'],
            'Payslip' => ['table' => 'payslips', 'module_slug' => 'hrm', 'slug' => 'payslips'],
            'Recruitment' => ['table' => 'recruitments', 'module_slug' => 'hrm', 'slug' => 'recruitments'],
            'PerformanceReview' => ['table' => 'performance_reviews', 'module_slug' => 'hrm', 'slug' => 'performance-reviews'],
            'Training' => ['table' => 'trainings', 'module_slug' => 'hrm', 'slug' => 'trainings'],
            'Contract' => ['table' => 'contracts', 'module_slug' => 'hrm', 'slug' => 'contracts'],
        ],
        'Inventory' => [
            'ProductCategory' => ['table' => 'product_categories', 'module_slug' => 'inventory', 'slug' => 'product-categories'],
            'Product' => ['table' => 'products', 'module_slug' => 'inventory', 'slug' => 'products'],
            'Warehouse' => ['table' => 'warehouses', 'module_slug' => 'inventory', 'slug' => 'warehouses'],
            'StockMovement' => ['table' => 'stock_movements', 'module_slug' => 'inventory', 'slug' => 'stock-movements'],
            'StockAdjustment' => ['table' => 'stock_adjustments', 'module_slug' => 'inventory', 'slug' => 'stock-adjustments'],
            'UnitOfMeasure' => ['table' => 'unit_of_measures', 'module_slug' => 'inventory', 'slug' => 'unit-of-measures'],
            'StockOpname' => ['table' => 'stock_opnames', 'module_slug' => 'inventory', 'slug' => 'stock-opnames'],
        ],
        'Sales' => [
            'Customer' => ['table' => 'customers', 'module_slug' => 'sales', 'slug' => 'customers'],
            'SalesOrder' => ['table' => 'sales_orders', 'module_slug' => 'sales', 'slug' => 'sales-orders'],
            'SalesOrderItem' => ['table' => 'sales_order_items', 'module_slug' => 'sales', 'slug' => 'sales-order-items'],
            'Quotation' => ['table' => 'quotations', 'module_slug' => 'sales', 'slug' => 'quotations'],
            'DeliveryOrder' => ['table' => 'delivery_orders', 'module_slug' => 'sales', 'slug' => 'delivery-orders'],
            'SalesReturn' => ['table' => 'sales_returns', 'module_slug' => 'sales', 'slug' => 'sales-returns'],
            'PriceList' => ['table' => 'price_lists', 'module_slug' => 'sales', 'slug' => 'price-lists'],
        ],
        'Procurement' => [
            'Vendor' => ['table' => 'vendors', 'module_slug' => 'procurement', 'slug' => 'vendors'],
            'PurchaseRequest' => ['table' => 'purchase_requests', 'module_slug' => 'procurement', 'slug' => 'purchase-requests'],
            'PurchaseOrder' => ['table' => 'purchase_orders', 'module_slug' => 'procurement', 'slug' => 'purchase-orders'],
            'PurchaseOrderItem' => ['table' => 'purchase_order_items', 'module_slug' => 'procurement', 'slug' => 'purchase-order-items'],
            'GoodsReceipt' => ['table' => 'goods_receipts', 'module_slug' => 'procurement', 'slug' => 'goods-receipts'],
            'PurchaseReturn' => ['table' => 'purchase_returns', 'module_slug' => 'procurement', 'slug' => 'purchase-returns'],
            'VendorEvaluation' => ['table' => 'vendor_evaluations', 'module_slug' => 'procurement', 'slug' => 'vendor-evaluations'],
        ],
        'Asset' => [
            'AssetCategory' => ['table' => 'asset_categories', 'module_slug' => 'asset', 'slug' => 'asset-categories'],
            'Asset' => ['table' => 'assets', 'module_slug' => 'asset', 'slug' => 'assets'],
            'AssetDepreciation' => ['table' => 'asset_depreciations', 'module_slug' => 'asset', 'slug' => 'asset-depreciations'],
            'AssetMaintenance' => ['table' => 'asset_maintenances', 'module_slug' => 'asset', 'slug' => 'asset-maintenances'],
            'AssetDisposal' => ['table' => 'asset_disposals', 'module_slug' => 'asset', 'slug' => 'asset-disposals'],
            'AssetTransfer' => ['table' => 'asset_transfers', 'module_slug' => 'asset', 'slug' => 'asset-transfers'],
        ],
        'CRM' => [
            'Contact' => ['table' => 'contacts', 'module_slug' => 'crm', 'slug' => 'contacts'],
            'Lead' => ['table' => 'leads', 'module_slug' => 'crm', 'slug' => 'leads'],
            'Opportunity' => ['table' => 'opportunities', 'module_slug' => 'crm', 'slug' => 'opportunities'],
            'Activity' => ['table' => 'activities', 'module_slug' => 'crm', 'slug' => 'activities'],
            'Campaign' => ['table' => 'campaigns', 'module_slug' => 'crm', 'slug' => 'campaigns'],
            'FollowUp' => ['table' => 'follow_ups', 'module_slug' => 'crm', 'slug' => 'follow-ups'],
        ],
        'Project' => [
            'Project' => ['table' => 'projects', 'module_slug' => 'project', 'slug' => 'projects'],
            'ProjectTask' => ['table' => 'project_tasks', 'module_slug' => 'project', 'slug' => 'project-tasks'],
            'ProjectMilestone' => ['table' => 'project_milestones', 'module_slug' => 'project', 'slug' => 'project-milestones'],
            'ProjectTimesheet' => ['table' => 'project_timesheets', 'module_slug' => 'project', 'slug' => 'project-timesheets'],
            'ProjectMember' => ['table' => 'project_members', 'module_slug' => 'project', 'slug' => 'project-members'],
        ],
        'Accounting' => [
            'ChartOfAccount' => ['table' => 'chart_of_accounts', 'module_slug' => 'accounting', 'slug' => 'chart-of-accounts'],
            'GeneralLedger' => ['table' => 'general_ledgers', 'module_slug' => 'accounting', 'slug' => 'general-ledgers'],
            'TrialBalance' => ['table' => 'trial_balances', 'module_slug' => 'accounting', 'slug' => 'trial-balances'],
            'ClosingEntry' => ['table' => 'closing_entries', 'module_slug' => 'accounting', 'slug' => 'closing-entries'],
        ],
    ],
];
