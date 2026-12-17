<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>

    {{-- ฟอนต์สไตล์งานสืบสวนและอ่านง่าย --}}
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Thai:wght@400;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">

    <style>

    </style>
</head>
<body>
    <div>
        <a href="{{ route( 'products.index') }}">หน้าแรก</a>
        <a href="{{ route('products.crate') }}">เพิ่มสินค้า</a>
    </div>

    @yield('content')
</body>
</html>
