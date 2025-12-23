<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[ScopedBy(TenantScope::class)]
class Cow extends Model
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
            // dd($model);
            AnimalWeight::create([
                'cow_id' => $model->id,
                'date' => $model->start_date,
                'weight' => $model->current_weight,
                'is_default' => 1,
            ]);
        });

        static::updating(function ($model) {

            if ($model->isDirty('cow_image')) {
                $originalImage = $model->getOriginal('cow_image');

                if ($originalImage && Storage::exists($originalImage)) {
                    Storage::delete($originalImage);
                }
            }
        });

        static::updated(function ($model) {
            $weight = AnimalWeight::where('cow_id', $model->id)
                ->where('is_default', 1)
                ->first();

            if ($weight) {
                $weight->update([
                    'date' => $model->start_date,
                ]);
            } else {
                AnimalWeight::create([
                    'cow_id' => $model->id,
                    'date' => $model->start_date,
                    'weight' => $model->current_weight,
                    'is_default' => 1,

                ]);
            }

            // AnimalWeight::create([
            //     'cow_id'=>$model->id,
            //     'date'=>$model->start_date,
            //     'weight'=>$model->current_weight
            //    ]);
        });

        static::deleting(function ($cow) {
            if (Storage::exists($cow->cow_image ?? '')) {
                Storage::delete($cow->cow_image ?? '');
            }
        });
    }

    public function breedingrecords()
    {
        return $this->hasMany(BreedingRecord::class);
    }

    public function breedingrecord()
    {
        return $this->hasOne(BreedingRecord::class);
    }

    public function cowfoods()
    {
        return $this->hasMany(CowFood::class);
    }

    public function foodexpenses()
    {
        return $this->hasMany(FoodExpense::class, 'cow_id');
    }
}
