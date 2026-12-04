@extends('layouts.app')

@section('title', 'Login')
@section('body-class', 'flex min-h-screen items-center justify-center bg-page p-4 leading-[1.45] text-ink')

@section('body')
    <div class="w-full max-w-[380px] rounded-xl border border-line bg-white p-7 shadow-[0_10px_25px_rgba(15,23,42,0.06)]">
        <div class="mb-3.5 flex items-center gap-2.5">
            <div class="inline-flex h-8 w-8 items-center justify-center rounded-[9px] bg-brand text-[15px] font-extrabold text-white">S</div>
            <span class="text-[16px] font-extrabold">SiTOKO</span>
        </div>

        <h2 class="mb-1.5 text-[20px] font-bold">Masuk ke Sistem</h2>
        <p class="mb-5 text-[13px] text-muted">Inventaris & Kasir Toko</p>

        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-[#fecaca] bg-[#fef2f2] px-3 py-2.5 text-[13px] text-[#b91c1c]">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="field">
                <label for="email" class="form-label text-[13px] font-semibold">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control py-2.5 focus:shadow-[0_0_0_3px_rgba(37,99,235,0.15)]" required autofocus>
            </div>

            <div class="field">
                <label for="password" class="form-label text-[13px] font-semibold">Password</label>
                <input type="password" id="password" name="password" class="form-control py-2.5 focus:shadow-[0_0_0_3px_rgba(37,99,235,0.15)]" required>
            </div>

            <div class="mb-[18px] flex items-center gap-2 text-[13px] text-[#475569]">
                <input type="checkbox" id="remember" name="remember" class="w-auto accent-brand">
                <label for="remember" class="cursor-pointer">Ingat saya</label>
            </div>

            <button type="submit" class="w-full cursor-pointer rounded-lg bg-brand px-3.5 py-2.5 text-[14px] font-semibold text-white transition-colors duration-150 hover:bg-brand-dark">Masuk</button>
        </form>
    </div>
@endsection
