<?php

namespace App\Filament\Pages;

use App\Filament\Forms\Uploads;
use Filament\Auth\Pages\EditProfile as BaseEditProfile;
use Filament\Schemas\Schema;

/**
 * Profil sendiri di panel admin dan guru: nama, foto, dan password.
 * Email tidak bisa diubah di sini karena menjadi kunci login dan akan disinkron dari sistem lain.
 */
class EditProfile extends BaseEditProfile
{
    public function form(Schema $schema): Schema
    {
        return $schema->components([
            $this->getNameFormComponent(),
            Uploads::image('avatar', 'assets/user')->label('Foto profil')->avatar()
                ->validationMessages(['max' => 'Foto profil maksimal 2 MB.']),
            $this->getPasswordFormComponent(),
            $this->getPasswordConfirmationFormComponent(),
            $this->getCurrentPasswordFormComponent(),
        ]);
    }
}
