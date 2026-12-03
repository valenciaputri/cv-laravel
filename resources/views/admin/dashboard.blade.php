<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Valencia Portfolio</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f0ff;
            color: #333;
        }

        .navbar {
            background: white;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 3px 15px rgba(100, 60, 150, 0.08);
        }

        .navbar h2 {
            margin: 0;
            color: #7c3aed;
        }

        .logout {
            background: linear-gradient(135deg, #8b5cf6, #ec4899);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }

        .container {
            padding: 40px 7%;
        }

        .welcome {
            margin-bottom: 30px;
        }

        .welcome h1 {
            color: #7c3aed;
            margin-bottom: 8px;
        }

        .welcome p {
            color: #777;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(100, 60, 150, 0.08);
        }

        .card h3 {
            color: #777;
            font-size: 16px;
            margin-top: 0;
        }

        .number {
            font-size: 36px;
            font-weight: bold;
            color: #8b5cf6;
            margin: 10px 0 0;
        }

        .menu {
            margin-top: 35px;
            background: white;
            padding: 30px;
            border-radius: 15px;
        }

        .menu h2 {
            color: #7c3aed;
            margin-top: 0;
        }

        .menu a {
            display: inline-block;
            margin: 10px 15px 0 0;
            padding: 12px 20px;
            background: #f3e8ff;
            color: #7c3aed;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }

        .menu a:hover {
            background: #e9d5ff;
        }

        @media (max-width: 600px) {
            .cards {
                grid-template-columns: 1fr;
            }

            .container {
                padding: 25px 5%;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <h2>Valencia Portfolio</h2>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout">Logout</button>
        </form>
    </nav>

    <main class="container">

        <div class="welcome">
            <h1>Dashboard Admin</h1>
            <p>
                Selamat datang,
                {{ session('admin_username') }}!
                Kelola portfolio kamu melalui halaman ini.
            </p>
        </div>

        <div class="cards">

            <div class="card">
                <h3>Total Skills</h3>
                <p class="number">{{ $totalSkills }}</p>
            </div>

            <div class="card">
                <h3>Total Pesan Masuk</h3>
                <p class="number">{{ $totalPesan }}</p>
            </div>

        </div>

        <div class="menu">
            <h2>Menu Pengelolaan</h2>

            <a href="{{ route('admin.skills.index') }}">Kelola Skills</a>
            <a href="{{ route('admin.contacts.index') }}">Pesan Kontak</a>
            <a href="/">Lihat Portfolio</a>
        </div>

    </main>

</body>
</html>
