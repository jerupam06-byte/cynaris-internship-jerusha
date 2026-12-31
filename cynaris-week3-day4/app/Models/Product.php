<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'products';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'category',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Get the related Category model for this product.
     *
     * Named categoryRecord() to avoid shadowing the `category` string column.
     *
     * @return BelongsTo<Category, $this>
     */
    public function categoryRecord(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    /**
     * Format the product price for display in Blade templates.
     */
    public function getFormattedPriceAttribute(): string
    {
        return '₹'.number_format((float) $this->price, 2);
    }

    /**
     * Scope a query to filter products by a search keyword or category name.
     *
     * @param  Builder<Product>  $query
     * @return Builder<Product>
     */
    public function scopeFilter(Builder $query, ?string $search, ?string $category): Builder
    {
        if (filled($search)) {
            $term = trim((string) $search);
            $query->where(function (Builder $subQuery) use ($term): void {
                $subQuery->where('name', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%")
                    ->orWhere('category', 'like', "%{$term}%");
            });
        }

        if (filled($category)) {
            $query->where('category', trim((string) $category));
        }

        return $query;
    }
}
