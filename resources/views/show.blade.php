@extends('app')

@section('content')
<div style="padding: 24px 0;">
    <a href="{{ route('games.index') }}">&larr; Kembali ke Katalog</a>

    <h1>{{ $game->title }}</h1>
    <p><strong>Kategori:</strong> {{ $game->category->name ?? '-' }}</p>
    <p>{{ $game->description }}</p>

    @if(!empty($game->product_url))
        <p>
            <a href="{{ $game->product_url }}" target="_blank" rel="noopener noreferrer">
                Buka Link Produk (itch.io / GitHub)
            </a>
        </p>
    @endif

    @auth
        <div style="margin-top: 16px; display: flex; gap: 8px;">
            <a href="{{ route('games.edit', $game) }}">Ubah Data Produk</a>
            <form action="{{ route('games.destroy', $game) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
                @csrf
                @method('DELETE')
                <button type="submit">Hapus Data Produk</button>
            </form>
        </div>
    @endauth
</div>
@endsection