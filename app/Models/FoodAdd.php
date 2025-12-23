<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Model;

#[ScopedBy(TenantScope::class)]
class FoodAdd extends Model
{
    //

    protected $guarded = [];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function food()
    {
        return $this->belongsTo(Food::class);
    }

    public function foodExpenses()
    {
        return $this->belongsToMany(FoodExpense::class, 'food_expense_food_add')
            ->withPivot('qty_consumed')
            ->withTimestamps();
    }

    /**
     * Scope to get only FoodAdd records with available quantity
     */
    public function scopeWithAvailableQty($query, $minQty = 0)
    {
        return $query->where('available_qty', '>', $minQty);
    }

    /**
     * Get the remaining available quantity
     */
    public function getAvailableQtyAttribute()
    {
        return $this->attributes['available_qty'] ?? $this->qty;
    }

    /**
     * Check if this FoodAdd record has available quantity
     */
    public function hasAvailableQty($qty = 0)
    {
        return $this->available_qty > $qty;
    }

    /**
     * Consume quantity from this FoodAdd record
     */
    public function consumeQty($qty)
    {
        if ($this->available_qty >= $qty) {
            $this->decrement('available_qty', $qty);

            return true;
        }

        return false;
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $user = auth()->user();
            $model->tenant_id = $user->tenant_id;
        });
    }
}
