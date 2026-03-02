<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Models\Address;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $products = Product::with('variants')->get();

        if ($users->isEmpty() || $products->isEmpty()) {
            return;
        }

        foreach ($users->take(5) as $user) {
            // Create dummy address
            $address = Address::create([
                'user_id' => $user->id,
                'receiver_name' => $user->name,
                'phone' => '0987654321',
                'address' => 'Số ' . rand(1, 100) . ' Đường Nguyễn Trãi',
                'ward' => 'Thanh Xuân Trung',
                'district' => 'Thanh Xuân',
                'city' => 'Hà Nội',
                'is_default' => true
            ]);

            // Create 1-2 orders per user
            for ($i = 0; $i < rand(1, 2); $i++) {
                $status = collect(['pending', 'confirmed', 'shipping', 'completed', 'cancelled', 'returned'])->random();
                
                $order = Order::create([
                    'user_id' => $user->id,
                    'address_id' => $address->id,
                    'total_amount' => 0,
                    'payment_method' => collect(['cod', 'momo'])->random(),
                    'payment_status' => $status == 'completed' ? 'paid' : 'unpaid',
                    'order_status' => $status,
                    'note' => 'Giao hàng giờ hành chính',
                ]);

                $total = 0;
                $itemsCount = rand(1, 3);
                $selectedProducts = $products->random($itemsCount);

                foreach ($selectedProducts as $p) {
                    $variant = $p->variants->isNotEmpty() ? $p->variants->random() : null;
                    $price = $variant ? $variant->price : $p->price;
                    $qty = rand(1, 2);

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $p->id,
                        'product_variant_id' => $variant ? $variant->id : null,
                        'quantity' => $qty,
                        'price' => $price
                    ]);

                    $total += $price * $qty;
                }

                $order->update(['total_amount' => $total]);
            }
        }
    }
}
