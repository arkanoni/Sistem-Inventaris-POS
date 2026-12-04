@extends('layouts.admin')

@section('title', 'Edit Metode Pembayaran')

@section('content')
    <a href="{{ route('payment-methods.index') }}" class="btn btn-soft">← Kembali ke Metode Pembayaran</a>

    @include('partials.alerts')

    <section class="card">
        <h2 class="mb-3.5 text-[18px] font-bold">Edit Metode Pembayaran</h2>
        <form action="{{ route('payment-methods.update', $paymentMethod) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="field">
                <label for="name" class="form-label">Nama Metode</label>
                <input type="text" id="name" name="name" value="{{ old('name', $paymentMethod->name) }}" class="form-control" required>
            </div>
            <div class="field">
                <label for="code" class="form-label">Kode</label>
                <input type="text" id="code" name="code" value="{{ old('code', $paymentMethod->code) }}" class="form-control" required>
            </div>
            <label class="form-label">
                <input type="checkbox" name="is_active" value="1" class="w-auto align-middle accent-brand" @checked(old('is_active', $paymentMethod->is_active))>
                <span>Aktif digunakan di kasir</span>
            </label>
            <button type="submit" class="btn btn-primary px-[18px] py-2.5">Simpan Perubahan</button>
        </form>
    </section>
@endsection
