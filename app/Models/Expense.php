<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Model;

#[ScopedBy(TenantScope::class)]
class Expense extends Model
{
    //

    protected $guarded = [];

    public function expensecategory()
    {
        return $this->belongsTo(ExpenseCategory::class, 'expense_category_id');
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
