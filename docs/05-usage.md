# 05 - User Guide

## Getting Started
1. Open the app at `http://127.0.0.1:8000`.
2. Login with `test@example.com` / `password`.

## Dashboard
The dashboard gives you an instant overview:
- **Summary Cards**: Total products, total items in stock, and low stock warnings.
- **Charts**: Visual breakdown of your inventory.

## Managing Inventory

### 1. Categories & Suppliers
Before adding products, set up your base data:
- Go to **Categories** -> Create New (e.g., "Electronics").
- Go to **Suppliers** -> Create New (e.g., "Global Tech").

### 2. Products
- Go to **Products** -> Add Product.
- Fill in details.
- **SKU** must be unique (e.g., `LAP-001`).
- Initial Stock can be set here.

### 3. Managing Stock
To add more items or record a sale:
- Go to **Stock Management**.
- Select the Product.
- Choose **In** (Buying stock) or **Out** (Selling/Using stock).
- Enter Quantity.
- **Note**: The system will prevent you from removing more stock than you have.

## Troubleshooting
- **Images not showing?** Ensure the symbolic link is created: `php artisan storage:link`.
- **404 Errors?** Run `php artisan route:clear`.
- **Changes not visible?** Run `npm run build` to recompile assets.
