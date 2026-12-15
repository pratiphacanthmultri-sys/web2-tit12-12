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
        /* พื้นหลังหลักของทั้งระบบ (โทนห้องสืบสวนมืดขรึม + เส้นกริดกระดานคดี) */
        body {
            background-color: #0b0f19;
            background-image:
                radial-gradient(circle at 50% 0%, #1e293b 0%, #0b0f19 75%),
                linear-gradient(rgba(255, 255, 255, 0.02) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.02) 1px, transparent 1px);
            background-size: 100% 100%, 30px 30px, 30px 30px;
            color: #e2e8f0;
            font-family: 'IBM Plex Sans Thai', sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }

        /* ตกแต่งแถบเมนูด้านบน (div แรกใน body) ให้เหมือนแถบแฟ้มคดีลับ/เทปกั้นที่เกิดเหตุ */
        body > div:first-of-type {
            background: linear-gradient(180deg, #111827 0%, #090d16 100%);
            border-bottom: 2px solid #eab308;
            padding: 16px 5%;
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.8);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        /* ตกแต่งปุ่ม หน้าแรก และ เพิ่มสินค้า ให้ดูเป็นป้ายหลักฐานสืบสวน */
        body > div:first-of-type a {
            display: inline-flex;
            align-items: center;
            color: #facc15;
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            padding: 10px 22px;
            background-color: #1e293b;
            border: 1px solid #475569;
            border-left: 4px solid #eab308;
            border-radius: 6px;
            letter-spacing: 0.4px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);
            transition: all 0.25s ease;
        }

        /* เอฟเฟกต์เมื่อเอาเมาส์ชี้ปุ่มเมนู */
        body > div:first-of-type a:hover {
            background-color: #eab308;
            color: #090d16;
            border-color: #fef08a;
            box-shadow: 0 0 18px rgba(234, 179, 8, 0.6);
            transform: translateY(-2px);
        }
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
