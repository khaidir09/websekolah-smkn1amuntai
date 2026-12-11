<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\FailedPasswordResetLinkRequestResponse;
use Laravel\Fortify\Contracts\SuccessfulPasswordResetLinkRequestResponse;

/** Respons seragam (juga untuk email tidak terdaftar dan throttle) agar tidak membocorkan akun yang ada. */
class PasswordResetLinkResponse implements FailedPasswordResetLinkRequestResponse, SuccessfulPasswordResetLinkRequestResponse
{
    public function __construct(protected string $status = '') {}

    public function toResponse($request)
    {
        return response()->json(['message' => __('passwords.sent_generic')]);
    }
}
