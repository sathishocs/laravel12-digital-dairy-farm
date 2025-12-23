<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

#[ScopedBy(TenantScope::class)]
class AnimalWeight extends Model
{
    //

    protected $guarded = [];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $user = auth()->user();
            $model->tenant_id = $user->tenant_id;
        });

        static::created(function ($model) {
            $cow = DB::table('cows')->where('id', $model->cow_id)->first();

            $newCow = DB::table('cows')->where('id', $model->cow_id)->update([
                'current_weight' => $model->weight,
                'feed_percentage_to_kg' => ($model->weight / 100) * $cow->feed_percentage,
            ]);

        });

        static::deleted(function ($model) {
            $animalWeight = AnimalWeight::where('cow_id', $model->cow_id)->latest()->first();

            $cow = DB::table('cows')->where('id', $model->cow_id)->first();

            $newCow = DB::table('cows')->where('id', $model->cow_id)->update([
                'current_weight' => $animalWeight->weight,
                'feed_percentage_to_kg' => ($model->weight / 100) * $cow->feed_percentage,
            ]);

        });

    }

    public function cow()
    {
        return $this->belongsTo(Cow::class);
    }
}
