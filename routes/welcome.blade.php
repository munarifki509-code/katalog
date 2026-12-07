@extends('app')

@section('content')
<section style="padding: 48px 0; text-align: center;">
    <h1>Selamat Datang di PinkPlay</h1>
    <p>Jelajahi katalog game terbaru, cari berdasarkan kategori, dan temukan game favoritmu.</p>

    <div style="margin-top: 24px; display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
        <a href="{{ route('games.index') }}" style="padding: 10px 20px; background: #e11d48; color: #fff; text-decoration: none; border-radius: 6px;">
            Lihat Katalog Game
        </a>

        @auth
            <span style="padding: 10px 14px;">Halo, {{ auth()->user()->name }}</span>
        @else
            <a href="{{ route('login') }}" style="padding: 10px 20px; border: 1px solid #ccc; text-decoration: none; border-radius: 6px;">
                Login
            </a>
            <a href="{{ route('register') }}" style="padding: 10px 20px; border: 1px solid #ccc; text-decoration: none; border-radius: 6px;">
                Register
            </a>
        @endauth
    </div>
</section>
@endsection