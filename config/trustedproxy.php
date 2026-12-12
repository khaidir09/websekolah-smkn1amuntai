<?php

return [
    /*
    | Proxy tepercaya (Nginx di VPS yang sama = 127.0.0.1). Tanpa ini $request->ip() selalu alamat
    | proxy, sehingga semua pengunjung berbagi satu bucket throttle (login, form saran, reset password).
    | Daftar dipisah koma. Kalau situs nanti di belakang Cloudflare, tambahkan rentang IP Cloudflare.
    */
    'proxies' => env('TRUSTED_PROXIES'),
];
