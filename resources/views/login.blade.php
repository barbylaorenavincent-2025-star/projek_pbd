<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Pengelolaan Barang</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
            background: #d3efff;
        }

        .kotak {
            width: 100%;
            max-width: 380px;
            background: #ffd6d6;
            padding: 32px 28px;
            border-radius: 10px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, .08);
        }

        h2 {
            margin: 0 0 4px;
            color: #445e77;
        }

        p {
            margin: 0 0 22px;
            color: rgb(11, 14, 53);
            font-size: 14px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 16px;
            font-size: 15px;
            border: 1px solid #c8d6e8;
            border-radius: 6px;
        }

        button {
            width: 100%;
            padding: 11px;
            font-size: 15px;
            color: #fff;
            background: #6985a0;
            border: 0;
            border-radius: 6px;
            cursor: pointer;
        }

        .galat {
            margin-bottom: 16px;
            padding: 10px 12px;
            font-size: 14px;
            color: #8a1c1c;
            background: #fdecec;
            border-radius: 6px;
        }
    </style>
</head>

<body>
    <div class="kotak">
        <h2>Pengelolaan Barang</h2>
        <p>Silakan masuk untuk melanjutkan</p>

        @if (session('galat'))
            <div class="galat">{{ session('galat') }}</div>
        @endif

        @foreach ($errors->all() as $pesan)
            <div class="galat">{{ $pesan }}</div>
        @endforeach

        <form method="POST" action="/login">
            @csrf
            <label>Username</label>
            <input type="text" name="username" value="{{ old('username') }}" autofocus>

            <label>Password</label>
            <input type="password" name="password">

            <button type="submit">Masuk</button>
        </form>
    </div>
</body>

</html>
