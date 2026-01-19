<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Address extends Model
{
    protected $fillable = [
        'customer_id',
        'full_name',
        'phone',
        'address_line_1',
        'address_line_2',
        'city',
        'state',
        'postal_code',
        'country',
        'is_default',
        'type',
    ];

    protected function casts(): array
    {
        return [
            'is_default' => 'boolean',
            'type' => 'enum:shipping,billing,both',
        ];
    }

    //local scope
    #[Scope('default')]
    public function default(Builder $builder): void
    {
        $builder->where('is_default', true);
    }

    #[Scope('ofType')]
    public function ofType(Builder $builder, string $type): void
    {
        $builder->where('type', $type);
    }

    //relationship
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

   public function getFullAddressAttribute(): string
   {
    return implode(', ', array_filter([
        $this->address_line_1,
        $this->address_line_2,
        $this->city,
        $this->state,
        $this->postal_code,
        $this->country,
    ]));
   }
}
