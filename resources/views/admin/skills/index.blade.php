<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Skill - Admin</title>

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
            padding: 40px;
            color: #333;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 15px;
        }

        h1 {
            color: #6d28d9;
            font-size: 26px;
        }

        .btn {
            display: inline-block;
            padding: 11px 20px;
            border-radius: 10px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-add {
            background: linear-gradient(135deg, #8b5cf6, #ec4899);
            color: white;
        }

        .btn-back {
            background: #e9d5ff;
            color: #6d28d9;
        }

        .table-box {
            background: white;
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.04);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 16px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            color: #777;
            font-size: 13px;
        }

        td {
            font-size: 14px;
        }

        .progress {
            width: 150px;
            height: 9px;
            background: #eee;
            border-radius: 20px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #8b5cf6, #ec4899);
            border-radius: 20px;
        }

        .btn-edit {
            background: #ede9fe;
            color: #6d28d9;
        }

        .btn-delete {
            background: #fee2e2;
            color: #dc2626;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 13px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .action {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .action form {
            display: inline;
        }

        @media (max-width: 600px) {
            body { padding: 20px; }
            .header { align-items: flex-start; flex-direction: column; }
        }
    </style>
</head>

<body>
    <div class="container">

        <div class="header">
            <div>
                <h1>Kelola Skill</h1>
                <p>Atur daftar kemampuan pada portfolio.</p>
            </div>

            <div>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-back">
                    Kembali
                </a>

                <a href="{{ route('admin.skills.create') }}" class="btn btn-add">
                    + Tambah Skill
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="success">
                ✓ {{ session('success') }}
            </div>
        @endif

        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Skill</th>
                        <th>Tingkat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($skills as $index => $skill)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>{{ $skill->nama_skill }}</td>

                            <td>
                                <div>{{ $skill->tingkat }}%</div>
                                <div class="progress">
                                    <div class="progress-fill"
                                         style="width: {{ $skill->tingkat }}%">
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div class="action">
                                    <a href="{{ route('admin.skills.edit', $skill->id) }}"
                                       class="btn btn-edit">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.skills.destroy', $skill->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus skill ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-delete">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align:center;">
                                Belum ada data skill.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</body>
</html>
