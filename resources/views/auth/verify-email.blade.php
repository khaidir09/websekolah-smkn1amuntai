{{-- <x-guest-layout>
    <x-auth-card>
        <x-slot name="logo">
            <a href="/">
                <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
            </a>
        </x-slot>

        <div class="mb-4 text-sm text-gray-600">
            {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
        </div>

        @if (session('status') == 'verification-link-sent')
            <div class="mb-4 font-medium text-sm text-green-600">
                {{ __('A new verification link has been sent to the email address you provided during registration.') }}
            </div>
        @endif

        <div class="mt-4 flex items-center justify-between">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf

                <div>
                    <x-button>
                        {{ __('Resend Verification Email') }}
                    </x-button>
                </div>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit" class="underline text-sm text-gray-600 hover:text-gray-900">
                    {{ __('Log Out') }}
                </button>
            </form>
        </div>
    </x-auth-card>
</x-guest-layout> --}}

@extends('layouts.verify')

@section('title')
    Verifikasi Email
@endsection

@section('content')
    <section class="section-verify text-center">
        <div class="container">
          <div class="img-verify">
            <img src="/images/img-login.png" alt="" />
          </div>
          <div class="text-content">
            <h4>Selamat, akun anda sudah berhasil dibuat!</h4>
            <p class="verifikasi">
              Untuk keamanan akun dan dapat mengakses halaman dashboard akun, silahkan verifikasi dulu akun anda melalui
              email yang telah kami kirimkan.
            </p>
            <p class="belum title-blue">Belum menerima email verifikasi ?</p>
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="btn btn-primary">Kirim Ulang</button>
            </form>
          </div>
        </div>
      </section>
@endsection