# 02 - Database Schema

The database is the foundation of our inventory system. We use **Migrations** to define the schema in code.

## Tables & Relationships

### 1. Users (`users`)
- **id**: Primary Key
- **name**: User's full name
- **email**: Unique email for login
- **password**: Hashed password
- **role**: String (`admin` or `staff`). Added via a separate migration to control access.
- **timestamps**: `created_at` and `updated_at`

### 2. Categories (`categories`)
Groups products (e.g., Electronics, Furniture).
- **id**: PK
- **name**: Display name
- **slug**: URL-friendly version of name (unique)

### 3. Suppliers (`suppliers`)
Who we buy products from.
- **id**: PK
- **name**: Company name
- **contact_info**: Email/Phone
- **address**: Physical address

### 4. Products (`products`)
The main items we track.
- **id**: PK
- **category_id**: FK -> `categories.id` (BelongsTo Category)
- **supplier_id**: FK -> `suppliers.id` (BelongsTo Supplier)
- **name**: Product name
- **sku**: Stock Keeping Unit (Unique identifier)
- **buying_price**: Cost
- **selling_price**: RRP
- **stock**: Current quantity on hand
- **status**: `active` or `inactive`
- **image**: Path to product image

### 5. Stock Transactions (`stock_transactions`)
Records every movement of stock (Audit Trail).
- **id**: PK
- **product_id**: FK -> `products.id`
- **user_id**: FK -> `users.id` (Who performed the action)
- **type**: `in` (Addition) or `out` (Deduction)
- **quantity**: Amount moved
- **note**: Optional reason

## Key Eloquent Relationships
Models in `app/Models` define how these tables interact:

- **Product** belongs to **Category** and **Supplier**.
- **Product** has many **StockTransactions**.
- **StockTransaction** belongs to **Product** and **User**.

> **Teaching Point**: Always use Foreign Key constraints (`constrained()->onDelete('cascade')`) in migrations to ensure data integrity. If a Category is deleted, all its Products are also deleted (cascade).
