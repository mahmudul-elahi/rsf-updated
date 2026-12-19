<?php

use App\Models\Product;
use App\Models\ProductCategory;
use Livewire\Livewire;

it('adds a category at the end and lists it with its number of products', function (): void {
    $last = ProductCategory::factory()->create(['sort_order' => 40]);
    Product::factory()->count(2)->for($last, 'category')->create();

    $this->actingAs(admin())->post(route('product-categories.store'), ['name' => 'קטגוריה חדשה'])->assertSessionHasNoErrors();

    expect(ProductCategory::where('name', 'קטגוריה חדשה')->sole()->sort_order)->toBe(41);

    $this->get(route('product-categories.index'))
        ->assertOk()
        ->assertSeeInOrder([$last->name, '2 products', 'קטגוריה חדשה', '0 products']);
});

it('shows a renamed and reordered category on the products page', function (): void {
    $first = ProductCategory::factory()->has(Product::factory())->create(['name' => 'ראשונה', 'sort_order' => 1]);
    ProductCategory::factory()->has(Product::factory())->create(['name' => 'שנייה', 'sort_order' => 2]);

    $this->actingAs(admin())
        ->put(route('product-categories.update', $first), ['name' => 'שם מעודכן', 'sort_order' => 3])
        ->assertSessionHasNoErrors();

    Livewire::test('pages::products.index')->assertSeeInOrder(['שנייה', 'שם מעודכן'])->assertDontSee('ראשונה');
});

it('keeps the order and accepts the same name when only the category is saved again', function (): void {
    $category = ProductCategory::factory()->create(['sort_order' => 7]);

    $this->actingAs(admin())
        ->put(route('product-categories.update', $category), ['name' => $category->name])
        ->assertSessionHasNoErrors();

    expect($category->fresh()->sort_order)->toBe(7);
});

it('keeps the products of a deleted category under the other solutions', function (): void {
    $category = ProductCategory::factory()->create(['name' => 'קטגוריה למחיקה']);
    $product = Product::factory()->for($category, 'category')->create(['heading' => 'מוצר שנשאר']);

    $this->actingAs(admin())->delete(route('product-categories.destroy', $category));

    expect($product->fresh()->product_category_id)->toBeNull();
    Livewire::test('pages::products.index')->assertSeeInOrder(['פתרונות נוספים', 'מוצר שנשאר'])->assertDontSee('קטגוריה למחיקה');
});

it('rejects a missing or repeated name and a negative order', function (): void {
    ProductCategory::factory()->create(['name' => 'קיימת']);
    $this->actingAs(admin());

    $this->post(route('product-categories.store'), ['name' => ''])->assertSessionHasErrors('name');
    $this->post(route('product-categories.store'), ['name' => 'קיימת', 'sort_order' => -1])->assertSessionHasErrors(['name', 'sort_order']);
});

it('allows only admins to change categories', function (): void {
    $this->post(route('product-categories.store'), ['name' => 'אורח'])->assertRedirect();

    expect(ProductCategory::where('name', 'אורח')->exists())->toBeFalse();
});
