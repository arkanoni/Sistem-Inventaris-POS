@extends('layouts.admin')

@section('title', 'Karyawan Kasir')

@section('content')
    @include('partials.page-header', [
        'title' => 'Manajemen Karyawan Kasir',
        'subtitle' => 'Buat akun login terpisah untuk tiap pegawai kasir agar riwayat transaksi tercatat per orang.',
    ])

    @include('partials.alerts')

    <div>
        <section class="card">
            <h3 class="card-title">Tambah Akun Kasir</h3>
            <form action="{{ route('employees.store') }}" method="POST">
                @csrf
                <div class="field">
                    <label for="name" class="form-label">Nama Karyawan</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Rina (Kasir Pagi)" class="form-control" required>
                </div>
                <div class="field">
                    <label for="email" class="form-label">Email Login</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="rina@toko.test" class="form-control" required>
                </div>
                <div class="field">
                    <label for="password" class="form-label">Password Awal</label>
                    <input type="password" id="password" name="password" placeholder="Minimal 6 karakter" class="form-control" required>
                </div>
                <label class="form-label">
                    <input type="checkbox" name="is_active" value="1" class="w-auto align-middle accent-brand" @checked(old('is_active', true))>
                    <span>Akun aktif</span>
                </label>
                <button type="submit" class="btn btn-primary w-full p-2.5">Buat Akun Kasir</button>
            </form>
        </section>

        <section class="card">
            <h3 class="card-title">Daftar Karyawan Kasir ({{ $employees->count() }})</h3>
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Nama & Email</th>
                        <th>Transaksi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($employees as $employee)
                        <tr>
                            <td>
                                <strong>{{ $employee->name }}</strong><br>
                                <span class="muted">{{ $employee->email }}</span>
                            </td>
                            <td><strong>{{ $employee->transactions_count }}</strong> trx</td>
                            <td>
                                @if ($employee->is_active)
                                    <span>Aktif</span>
                                @else
                                    <span>Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('employees.toggle', $employee) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-soft px-2.5 py-[5px] text-[12px]">
                                        {{ $employee->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>

                                <form action="{{ route('employees.password', $employee) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="password" name="password" placeholder="Password baru" class="form-control" required>
                                    <button type="submit" class="btn btn-soft px-[9px] py-[5px] text-[12px]">Reset</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="muted p-6 text-center">Belum ada akun karyawan kasir.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </div>
@endsection
