<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Kontak - Admin</title>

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
            color: #333;
            padding: 40px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        h1 {
            color: #6d28d9;
            font-size: 26px;
        }

        .header p {
            color: #777;
            font-size: 13px;
            margin-top: 5px;
        }

        .btn {
            display: inline-block;
            padding: 11px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-back {
            background: #e9d5ff;
            color: #6d28d9;
        }

        .btn-back:hover {
            background: #ddd6fe;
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
            min-width: 850px;
        }

        th, td {
            padding: 16px;
            text-align: left;
            border-bottom: 1px solid #eee;
            vertical-align: top;
        }

        th {
            color: #777;
            font-size: 13px;
        }

        td {
            font-size: 13px;
        }

        .message {
            max-width: 350px;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
            line-height: 1.7;
        }

        .empty {
            text-align: center;
            color: #999;
            padding: 35px;
        }

        .total {
            margin-bottom: 18px;
            color: #777;
            font-size: 13px;
        }

        /* Notifikasi berhasil */
        .alert-success {
            background: #dcfce7;
            color: #166534;
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13px;
            font-weight: 500;
        }

        /* Tombol hapus */
        .btn-delete {
            background: #fee2e2;
            color: #dc2626;
            border: none;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-delete:hover {
            background: #fecaca;
        }

        @media (max-width: 600px) {
            body {
                padding: 20px;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
        }
    </style>
</head>

<body>
    <div class="container">

        <div class="header">
            <div>
                <h1>Pesan Kontak</h1>
                <p>Daftar pesan yang dikirim pengunjung portfolio.</p>
            </div>

            <a href="{{ route('admin.dashboard') }}" class="btn btn-back">
                Kembali ke Dashboard
            </a>
        </div>

        <div class="table-box">

            {{-- Notifikasi berhasil --}}
            @if(session('success'))
                <div class="alert-success">
                    ✓ {{ session('success') }}
                </div>
            @endif

            <div class="total">
                Total pesan masuk:
                <strong>{{ $contacts->count() }}</strong>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Pesan</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($contacts as $index => $contact)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $contact->nama }}</td>
                            <td>{{ $contact->email }}</td>
                            <td class="message">{{ $contact->pesan }}</td>
                            <td>{{ $contact->tanggal }}</td>

                            <td>
                                <form
                                    action="{{ route('admin.contacts.destroy', $contact->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-delete">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty">
                                Belum ada pesan masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

    </div>
</body>
</html>
