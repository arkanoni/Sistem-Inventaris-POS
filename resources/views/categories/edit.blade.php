@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('content')
    <a href="{{ route('categories.index') }}" class="btn btn-soft">← Kembali ke Kategori</a>

    @include('partials.alerts')

    <section class="card">
        <h2 class="mb-3.5 text-[18px] font-bold">Edit Kategori</h2>
        <form action="{{ route('categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="field">
                <label for="name" class="form-label">Nama Kategori</label>
                <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" class="form-control" required>
            </div>
            <div class="field">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea id="description" name="description" rows="3" class="form-control">{{ old('description', $category->description) }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary px-[18px] py-2.5">Simpan Perubahan</button>
        </form>
    </section>
@endsection
