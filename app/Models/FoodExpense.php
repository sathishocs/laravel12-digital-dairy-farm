<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

#[ScopedBy(TenantScope::class)]
class FoodExpense extends Model
{
    //

    protected $guarded = [];

    protected static function booted(): void
    {

        static::creating(function ($model) {
            $user = auth()->user();
            $model->tenant_id = $user->tenant_id;
        });

        static::created(function (FoodExpense $foodExpense): void {
            // Automatically consume from FoodAdd records
            $foodExpense->consumeFromFoodAdds();
        });

        static::deleting(function (FoodExpense $foodExpense): void {
            // Restore quantities when expense is deleted
            $foodExpense->restoreToFoodAdds();
        });
    }

    public function food()
    {
        return $this->belongsTo(Food::class);
    }

    public function foodAdds()
    {
        return $this->belongsToMany(FoodAdd::class, 'food_expense_food_add')
            ->withPivot('qty_consumed')
            ->withTimestamps();
    }

    /**
     * Automatically consume from FoodAdd records based on available quantities
     */
    public function consumeFromFoodAdds()
    {
        $remainingQty = $this->qty;
        $foodAdds = FoodAdd::where('food_id', $this->food_id)
            ->withAvailableQty()
            ->orderBy('date', 'asc') // FIFO - First In, First Out
            ->get();

        $total_bill = 0;

        foreach ($foodAdds as $foodAdd) {
            if ($remainingQty <= 0) {
                break;
            }

            $qtyToConsume = min($remainingQty, $foodAdd->available_qty);

            $total_bill += $foodAdd->price * $qtyToConsume;
            // Create pivot record
            $this->foodAdds()->attach($foodAdd->id, [
                'qty_consumed' => $qtyToConsume,
                'total_bill_consumed' => $foodAdd->price * $qtyToConsume,
                'date' => $this->date,
            ]);

            // Consume from FoodAdd
            $foodAdd->consumeQty($qtyToConsume);

            $remainingQty -= $qtyToConsume;
        }

        $this->total_bill = $total_bill;
        $this->save();

        // If we couldn't consume all requested quantity, throw an exception
        if ($remainingQty > 0) {
            throw new \Exception('Insufficient food stock. Only '.($this->qty - $remainingQty).' units available out of '.$this->qty.' requested.');
        }
    }

    /**
     * Restore quantities to FoodAdd records when expense is deleted
     */
    public function restoreToFoodAdds()
    {
        try {
            // Load the foodAdds relationship with pivot data
            $foodAdds = $this->foodAdds()->withPivot('qty_consumed')->get();

            foreach ($foodAdds as $foodAdd) {
                $qtyToRestore = $foodAdd->pivot->qty_consumed ?? 0;
                if ($qtyToRestore > 0) {
                    $foodAdd->increment('available_qty', $qtyToRestore);
                    // Log::info("Restored {$qtyToRestore} units to FoodAdd ID: {$foodAdd->id}");
                }
            }
        } catch (\Exception $e) {
            Log::error('Error restoring quantities for FoodExpense ID: '.$this->id);
        }
    }

    /**
     * Get total consumed quantity from all FoodAdd records
     */
    public function getTotalConsumedQty()
    {
        return $this->foodAdds()->sum('qty_consumed');
    }

    /**
     * Get a summary of consumed FoodAdd records
     */
    public function getConsumedRecordsSummary()
    {
        if (! $this->foodAdds->count()) {
            return 'No records consumed yet.';
        }

        $summary = [];
        foreach ($this->foodAdds as $foodAdd) {
            $supplierName = $foodAdd->supplier ? $foodAdd->supplier->name : 'Unknown Supplier';
            $summary[] = "{$supplierName} ({$foodAdd->pivot->qty_consumed})";
        }

        return implode(', ', $summary);
    }

    /**
     * Check if there's sufficient stock for the requested quantity
     */
    public static function hasSufficientStock($foodId, $qty)
    {
        $availableStock = FoodAdd::where('food_id', $foodId)
            ->withAvailableQty()
            ->sum('available_qty');

        return $availableStock >= $qty;
    }

    /**
     * Get available stock for a specific food
     */
    public static function getAvailableStock($foodId)
    {
        return FoodAdd::where('food_id', $foodId)
            ->withAvailableQty()
            ->sum('available_qty');
    }

    public function cow()
    {
        return $this->belongsTo(Cow::class);
    }
}
