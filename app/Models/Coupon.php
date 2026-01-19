<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Coupon extends Model
{
	protected $fillable = [
		'code',
		'type', // fixed, percentage
		'value',
		'minimum_order_value',
		'maximum_discount',
		'usage_limit',
		'usage_limit_per_customer',
		'starts_at', // date time
		'expires_at', // date time
		'is_active',
	];

	protected function casts(): array
	{
		return [
			'value' => 'decimal:2',
			'minimum_order_value' => 'decimal:2',
			'maximum_discount' => 'decimal:2',
			'usage_limit' => 'integer',
			'usage_limit_per_customer' => 'integer',
			'is_active' => 'boolean',
			'starts_at' => 'datetime',
			'expires_at' => 'datetime',
		];
	}

	//local scope

	#[Scope('active')]
	public function active(Builder $builder): void
	{
		$builder->where('is_active', true);
	}

	//check if coupon is valid
	#[Scope('Valid')]
	protected function Valid(Builder $builder): void
	{
		$now = Carbon::now();
		$builder->where('is_active', true)->where(function ($q) use ($now) {
			$q->whereNull('expires_at')->orwhere('expires_at', '>=', $now);
		});
	}

	//relationship
	public function usages(): HasMany
	{
		return $this->hasMany(CouponUsage::class);
	}

	public function orders(): HasMany
	{
		return $this->hasMany(Order::class);
	}

	//helper method
	public function isValid(): bool
	{
		if (!$this->is_active) {
			return false;
		}

		if ($this->expires_at && $this->starts_at->isFuture()) {
			return false;
		}

		if ($this->expires_at && $this->expires_at->isPast()) {
			return false;
		}

		if ($this->usage_limit && $this->usage->count() >= $this->usage_limit) {
			return false;
		}

		return true;
	}

	public function canBeUsedByCustomer($customerID): bool
	{
		if (!$this->is_active) {
			return false;
		}

		if ($this->usage_limit_per_customer) {
			$usageCount = $this->usages()->where('customer_id', $customerID)->count();

			if ($usageCount >= $this->usage_limit_per_customer) {
				return false;
			}
		}
		return true;
	}

	public function calculateDiscount($subtotal): int
	{

		if ($this->minimum_order_value && $subtotal < $this->minimum_order_value) {
			return 0;
		}

		if ($this->type === 'percentage') {
			$discount = ($subtotal * $this->value) / 100;
		} else {
			$discount = $this->value;
		}

		if ($this->maximum_discount && $discount > $this->maximum_discount) {
			$discount = $this->maximum_discount;
		}

		return min($discount, $subtotal);
	}
}
