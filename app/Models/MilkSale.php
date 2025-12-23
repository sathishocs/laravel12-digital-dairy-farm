<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

#[ScopedBy(TenantScope::class)]
class MilkSale extends Model
{
    //

    protected $guarded = [];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // protected function totalBill(): Attribute
    // {
    //     return Attribute::get(function ($value, array $attributes) {
    //         $quantity = (float) ($attributes['qty'] ?? 0);
    //         $pricePerUnit = (float) ($attributes['price'] ?? 0);

    //         return $quantity * $pricePerUnit;
    //     });
    // }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $user = auth()->user();
            $model->tenant_id = $user->tenant_id;
        });

        static::created(function ($model) {
            Payment::create([
                'customer_id' => $model->customer_id,
                'date' => $model->date,
                'amount' => $model->payment,
                'milk_sale_id' => $model->id,
            ]);
        });
    }
}
