<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\Scopes\TenantScope;
use App\Models\Setting;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;


    protected function handleRecordCreation(array $data): Model
    {
        try {

            DB::beginTransaction();
            $user = User::create($data);
            if ($data['is_main'] == true) {
                Setting::query()->createQuietly([
                    'tenant_id' => $user->id,
                    'expiry_date' => $data['expiry_date'],
                ]);
            }



            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            report($th);
            throw new \Exception("Failed to create ");
        }
        return $user;
    }
}
