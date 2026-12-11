<?php

namespace App\Filament\Admin\Resources\Users\Pages;

use App\Filament\Admin\Resources\Users\UserResource;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        // Password acak; pemilik akun mengaturnya lewat "Kirim tautan aktivasi".
        $user = new User(Arr::except($data, ['class_rooms_id']) + ['password' => Str::password(32)]);
        $user->forceFill(['class_rooms_id' => $data['class_rooms_id'] ?? null])->save();

        return $user;
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('edit', ['record' => $this->getRecord()]);
    }
}
