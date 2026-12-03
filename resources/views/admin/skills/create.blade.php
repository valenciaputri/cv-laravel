<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Skill - Admin</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f5f0ff;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
        }

        .container {
            width: 100%;
            max-width: 500px;
            background: white;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.05);
        }

        h1 {
            color: #6d28d9;
            font-size: 25px;
            margin-bottom: 8px;
        }

        p {
            color: #777;
            font-size: 13px;
            margin-bottom: 25px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #444;
        }

        input {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #ddd;
            border-radius: 10px;
            outline: none;
            margin-bottom: 20px;
            font-size: 14px;
        }

        input:focus {
            border-color: #8b5cf6;
        }

        .error {
            color: #dc2626;
            font-size: 12px;
            margin-top: -15px;
            margin-bottom: 15px;
        }

        .buttons {
            display: flex;
            gap: 10px;
        }

        button, .back {
            flex: 1;
            padding: 12px;
            border-radius: 10px;
            border: none;
            text-align: center;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        button {
            color: white;
            background: linear-gradient(135deg, #8b5cf6, #ec4899);
        }

        .back {
            color: #6d28d9;
            background: #ede9fe;
        }
    </style>
</head>

<body>
    <div class="container">

        <h1>Tambah Skill</h1>
        <p>Tambahkan kemampuan baru ke dalam portfolio kamu.</p>

        <form action="{{ route('admin.skills.store') }}" method="POST">
            @csrf

            <label for="nama_skill">Nama Skill</label>
            <input
                type="text"
                id="nama_skill"
                name="nama_skill"
                placeholder="Contoh: UI/UX Design"
                value="{{ old('nama_skill') }}"
                required
            >

            @error('nama_skill')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="tingkat">Tingkat Kemampuan (%)</label>
            <input
                type="number"
                id="tingkat"
                name="tingkat"
                placeholder="Contoh: 85"
                min="0"
                max="100"
                value="{{ old('tingkat') }}"
                required
            >

            @error('tingkat')
                <div class="error">{{ $message }}</div>
            @enderror

            <div class="buttons">
                <a href="{{ route('admin.skills.index') }}" class="back">
                    Kembali
                </a>

                <button type="submit">
                    Simpan Skill
                </button>
            </div>
        </form>

    </div>
</body>
</html>
