{{-- Layout halaman admin: topbar navigasi + area konten. Turunan dari layouts.app --}}
@extends('layouts.app')

@section('body')
    @php
        $navItems = [
            ['dashboard', 'Dashboard', 'dashboard'],
            ['categories.index', 'Kategori', 'categories.*'],
            ['products.index', 'Produk', 'products.*'],
            ['payment-methods.index', 'Metode Pembayaran', 'payment-methods.*'],
            ['employees.index', 'Karyawan Kasir', 'employees.*'],
            ['reports.index', 'Laporan', 'reports.*'],
        ];
    @endphp

    <header class="flex flex-wrap items-center justify-between gap-3.5 border-b border-line bg-white px-6 py-3 print:hidden">
        <div class="flex flex-wrap items-center gap-1.5">
            @foreach ($navItems as [$route, $label, $pattern])
                <a href="{{ route($route) }}"
                   @class([
                       'rounded-lg px-3 py-[7px] text-[13px] font-semibold no-underline transition-all duration-150 ease-[ease] hover:bg-brand-soft hover:text-brand',
                       'bg-brand-soft text-brand' => request()->routeIs($pattern),
                       'text-[#475569]' => ! request()->routeIs($pattern),
                   ])>{{ $label }}</a>
            @endforeach
        </div>
        <div class="flex items-center gap-3">
            <span class="text-[13px] text-[#475569]">Admin: <strong>{{ auth()->user()->name }}</strong></span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-logout">Logout</button>
            </form>
        </div>
    </header>

    <main class="mx-auto my-[22px] max-w-[1220px] px-5 pb-10">
        @yield('content')
    </main>
@endsection
