<?php

namespace App\Console\Commands;

use App\Models\MilkSale;
use App\Models\Scopes\TenantScope;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class Payment extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:payment';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $milksles = MilkSale::query()->withoutGlobalScope(TenantScope::class)->get();

        foreach ($milksles as $milksale) {
            DB::table('payments')->insert([
                'customer_id' => $milksale->customer_id,
                'date' => $milksale->date,
                'amount' => $milksale->payment,
                'milk_sale_id' => $milksale->id,
                'tenant_id' => $milksale->tenant_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
