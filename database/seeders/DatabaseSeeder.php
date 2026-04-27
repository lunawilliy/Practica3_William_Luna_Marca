<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::factory(5)->create();

        $categories->each(function ($category) {
            Product::factory(4)->create([
                'category_id' => $category->id
            ]);
        });

        Customer::factory(10)->create()->each(function ($customer) {
            $orders = Order::factory(2)->create([
                'customer_id' => $customer->id
            ]);

            $orders->each(function ($order) {
                $items = OrderItem::factory(3)->create([
                    'order_id' => $order->id,
                    'unit_price' => fn() => fake()->randomFloat(2, 10, 500)
                ]);

                $total = $items->sum(fn($item) => $item->quantity * $item->unit_price);
                $order->update(['total' => $total]);

                Payment::factory()->create([
                    'order_id' => $order->id,
                    'amount' => $total
                ]);
            });
        });
    }
}