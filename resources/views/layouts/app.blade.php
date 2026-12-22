<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') - Pengelolaan Barang</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #ffdfdf;
            color: #26303b;
        }

        .atas {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 24px;
            background: #6985a0;
            color: #fff;
        }

        .atas a,
        .atas button {
            color: #fff;
            text-decoration: none;
            background: none;
            border: 0;
            font: inherit;
            cursor: pointer;
            padding: 0;
        }

        .atas .kanan {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .atas form {
            margin: 0;
        }

        main {
            max-width: 1100px;
            margin: 28px auto;
            padding: 0 16px 40px;
        }

        h1 {
            margin: 0 0 4px;
            color: #2e5070;
            font-size: 28px;
        }

        h3 {
            color: #6985a0;
            margin: 28px 0 12px;
        }

        .sub {
            margin: 0 0 22px;
            color: #667;
        }

        .bar {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 18px;
        }

        .kotak {
            background: #ffffff;
            border-radius: 10px;
            padding: 18px 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .07);
            margin-bottom: 18px;
        }

        .bungkus-tabel {
            overflow-x: auto;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .07);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 12px 14px;
            font-size: 14px;
            color: #43596d;
            border-bottom: 2px solid #dbe6f2;
            white-space: nowrap;
        }

        td {
            padding: 12px 14px;
            border-bottom: 1px solid #e8eff7;
            font-size: 14px;
            vertical-align: top;
        }

        tr:last-child td {
            border-bottom: 0;
        }

        .kanan-angka {
            text-align: right;
            white-space: nowrap;
        }

        .kosong {
            text-align: center;
            color: #778;
            padding: 26px;
        }

        .tombol {
            display: inline-block;
            padding: 9px 16px;
            font-size: 14px;
            color: #fff;
            background: #43596d;
            border: 0;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
        }

        .tombol.kecil {
            padding: 6px 12px;
            font-size: 13px;
        }

        .tombol.abu {
            background: #fff;
            color: #43596d;
            border: 1px solid #c8d6e8;
        }

        .tombol.merah {
            background: #b3261e;
        }

        .aksi {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .aksi form {
            margin: 0;
        }

        .lencana {
            display: inline-block;
            padding: 3px 10px;
            font-size: 12px;
            border-radius: 999px;
            font-weight: bold;
        }

        .hijau {
            background: #dff3e6;
            color: #1b6b3a;
        }

        .kuning {
            background: #fff2cc;
            color: #8a6200;
        }

        .merah-muda {
            background: #fdecec;
            color: #8a1c1c;
        }

        .abu-muda {
            background: #e8ecea;
            color: #556;
        }

        .pesan {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .pesan.sukses {
            background: #dff3e6;
            color: #1b6b3a;
        }

        .pesan.galat {
            background: #fdecec;
            color: #8a1c1c;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
            font-weight: bold;
        }

        input[type=text],
        input[type=number],
        input[type=date],
        select {
            width: 100%;
            padding: 10px 12px;
            font-size: 14px;
            border: 1px solid #c8d6e8;
            border-radius: 6px;
            background: #fff;
        }

        .grid-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 16px;
        }

        .ringkasan {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 18px;
        }

        .ringkasan .kotak {
            margin: 0;
        }

        .ringkasan .nilai {
            font-size: 28px;
            font-weight: bold;
            margin-top: 6px;
        }

        .total {
            max-width: 340px;
            margin-left: auto;
        }

        .total div {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
        }

        .total .besar {
            font-weight: bold;
            font-size: 17px;
            border-top: 2px solid #dbe6f2;
            margin-top: 4px;
            padding-top: 10px;
        }

        .menu {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 16px;
            margin-top: 16px;
        }

        .menu a {
            display: block;
            padding: 22px;
            text-decoration: none;
            color: #507292;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .07);
        }

        .menu a:hover {
            background: #1a4774;
            color: #fff;
        }

        .menu strong {
            display: block;
            font-size: 18px;
            margin-bottom: 6px;
        }

        .menu span {
            font-size: 13px;
            opacity: .8;
        }
    </style>
</head>

<body>
    <div class="atas">
        @if (request()->is('dashboard'))
            <strong>Pengelolaan Barang ✿ ✿ ✿</strong>
        @else
            <a href="/dashboard">&larr; Dashboard</a>
        @endif
        <div class="kanan">
            <span>{{ session('username') }} ({{ session('nama_role') }})</span>
            <span>|</span>
            <form method="POST" action="/logout">
                @csrf
                <button type="submit">Keluar</button>
            </form>
        </div>
    </div>

    <main>
        @if (session('sukses'))
            <div class="pesan sukses">{{ session('sukses') }}</div>
        @endif
        @if (session('galat'))
            <div class="pesan galat">{{ session('galat') }}</div>
        @endif
        @foreach ($errors->all() as $pesan)
            <div class="pesan galat">{{ $pesan }}</div>
        @endforeach

        @yield('isi')
    </main>

    @stack('skrip')
</body>

</html>
