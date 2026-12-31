<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_displays_products_and_summary_stats(): void
    {
        $category = Category::create([
            'name' => 'Electronics',
            'slug' => 'electronics',
            'description' => 'Tech essentials.',
        ]);

        Product::create([
            'category_id' => $category->id,
            'name' => 'Wireless Mechanical Keyboard',
            'description' => 'Compact tactile keyboard for developers.',
            'price' => 4599.00,
            'category' => 'Electronics',
        ]);

        $response = $this->get(route('products.index'));

        $response->assertStatus(200)
            ->assertViewIs('products.index')
            ->assertViewHasAll(['pageTitle', 'products', 'categories', 'stats'])
            ->assertSee('Wireless Mechanical Keyboard')
            ->assertSee('Electronics')
            ->assertSee('4,599.00');
    }

    public function test_index_supports_search_and_category_filtering(): void
    {
        $electronics = Category::create(['name' => 'Electronics', 'slug' => 'electronics']);
        $books = Category::create(['name' => 'Books', 'slug' => 'books']);

        Product::create([
            'category_id' => $electronics->id,
            'name' => 'Coding Monitor',
            'description' => '27-inch IPS screen.',
            'price' => 18999.00,
            'category' => 'Electronics',
        ]);

        Product::create([
            'category_id' => $books->id,
            'name' => 'Laravel Guide',
            'description' => 'Clean MVC reference.',
            'price' => 1299.00,
            'category' => 'Books',
        ]);

        $this->get(route('products.index', ['category' => 'Books']))
            ->assertStatus(200)
            ->assertSee('Laravel Guide')
            ->assertDontSee('Coding Monitor');

        $this->get(route('products.index', ['q' => 'Monitor']))
            ->assertStatus(200)
            ->assertSee('Coding Monitor')
            ->assertDontSee('Laravel Guide');
    }

    public function test_create_form_renders_successfully(): void
    {
        $response = $this->get(route('products.create'));

        $response->assertStatus(200)
            ->assertViewIs('products.create')
            ->assertSee('name="_token"', false)
            ->assertSee('Add a New Product');
    }

    public function test_store_creates_product_links_category_and_redirects(): void
    {
        $payload = [
            'name' => 'USB-C Multiport Hub',
            'category' => 'Accessories',
            'price' => '2499.50',
            'description' => '7-in-1 aluminum dock with HDMI and Ethernet.',
        ];

        $response = $this->post(route('products.store'), $payload);

        $product = Product::where('name', 'USB-C Multiport Hub')->first();
        $this->assertNotNull($product);

        $response->assertRedirect(route('products.show', $product))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('categories', [
            'name' => 'Accessories',
            'slug' => 'accessories',
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'USB-C Multiport Hub',
            'category' => 'Accessories',
            'price' => 2499.50,
            'category_id' => $product->categoryRecord->id,
        ]);

        $this->assertSame('Accessories', $product->categoryRecord->name);
    }

    public function test_store_validation_rejects_invalid_product_input(): void
    {
        $response = $this->from(route('products.create'))
            ->post(route('products.store'), [
                'name' => 'A',
                'category' => '',
                'price' => -15,
            ]);

        $response->assertRedirect(route('products.create'))
            ->assertSessionHasErrors(['name', 'category', 'price']);

        $this->assertDatabaseCount('products', 0);
    }

    public function test_show_uses_route_model_binding_and_returns_404_for_missing_product(): void
    {
        $product = Product::factory()->create([
            'name' => 'Studio Headset',
            'price' => 5299.00,
        ]);

        $this->get(route('products.show', $product))
            ->assertStatus(200)
            ->assertViewIs('products.show')
            ->assertSee('Studio Headset')
            ->assertSee('5,299.00')
            ->assertSee('Route Model Binding');

        $this->get('/products/99999')
            ->assertStatus(404);
    }

    public function test_edit_and_update_modify_existing_product(): void
    {
        $product = Product::factory()->create([
            'name' => 'Old Desk Lamp',
            'category' => 'Workspace',
            'price' => 999.00,
        ]);

        $this->get(route('products.edit', $product))
            ->assertStatus(200)
            ->assertViewIs('products.edit')
            ->assertSee('Old Desk Lamp')
            ->assertSee('name="_method" value="PUT"', false);

        $response = $this->put(route('products.update', $product), [
            'name' => 'Updated LED Desk Lamp',
            'category' => 'Office Lighting',
            'price' => '1599.00',
            'description' => 'Dimmable warm-to-cool LED desk light.',
        ]);

        $response->assertRedirect(route('products.show', $product))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Updated LED Desk Lamp',
            'category' => 'Office Lighting',
            'price' => 1599.00,
        ]);

        $this->assertDatabaseHas('categories', [
            'name' => 'Office Lighting',
            'slug' => 'office-lighting',
        ]);
    }

    public function test_destroy_deletes_product_and_redirects_with_flash_message(): void
    {
        $product = Product::factory()->create([
            'name' => 'Temporary Product',
        ]);

        $response = $this->delete(route('products.destroy', $product));

        $response->assertRedirect(route('products.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
    }

    public function test_product_views_escape_xss_payloads(): void
    {
        $payload = [
            'name' => 'Safe <script>alert("xss")</script> Item',
            'category' => 'Security',
            'price' => '500.00',
            'description' => '<img src=x onerror=alert(1)> Clean text',
        ];

        $this->post(route('products.store'), $payload)
            ->assertSessionHas('success');

        $product = Product::firstOrFail();

        $this->get(route('products.show', $product))
            ->assertStatus(200)
            ->assertDontSee('<script>alert("xss")</script>', false)
            ->assertDontSee('<img src=x onerror=alert(1)>', false)
            ->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', false);
    }

    public function test_category_has_many_products_relationship(): void
    {
        $category = Category::create([
            'name' => 'Audio',
            'slug' => 'audio',
        ]);

        Product::factory()->count(2)->create([
            'category_id' => $category->id,
            'category' => 'Audio',
        ]);

        $this->assertCount(2, $category->fresh()->products);
    }
}
