# 04 - Frontend & Visualization

## Blade Templates
We use Laravel **Blade** for templating.
- **Layouts**: `resources/views/layouts/app.blade.php` defines the common structure (Navigation, Header, Content).
- **Components**: We reuse UI elements like `<x-text-input>` and `<x-primary-button>`.

### Styling with Tailwind CSS
We use utility classes directly in HTML:
- `grid grid-cols-3 gap-6`: Creates a 3-column layout.
- `bg-white shadow-sm rounded-lg`: Standard card styling.
- `text-red-600`: Coloring text for alerts.

## Data Visualization (Chart.js)
In `dashboard.blade.php`, we integrated **Chart.js**.

### 1. Data Preparation (PHP side)
We prepare data arrays in the Controller:
```php
$stockByCategory = Product::selectRaw('categories.name as category, SUM(products.stock) as total')
    ->join(...)
    ->groupBy('category')
    ->get();
```
We pass this to the view: `view('dashboard', compact('stockByCategory'))`.

### 2. Rendering (JavaScript side)
We use the `canvas` element:
```html
<canvas id="categoryChart"></canvas>
```
And initialize the chart script:
```js
const categoryData = @json($stockByCategory); // Pass PHP data to JS safely
new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: categoryData.map(item => item.category),
        datasets: [{ data: categoryData.map(item => item.total) }]
    }
});
```
This allows the frontend to be dynamic without needing complex API calls—Laravel injects the data directly into the page script on load.
