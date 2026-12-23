<?php

namespace Tests\Feature;

use App\Filament\Widgets\LatestOrders;
use App\Filament\Widgets\RevenueChart;
use App\Filament\Widgets\StatsOverview;
use App\Models\Order;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Number;
use Livewire\Livewire;
use Tests\TestCase;

class AdminDashboardWidgetsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create(['email' => 'admin@example.com']));
    }

    public function test_widgets_render_on_an_empty_store(): void
    {
        Livewire::test(StatsOverview::class)->assertOk()->assertSee('$0.00');
        Livewire::test(RevenueChart::class)->assertOk();
        Livewire::test(LatestOrders::class)->assertOk();
    }

    public function test_stats_count_paid_revenue_and_low_stock(): void
    {
        $this->seed(DemoSeeder::class);

        $paid = (float) Order::where('payment_status', 'paid')->sum('total');
        $this->assertGreaterThan(0, $paid);
        $this->assertLessThan((float) Order::sum('total'), $paid);

        Livewire::test(StatsOverview::class)
            ->assertSee(Number::currency($paid, 'USD'))
            ->assertSeeInOrder(['Low Stock Alert', '3']);
    }

    public function test_latest_orders_shows_the_five_newest(): void
    {
        $this->seed(DemoSeeder::class);

        Livewire::test(LatestOrders::class)
            ->assertSee('ORD-DEMO0040')
            ->assertSee('ORD-DEMO0036')
            ->assertDontSee('ORD-DEMO0035');
    }
}
