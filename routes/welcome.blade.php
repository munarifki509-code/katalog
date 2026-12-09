<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PinkPlay | Game Catalog</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #100d19;
            color: white;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 22px 8%;
            background: #191426;
        }

        .logo {
            color: #f15bb5;
            font-size: 27px;
            font-weight: bold;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 25px;
        }

        nav a:hover {
            color: #f15bb5;
        }

        .hero {
            min-height: 430px;
            padding: 100px 8%;
            background: linear-gradient(120deg, #24133d, #100d19);
        }

        .hero h1 {
            font-size: 48px;
            margin-bottom: 20px;
        }

        .hero h1 span {
            color: #f15bb5;
        }

        .hero p {
            color: #c5bfd2;
            font-size: 17px;
            line-height: 1.7;
            max-width: 550px;
            margin-bottom: 30px;
        }

        .btn {
            display: inline-block;
            background: #e843a5;
            color: white;
            padding: 13px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }

        .btn:hover {
            background: #bd2984;
        }

        .section {
            padding: 55px 8%;
        }

        .section h2 {
            font-size: 29px;
            margin-bottom: 30px;
        }

        .games {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
        }

        .game-card {
            background: #211b30;
            border-radius: 13px;
            overflow: hidden;
            transition: 0.3s;
        }

        .game-card:hover {
            transform: translateY(-7px);
        }

        .game-card img {
            width: 100%;
            height: 175px;
            object-fit: cover;
        }

        .game-info {
            padding: 18px;
        }

        .game-info h3 {
            margin-bottom: 10px;
        }

        .game-info p {
            color: #bdb5cb;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .category {
            display: inline-block;
            background: #40244f;
            color: #f7a8d8;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        footer {
            background: #191426;
            text-align: center;
            padding: 25px;
            color: #aaa;
            margin-top: 50px;
        }

        @media(max-width: 600px) {
            nav {
                flex-direction: column;
                gap: 18px;
            }

            nav a {
                margin: 0 7px;
                font-size: 13px;
            }

            .hero h1 {
                font-size: 34px;
            }
        }
    </style>
</head>

<body>

    <nav>
        <div class="logo">PinkPlay 🎮</div>

        <div>
            <a href="{{ url('/') }}">Home</a>
            <a href="{{ url('/games') }}">Katalog</a>
            <a href="{{ url('/categories') }}">Kategori</a>
            <a href="{{ url('/login') }}">Login</a>
            <a href="{{ url('/register') }}">Register</a>
        </div>
    </nav>

    <section class="hero">
        <h1>Welcome to <span>PinkPlay!</span></h1>

        <p>
            Temukan berbagai game menarik dari berbagai kategori.
            Jelajahi dunia gaming, temukan game favoritmu,
            dan nikmati pengalaman bermain yang menyenangkan.
        </p>

        <a href="{{ url('/games') }}" class="btn">
            Jelajahi Katalog Game
        </a>
    </section>

    <section class="section">
        <h2>🔥 Game Populer</h2>

        <div class="games">

            <div class="game-card">
                <img src="https://images.unsplash.com/photo-1542751371-adc38448a05e?w=600"
                     alt="Game action">

                <div class="game-info">
                    <h3>Action Games</h3>
                    <span class="category">Action</span>
                    <p>Game penuh aksi dan petualangan.</p>
                </div>
            </div>

            <div class="game-card">
                <img src="https://images.unsplash.com/photo-1511512578047-dfb367046420?w=600"
                     alt="Game adventure">

                <div class="game-info">
                    <h3>Adventure Games</h3>
                    <span class="category">Adventure</span>
                    <p>Jelajahi dunia dan petualangan baru.</p>
                </div>
            </div>

            <div class="game-card">
                <img src="https://images.unsplash.com/photo-1493711662062-fa541adb3fc8?w=600"
                     alt="Game racing">

                <div class="game-info">
                    <h3>Racing Games</h3>
                    <span class="category">Racing</span>
                    <p>Rasakan keseruan balapan.</p>
                </div>
            </div>

        </div>
    </section>

    <footer>
        <p>© 2026 PinkPlay. All Rights Reserved.</p>
        <p>Website Katalog Game Laravel</p>
    </footer>

</body>
</html>
