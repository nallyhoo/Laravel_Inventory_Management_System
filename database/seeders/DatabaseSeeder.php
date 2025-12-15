<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'role' => 'admin',
        ]);

        // Seed Categories
        $electronics = \App\Models\Category::create(['name' => 'Electronics', 'slug' => 'electronics']);
        $furniture = \App\Models\Category::create(['name' => 'Furniture', 'slug' => 'furniture']);

        // Seed Suppliers
        $supplierA = \App\Models\Supplier::create(['name' => 'TechDistro', 'contact_info' => 'test@tech.com', 'address' => '123 Tech Lane']);
        
        // Seed Products
        $p1 = \App\Models\Product::create([
            'name' => 'Gaming Laptop',
            'sku' => 'LAP-001',
            'category_id' => $electronics->id,
            'supplier_id' => $supplierA->id,
            'buying_price' => 1000,
            'selling_price' => 1500,
            'stock' => 5, // Low stock
            'status' => 'active'
        ]);
        
        $p2 = \App\Models\Product::create([
            'name' => 'Office Chair',
            'sku' => 'CHR-002',
            'category_id' => $furniture->id,
            'supplier_id' => $supplierA->id,
            'buying_price' => 50,
            'selling_price' => 150,
            'stock' => 50,
            'status' => 'active'
        ]);

        // Seed Transactions (Last 7 Days)
        \App\Models\StockTransaction::create(['product_id' => $p1->id, 'user_id' => 1, 'type' => 'in', 'quantity' => 10, 'created_at' => now()->subDays(5)]);
        \App\Models\StockTransaction::create(['product_id' => $p1->id, 'user_id' => 1, 'type' => 'out', 'quantity' => 5, 'created_at' => now()->subDays(2)]);
        \App\Models\StockTransaction::create(['product_id' => $p2->id, 'user_id' => 1, 'type' => 'in', 'quantity' => 50, 'created_at' => now()->subDays(1)]);

    }
}
