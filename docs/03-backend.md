# 03 - Backend Architecture

## MVC Pattern
Laravel follows the **Model-View-Controller** (MVC) pattern.

### 1. Routes (`routes/web.php`)
This is the entry point. We used **Resource Routes** to automatically create standard CRUD endpoints:
```php
Route::resource('products', ProductController::class);
```
This one line creates 7 routes:
- `GET /products` (index)
- `GET /products/create` (create)
- `POST /products` (store)
- `GET /products/{id}` (show)
- `GET /products/{id}/edit` (edit)
- `PUT /products/{id}` (update)
- `DELETE /products/{id}` (destroy)

### 2. Controllers (`app/Http/Controllers`)
Controllers handle the logic.

#### `ProductController`
- **index()**: Fetches products (`Product::with(['category', 'supplier'])->paginate(10)`) and returns the view.
- **store()**: Validates input (`$request->validate(...)`), handles image upload (`$request->file('image')->store(...)`), and saves the product.

#### `DashboardController`
- Aggregates data for the dashboard.
- **Logic**:
    - `Product::count()` -> Total count
    - `Product::sum('stock')` -> Total inventory
    - `Product::selectRaw(...)` -> Groups data for Charts (e.g., Stock per Category).

### 3. Logic Implementation
#### Stock Logic (`StockController`)
We separate stock management from simple product editing.
- **Transaction**: When stock is added (`in`) or removed (`out`), we create a `StockTransaction` record.
- **Update**: We verify that removing stock won't result in negative values:
```php
if ($request->type === 'out' && $product->stock < $request->quantity) {
    return back()->with('error', 'Insufficient stock!');
}
```
- **Increment/Decrement**: We update the `products` table count directly:
```php
$request->type === 'in' ? $product->increment('stock', $qty) : $product->decrement('stock', $qty);
```
