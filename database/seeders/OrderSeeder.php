<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $products = Product::all();
        
        if ($users->isEmpty() || $products->isEmpty()) {
            $this->command->warn('Users or Products not found. Please run UserSeeder and ProductSeeder first.');
            return;
        }
        
        // Create orders for each user
        foreach ($users as $user) {
            // Each user gets 1-3 orders
            $orderCount = rand(1, 3);
            
            for ($i = 0; $i < $orderCount; $i++) {
                $order = Order::factory()->forUser($user)->create();
                
                // Each order gets 1-5 items
                $itemCount = rand(1, 5);
                $totalAmount = 0;
                
                $selectedProducts = $products->random($itemCount);
                
                foreach ($selectedProducts as $product) {
                    $quantity = rand(1, 3);
                    $unitPrice = $product->price;
                    
                    OrderItem::factory()->create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'quantity' => $quantity,
                        'unit_price' => $unitPrice,
                    ]);
                    
                    $totalAmount += $unitPrice * $quantity;
                }
                
                // Update order total
                $order->update(['total_amount' => $totalAmount]);
            }
        }
        
        // Create some specific order scenarios
        
        // Create a pending order
        $pendingOrder = Order::factory()->pending()->forUser($users->first())->create();
        $product = $products->first();
        OrderItem::factory()->forOrder($pendingOrder)->forProduct($product)->create();
        $pendingOrder->update(['total_amount' => $product->price]);
        
        // Create a cancelled order
        $cancelledOrder = Order::factory()->cancelled()->forUser($users->skip(1)->first())->create();
        $product = $products->skip(1)->first();
        OrderItem::factory()->forOrder($cancelledOrder)->forProduct($product)->create();
        $cancelledOrder->update(['total_amount' => $product->price]);
        
        // Create a completed order
        $completedOrder = Order::factory()->completed()->forUser($users->skip(2)->first())->create();
        $product = $products->skip(2)->first();
        OrderItem::factory()->forOrder($completedOrder)->forProduct($product)->create();
        $completedOrder->update(['total_amount' => $product->price]);
        
        // Create an expensive order
        $expensiveOrder = Order::factory()->expensive()->forUser($users->skip(3)->first())->create();
        $expensiveProducts = $products->where('price', '>', 500)->take(2);
        $totalAmount = 0;
        
        foreach ($expensiveProducts as $product) {
            OrderItem::factory()->forOrder($expensiveOrder)->forProduct($product)->create();
            $totalAmount += $product->price;
        }
        
        if ($totalAmount > 0) {
            $expensiveOrder->update(['total_amount' => $totalAmount]);
        }
    }
}