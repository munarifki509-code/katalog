@extends('app')

@section('content')
<div style="padding: 24px 0; max-width: 600px;">
    <h1>Tambah Data Produk</h1>

    <form action="{{ route('games.store') }}" method="POST">
        @csrf

        <div style="margin-bottom: 12px;">
            <label>Judul Produk/Game</label><br>
            <input type="text" name="title" value="{{ old('title') }}" required style="width: 100%;">
            @error('title') <small style="color:red;">{{ $message }}</small> @enderror
        </div>

        <div style="margin-bottom: 12px;">
            <label>Kategori</label><br>
            <select name="category_id" required style="width: 100%;">
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <small style="color:red;">{{ $message }}</small> @enderror
        </div>

        <div style="margin-bottom: 12px;">
            <label>Deskripsi</label><br>
            <textarea name="description" rows="4" style="width: 100%;">{{ old('description') }}</textarea>
            @error('description') <small style="color:red;">{{ $message }}</small> @enderror
        </div>

        <div style="margin-bottom: 12px;">
            <label>Link Produk (itch.io / GitHub)</label><br>
            <input type="url" name="product_url" value="{{ old('product_url') }}" placeholder="https://..." style="width: 100%;">
            @error('product_url') <small style="color:red;">{{ $message }}</small> @enderror
        </div>

        <button type="submit">Simpan</button>
        <a href="{{ route('games.index') }}">Batal</a>
    </form>
</div>
@endsection