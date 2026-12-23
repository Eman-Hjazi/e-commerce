<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Demo data for portfolio screenshots. Names and numbers are fictional.
 * Run on a LOCAL database only:  php artisan db:seed --class=DemoSeeder
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            $this->command?->error('DemoSeeder is for local use only.');

            return;
        }

        mt_srand(7); // same data on every run

        $cat = [];
        foreach (['Clothing', 'Shoes', 'Bags', 'Electronics', 'Home'] as $i => $n) {
            $cat[$n] = Category::firstOrCreate(['slug' => Str::slug($n)], ['name' => $n, 'sort_order' => $i])->id;
        }
        $brand = [];
        foreach (['Noura', 'Safa Sport', 'Waraq', 'Tiqni', 'Bayt'] as $i => $n) {
            $brand[$n] = Brand::firstOrCreate(['slug' => Str::slug($n)], ['name' => $n, 'sort_order' => $i])->id;
        }

        // name, category, brand, price, compare, cost, stock, variants, image key
        $rows = [
            ['Cotton T-Shirt', 'Clothing', 'Noura', 18, 24, 9, 140, ['Black / M', 'Black / L', 'White / M', 'White / L'], 'shirt'],
            ['Running Shoes', 'Shoes', 'Safa Sport', 64, 80, 35, 42, ['Size 40', 'Size 41', 'Size 42'], 'footprints'],
            ['Leather Backpack', 'Bags', 'Waraq', 72, 90, 40, 18, ['Brown', 'Black'], 'backpack'],
            ['Wireless Headphones', 'Electronics', 'Tiqni', 55, 69, 31, 6, [], 'headphones'],
            ['Smart Watch', 'Electronics', 'Tiqni', 89, 110, 52, 25, ['Silver', 'Black'], 'watch'],
            ['Desk Lamp', 'Home', 'Bayt', 32, null, 17, 58, [], 'lamp-desk'],
            ['Ceramic Mug Set', 'Home', 'Bayt', 21, 27, 10, 4, [], 'coffee'],
            ['Travel Suitcase', 'Bags', 'Waraq', 98, 125, 60, 0, ['Medium', 'Large'], 'luggage'],
            ['Classic Sunglasses', 'Clothing', 'Noura', 27, 35, 12, 73, [], 'glasses'],
            ['Portable Speaker', 'Electronics', 'Tiqni', 46, null, 26, 33, [], 'speaker'],
        ];
        $products = collect();
        foreach ($rows as $i => [$n, $c, $b, $price, $cmp, $cost, $stock, $vars, $img]) {
            $p = Product::updateOrCreate(['slug' => Str::slug($n)], [
                'name' => $n, 'category_id' => $cat[$c], 'brand_id' => $brand[$b],
                'sku' => 'SKU-'.strtoupper(substr(md5($n), 0, 8)),
                'price' => $price, 'compare_price' => $cmp, 'cost_price' => $cost,
                'stock_quantity' => $stock, 'low_stock_threshold' => 10,
                'stock_status' => $stock ? 'in_stock' : 'out_of_stock',
                'is_featured' => $i % 3 === 0, 'has_variants' => (bool) $vars,
                'views_count' => mt_rand(40, 900), 'short_description' => "Demo product: $n",
            ]);
            $p->variants()->delete();
            foreach ($vars as $k => $v) {
                $p->variants()->create([
                    'name' => $v, 'options' => ['option' => $v], 'price' => $price, 'compare_price' => $cmp,
                    'stock_quantity' => intdiv($stock, count($vars)), 'sort_order' => $k,
                    'stock_status' => $stock ? 'in_stock' : 'out_of_stock',
                ]);
            }
            // optional images: storage/app/public/products/demo/<key>.png
            if (Storage::disk('public')->exists("products/demo/$img.png")) {
                $p->images()->delete();
                $p->images()->create(['image_path' => "products/demo/$img.png", 'is_primary' => true]);
            }
            $products->push($p->fresh('variants'));
        }

        $coupon = Coupon::firstOrCreate(['code' => 'WELCOME10'], ['type' => 'percentage', 'value' => 10, 'is_active' => true]);

        $customers = collect(['Lina Saleh', 'Omar Khalil', 'Huda Nasser', 'Yousef Hamdan', 'Rana Odeh', 'Sami Darwish', 'Mona Zaid', 'Karim Issa'])
            ->map(fn ($n) => Customer::firstOrCreate(
                ['email' => Str::slug($n, '.').'@example.com'],
                ['name' => $n, 'password' => Str::random(24), 'phone' => '0000000000'],
            ));

        if (Order::where('order_number', 'like', 'ORD-DEMO%')->exists()) {
            return;
        }
        $states = ['pending', 'processing', 'shipped', 'delivered', 'delivered', 'delivered', 'cancelled'];
        for ($i = 1; $i <= 40; $i++) {
            $status = $states[mt_rand(0, 6)];
            $cust = $customers[mt_rand(0, 7)];
            $lines = $products->shuffle(mt_rand())->take(mt_rand(1, 3))->map(fn ($p) => [$p, mt_rand(1, 3)]);
            $sub = $lines->sum(fn ($l) => $l[0]->price * $l[1]);
            $disc = $i % 4 === 0 ? round($sub * .1, 2) : 0;
            $at = Carbon::now()->subHours((40 - $i) * 17 + 2);
            $o = new Order([
                'order_number' => sprintf('ORD-DEMO%04d', $i), 'customer_id' => $cust->id,
                'coupon_id' => $disc ? $coupon->id : null, 'subtotal' => $sub, 'discount_amount' => $disc,
                'shipping_cost' => 5, 'total' => $sub - $disc + 5, 'status' => $status,
                'payment_method' => $i % 2 ? 'stripe' : 'cash_on_delivery',
                'payment_status' => ['delivered' => 'paid', 'shipped' => 'paid', 'cancelled' => 'refunded'][$status] ?? 'pending',
                'tracking_number' => in_array($status, ['shipped', 'delivered']) ? 'TRK'.(70000 + $i) : null,
                'shipping_full_name' => $cust->name, 'shipping_phone' => '0000000000',
                'shipping_address_line_1' => 'Demo street', 'shipping_city' => 'Demo city',
                'shipping_postal_code' => '00000', 'shipping_country' => 'PS',
            ]);
            $o->created_at = $o->updated_at = $at;
            $o->save();
            foreach ($lines as [$p, $q]) {
                $v = $p->variants->first();
                $o->items()->create([
                    'product_id' => $p->id, 'product_variant_id' => $v?->id, 'product_name' => $p->name,
                    'product_sku' => $p->sku, 'variant_name' => $v?->name, 'price' => $p->price,
                    'quantity' => $q, 'subtotal' => $p->price * $q,
                ]);
            }
        }
        foreach ($products->take(6) as $k => $p) {
            Review::firstOrCreate(['product_id' => $p->id, 'customer_id' => $customers[$k]->id],
                ['rating' => 4 + $k % 2, 'title' => 'Demo review', 'comment' => 'Sample text', 'is_approved' => true]);
        }
    }
}
