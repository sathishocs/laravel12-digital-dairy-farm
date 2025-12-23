<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Model;

#[ScopedBy(TenantScope::class)]
class FeedMix extends Model
{
    protected $guarded = [];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $user = auth()->user();
            $model->tenant_id = $user->tenant_id;
        });
    }

    protected function casts(): array
    {
        return [
            'feedmixitems' => 'json',
        ];
    }

    public function feedmixitems()
    {
        return $this->hasMany(FeedMixItem::class, 'feed_mix_id');
    }

    public function foodexpenses()
    {
        return $this->hasMany(FoodExpense::class, 'feed_mix_id');
    }
}
