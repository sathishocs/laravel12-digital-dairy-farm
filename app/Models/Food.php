<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Model;

#[ScopedBy(TenantScope::class)]
class Food extends Model
{
    //

    protected $guarded = [];

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function foodcategory()
    {
        return $this->belongsTo(FoodCategory::class, 'food_category_id');
    }

    public function foodAdds()
    {
        return $this->hasMany(FoodAdd::class);
    }

    public function foodExpenses()
    {
        return $this->hasMany(FoodExpense::class);
    }

    /**
     * Get total available stock from all FoodAdd records
     */
    public function getAvailableStockAttribute()
    {
        return 0;
    }

    /**
     * Get consumed stock
     */
    public function getConsumedStockAttribute()
    {
        return 0;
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
