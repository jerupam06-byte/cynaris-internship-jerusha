<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class ProductController extends Controller
{
    /**
     * Display a listing of all products.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $selectedCategory = trim((string) $request->query('category', ''));

        $products = Product::with('categoryRecord')
            ->filter($search, $selectedCategory)
            ->latest()
            ->paginate(8)
            ->withQueryString();

        $categories = Category::orderBy('name')->pluck('name');

        $totalProducts = Product::count();
        $totalCategories = Product::distinct('category')->count('category');
        $averagePrice = (float) (Product::avg('price') ?? 0);
        $catalogValue = (float) (Product::sum('price') ?? 0);

        $stats = [
            [
                'label' => 'Total Products',
                'value' => (string) $totalProducts,
                'meta' => 'Stored in the products table via Eloquent',
                'accent' => 'indigo',
            ],
            [
                'label' => 'Categories',
                'value' => (string) $totalCategories,
                'meta' => 'Linked with Category hasMany / belongsTo',
                'accent' => 'emerald',
            ],
            [
                'label' => 'Average Price',
                'value' => '₹'.number_format($averagePrice, 2),
                'meta' => 'Computed across the active catalog',
                'accent' => 'amber',
            ],
            [
                'label' => 'Catalog Value',
                'value' => '₹'.number_format($catalogValue, 2),
                'meta' => 'Sum of all listed product prices',
                'accent' => 'slate',
            ],
        ];

        $pageTitle = 'Products';

        return view('products.index', compact(
            'pageTitle',
            'products',
            'categories',
            'search',
            'selectedCategory',
            'stats'
        ));
    }

    /**
     * Show the form for creating a new product.
     */
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        $pageTitle = 'Create Product';

        return view('products.create', compact('pageTitle', 'categories'));
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request);

        try {
            $category = $this->resolveCategory($validated['category']);

            $product = Product::create([
                'category_id' => $category->id,
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'price' => $validated['price'],
                'category' => $category->name,
            ]);

            return redirect()
                ->route('products.show', $product)
                ->with('success', "Product \"{$product->name}\" was created successfully.");
        } catch (Throwable $exception) {
            Log::error('Failed to create product.', [
                'error' => $exception->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Unable to save the product right now. Please check your database connection and try again.');
        }
    }

    /**
     * Display the specified product (using route model binding).
     */
    public function show(Product $product): View
    {
        $product->load('categoryRecord');
        $pageTitle = $product->name;

        return view('products.show', compact('pageTitle', 'product'));
    }

    /**
     * Show the form for editing the specified product (using route model binding).
     */
    public function edit(Product $product): View
    {
        $categories = Category::orderBy('name')->get();
        $pageTitle = 'Edit Product';

        return view('products.edit', compact('pageTitle', 'product', 'categories'));
    }

    /**
     * Update the specified product in storage (using route model binding).
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProduct($request);

        try {
            $category = $this->resolveCategory($validated['category']);

            $product->update([
                'category_id' => $category->id,
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'price' => $validated['price'],
                'category' => $category->name,
            ]);

            return redirect()
                ->route('products.show', $product)
                ->with('success', "Product \"{$product->name}\" was updated successfully.");
        } catch (Throwable $exception) {
            Log::error('Failed to update product.', [
                'product_id' => $product->id,
                'error' => $exception->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Unable to update the product right now. Please try again.');
        }
    }

    /**
     * Remove the specified product from storage (using route model binding).
     */
    public function destroy(Product $product): RedirectResponse
    {
        $productName = $product->name;

        try {
            $product->delete();

            return redirect()
                ->route('products.index')
                ->with('success', "Product \"{$productName}\" was deleted successfully.");
        } catch (Throwable $exception) {
            Log::error('Failed to delete product.', [
                'product_id' => $product->id,
                'error' => $exception->getMessage(),
            ]);

            return back()
                ->with('error', 'Unable to delete the product right now. Please try again.');
        }
    }

    /**
     * Validate product input for both store and update actions.
     *
     * @return array{name: string, description: ?string, price: numeric-string|float|int, category: string}
     */
    private function validateProduct(Request $request): array
    {
        return $request->validate(
            [
                'name' => ['required', 'string', 'min:2', 'max:150'],
                'description' => ['nullable', 'string', 'max:2000'],
                'price' => ['required', 'numeric', 'min:0.01', 'max:9999999.99'],
                'category' => ['required', 'string', 'min:2', 'max:100'],
            ],
            [
                'name.required' => 'Please enter a product name.',
                'name.min' => 'The product name must be at least 2 characters.',
                'price.required' => 'Please enter a product price.',
                'price.numeric' => 'The price must be a valid number.',
                'price.min' => 'The price must be greater than zero.',
                'category.required' => 'Please select or enter a category.',
            ]
        );
    }

    /**
     * Resolve an existing Category record or create one when a new category is entered.
     */
    private function resolveCategory(string $categoryName): Category
    {
        $cleanName = trim($categoryName);
        $slug = Str::slug($cleanName);

        return Category::firstOrCreate(
            ['slug' => $slug],
            [
                'name' => $cleanName,
                'description' => "Products categorized under {$cleanName}.",
            ]
        );
    }
}
