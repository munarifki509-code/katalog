@extends('app')

@section('content')
<div style="padding: 24px 0;">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
        <h1>Katalog Game</h1>

        @auth
            <div style="display: flex; gap: 8px;">
                <a href="{{ route('games.create') }}">+ Tambah Data Produk</a>
                <a href="{{ route('categories.index') }}">Kelola Kategori</a>
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            </div>
        @else
            <div style="display: flex; gap: 8px;">
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            </div>
        @endauth
    </div>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <form action="{{ route('games.index') }}" method="GET" style="margin: 16px 0; display: flex; gap: 8px; flex-wrap: wrap;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama produk/game...">
        <select name="category">
            <option value="">Semua Kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        <button type="submit">Cari</button>
    </form>

    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 16px;">
        @forelse($games as $game)
            <div style="border: 1px solid #ddd; padding: 14px; border-radius: 8px;">
                <h3>{{ $game->title }}</h3>
                <p>Kategori: {{ $game->category->name ?? '-' }}</p>
                <p>{{ \Illuminate\Support\Str::limit($game->description, 100) }}</p>

                <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-top: 10px;">
                    <a href="{{ route('games.show', $game) }}">Detail</a>

                    @if(!empty($game->product_url))
                        <a href="{{ $game->product_url }}" target="_blank" rel="noopener noreferrer">
                            Buka Link (itch.io / GitHub)
                        </a>
                    @endif
                </div>

                @auth
                    <div style="display: flex; gap: 8px; margin-top: 10px;">
                        <a href="{{ route('games.edit', $game) }}">Ubah</a>
                        <form action="{{ route('games.destroy', $game) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                    </div>
                @endauth
            </div>
        @empty
            <p>Belum ada data produk/game.</p>
        @endforelse
    </div>

    <div style="margin-top: 20px;">
        {{ $games->links() }}
    </div>
</div>
@endsection