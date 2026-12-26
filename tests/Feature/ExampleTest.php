<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_the_shop_home_page_loads(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('ترمه');
        $response->assertSee('پیشنهاد');
        $response->assertSee('شلوار جین راسته آبی');
    }

    public function test_listing_search_and_product_pages_load(): void
    {
        $category = Category::first();
        $product = Product::first();

        $this->get(route('category', $category))->assertOk()->assertSee($category->name);
        $this->get(route('product', $product))->assertOk()->assertSee($product->name);
        $this->get(route('search', ['q' => 'پالتو']))->assertOk()->assertSee('پالتو');
    }

    public function test_cart_checkout_and_persian_digit_tracking(): void
    {
        $product = Product::first();

        $this->postJson(route('cart.add', $product), ['qty' => 2])
            ->assertOk()
            ->assertJson(['count' => 2]);

        $this->get(route('cart.index'))->assertOk()->assertSee($product->name);

        $response = $this->post(route('checkout.store'), [
            'customer_name' => 'مریم رضایی',
            'phone' => '09121234567',
            'city' => 'تهران',
            'postal_code' => '1234567890',
            'address' => 'خیابان ولیعصر، کوچه بهار، پلاک ۱۲',
            'note' => 'سایز مدیوم',
        ]);

        $order = Order::latest('id')->first();
        $this->assertNotNull($order);
        $this->assertStringStartsWith('TM-', $order->number);

        $response->assertRedirect(route('order.success', $order));
        $this->get(route('order.success', $order))->assertOk()->assertSee($order->number);

        $this->get(route('order.track', [
            'number' => fa_num($order->number),
            'phone' => '۰۹۱۲۱۲۳۴۵۶۷',
        ]))->assertOk()->assertSee($order->number)->assertSee('در انتظار تأیید');
    }

    public function test_newsletter_and_admin_panel(): void
    {
        $this->postJson(route('newsletter.store'), ['email' => 'customer@termeh.shop'])
            ->assertOk()
            ->assertJsonFragment(['message' => 'عضویت شما در خبرنامه ترمه ثبت شد']);

        $admin = User::where('email', env('ADMIN_EMAIL', 'admin@termeh.shop'))->first();
        $this->assertNotNull($admin);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('داشبورد ترمه');

        $this->actingAs($admin)
            ->get(route('admin.resources.index', 'products'))
            ->assertOk();
    }
}
