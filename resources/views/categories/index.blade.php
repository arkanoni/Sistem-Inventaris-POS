@extends('layouts.admin')

@section('title', 'Kategori')

@section('content')
    @include('partials.page-header', [
        'title' => 'Manajemen Kategori',
        'subtitle' => 'Kelompokkan produk agar katalog kasir mudah difilter.',
    ])

    @include('partials.alerts')

    <div>
        <section class="card">
            <h3 class="card-title">Tambah Kategori</h3>
            <form action="{{ route('categories.store') }}" method="POST">
                @csrf
                <div class="field">
                    <label for="name" class="form-label">Nama Kategori</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Minuman" class="form-control" required>
                </div>
                <div class="field">
                    <label for="description" class="form-label">Deskripsi (Opsional)</label>
                    <textarea id="description" name="description" rows="3" placeholder="Catatan singkat kategori..." class="form-control">{{ old('description') }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary w-full p-2.5">Simpan Kategori</button>
            </form>
        </section>

        <section class="card">
            <h3 class="card-title">Daftar Kategori ({{ $categories->count() }})</h3>
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Deskripsi</th>
                        <th class="w-[150px]">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td><strong>{{ $category->name }}</strong></td>
                            <td class="muted">{{ $category->description ?: '-' }}</td>
                            <td>
                                <div>
                                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-soft">Edit</a>
                                    <form action="{{ route('categories.destroy', $category) }}" method="POST" data-confirm="Hapus kategori ini?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="muted p-6 text-center">Belum ada kategori ditambahkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </div>
@endsection
