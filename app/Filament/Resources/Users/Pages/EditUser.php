<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\Setting;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['expiry_date'] = DB::table('settings')->where('tenant_id', $data['id'])->first()?->expiry_date;
        return parent::mutateFormDataBeforeFill($data);
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {

        try {
            DB::beginTransaction();


            if ($data['is_main'] == true) {

                $setting =  DB::table('settings')->where('tenant_id', $record['id'])->first();
                if (!$setting) {
                    Setting::query()->createQuietly([
                        'tenant_id' => $record->id,
                        'expiry_date' => $data['expiry_date'],
                    ]);
                } else {
                    DB::table('settings')->where('tenant_id', $record['id'])->update([
                        'expiry_date' => $data['expiry_date'],
                    ]);
                }
            }
            $result = parent::handleRecordUpdate($record, $data);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            report($th);
            throw new \Exception("Failed to create ");
        }

        return $result;
    }
}
