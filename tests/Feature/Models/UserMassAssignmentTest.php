<?php

use App\Models\ClassRoom;
use App\Models\User;

it('ignores role columns on mass assignment', function () {
    $u = User::factory()->siswa()->create();
    $u->update(['status' => 'Guru', 'class_rooms_id' => ClassRoom::factory()->create()->id, 'is_admin' => true, 'email_verified_at' => null]);
    $fresh = $u->fresh();
    expect($fresh->status)->toBe('Siswa')->and($fresh->class_rooms_id)->toBeNull()
        ->and($fresh->is_admin)->toBeFalse()->and($fresh->email_verified_at)->not->toBeNull();
});
