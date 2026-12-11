<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\MeResource;
use Illuminate\Http\Request;

class MeController
{
    public function __invoke(Request $request): MeResource
    {
        return new MeResource($request->user());
    }
}
