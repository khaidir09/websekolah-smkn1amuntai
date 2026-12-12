<?php

namespace App\Notifications\Auth;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

/**
 * Email atur ulang kata sandi lewat antrean. Pengiriman SMTP tidak lagi terjadi di dalam request,
 * sehingga waktu respons forgot-password sama untuk email terdaftar dan tidak terdaftar.
 * URL-nya tetap dari ResetPassword::createUrlUsing (FortifyServiceProvider).
 */
class QueuedResetPassword extends ResetPassword implements ShouldQueue
{
    use Queueable;
}
