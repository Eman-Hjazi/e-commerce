<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
        'is_active',
        'sort_order',
        'meta_title',
        'meta_description',
    ];


    //local scope
    #[Scope('active')]
    public function active(Builder $builder): void
    {
        $builder->where('is_active', true);
    }
    #[Scope()]
    protected function sorted(Builder $builder): void
    {
        $builder->orderBy('sort_order', 'asc');
    }


    //relationship
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }


    protected static function boot(): void
    {
        parent::boot();
        static::creating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });

        static::updating(function ($category) {
            if ($category->isDirty('name') && empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });
    }
}
