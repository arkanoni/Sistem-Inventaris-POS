@extends('layouts.admin')

@section('title', 'Metode Pembayaran')

@section('content')
    @include('partials.page-header', [
        'title' => 'Metode Pembayaran',
        'subtitle' => 'Kelola opsi pembayaran yang muncul di layar kasir saat checkout.',
    ])

    @include('partials.alerts')

    <div>
        <section class="card">
            <h3 class="card-title">Tambah Metode Pembayaran</h3>
            <form action="{{ route('payment-methods.store') }}" method="POST">
                @csrf
                <div class="field">
                    <label for="name" class="form-label">Nama Metode</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Tunai / QRIS" class="form-control" required>
                </div>
                <div class="field">
                    <label for="code" class="form-label">Kode</label>
                    <input type="text" id="code" name="code" value="{{ old('code') }}" placeholder="Contoh: CASH / QRIS" class="form-control" required>
                </div>
                <label class="form-label">
                    <input type="checkbox" name="is_active" value="1" class="w-auto align-middle accent-brand" @checked(old('is_active', true))>
                    <span>Aktif digunakan di kasir</span>
                </label>
                <button type="submit" class="btn btn-primary w-full p-2.5">Simpan Metode</button>
            </form>
        </section>

        <section class="card">
            <h3 class="card-title">Daftar Metode Pembayaran ({{ $paymentMethods->count() }})</h3>
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Kode</th>
                        <th>Status</th>
                        <th class="w-[150px]">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($paymentMethods as $method)
                        <tr>
                            <td><strong>{{ $method->name }}</strong></td>
                            <td><span>{{ $method->code }}</span></td>
                            <td>
                                @if ($method->is_active)
                                    <span>Aktif</span>
                                @else
                                    <span>Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div>
                                    <a href="{{ route('payment-methods.edit', $method) }}" class="btn btn-soft">Edit</a>
                                    <form action="{{ route('payment-methods.destroy', $method) }}" method="POST" data-confirm="Hapus metode ini?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="muted p-6 text-center">Belum ada metode pembayaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </div>
@endsection
