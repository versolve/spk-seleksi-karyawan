<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | SPK Seleksi Karyawan</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="masuk">
<main class="masuk-map">
    <span class="masuk-tab">Seleksi Karyawan</span>
    <div class="masuk-kertas">
        <h1>Masuk ke sistem pendukung keputusan</h1>
        <form method="post" action="{{ route('login') }}">
            @csrf
            @include('bagian.input', ['nama' => 'email', 'label' => 'Email', 'tipe' => 'email', 'lain' => 'required autofocus autocomplete=username'])
            @include('bagian.input', ['nama' => 'password', 'label' => 'Password', 'tipe' => 'password', 'lain' => 'required autocomplete=current-password'])
            <div class="kolom"><label class="centang"><input type="checkbox" name="ingat" value="1"> Tetap masuk di perangkat ini</label></div>
            <button>Masuk</button>
        </form>
    </div>
</main>
</body>
</html>
