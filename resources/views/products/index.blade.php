@extends('layouts.app')


@section('title', 'รายการสินค้า')


@section('content')
    <style>
        /* เปลี่ยนพื้นหลังทั้งหน้าให้เป็นโทนกลางคืนเข้ากับธีมลอยกระทง */
        body {
            background-color: #070d1f;
            margin: 0;
            padding: 15px 20px;
            font-family: 'Prompt', 'Kanit', sans-serif;
        }

        /* ตกแต่งลิงก์ "หน้าแรก" และ "เพิ่มสินค้า" ที่อยู่ด้านบน (จาก layouts.app) */
        a[href*="products.create"],
        body > a,
        nav a,
        header a {
            display: inline-block;
            padding: 10px 22px;
            margin: 0 10px 18px 0;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            background: rgba(255, 255, 255, 0.08);
            color: #fceea7 !important;
            border: 1px solid rgba(255, 215, 0, 0.45);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            transition: all 0.25s ease;
        }

        /* เอฟเฟกต์เมื่อเอาเมาส์ชี้ปุ่มด้านบน */
        body > a:hover,
        nav a:hover,
        header a:hover {
            background: linear-gradient(90deg, #f59e0b 0%, #fbbf24 50%, #f59e0b 100%);
            color: #0b132b !important;
            border-color: #fbbf24;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(251, 191, 36, 0.5);
        }

        /* เน้นปุ่มที่ 2 (เพิ่มสินค้า) ให้เป็นสีทองโดดเด่น */
        body > a:nth-of-type(2),
        nav a:nth-of-type(2),
        header a:nth-of-type(2) {
            background: linear-gradient(90deg, #f59e0b 0%, #fbbf24 50%, #f59e0b 100%);
            color: #0b132b !important;
            border: none;
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.45);
        }

        body > a:nth-of-type(2):hover,
        nav a:nth-of-type(2):hover,
        header a:nth-of-type(2):hover {
            box-shadow: 0 6px 22px rgba(251, 191, 36, 0.75);
        }

        /* กรอบพื้นหลังธีมลอยกระทงของตาราง */
        .lk-wrapper {
            background: linear-gradient(135deg, #0b132b 0%, #1c2541 60%, #3a506b 100%);
            padding: 40px 20px;
            border-radius: 16px;
            min-height: 75vh;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255, 215, 0, 0.25);
        }

        /* แสงสะท้อนสีทองบนผิวน้ำ */
        .lk-wrapper::after {
            content: "🏮 ✨ 🪷 ✨ 🏮";
            position: absolute;
            bottom: 12px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 1.5rem;
            letter-spacing: 18px;
            opacity: 0.4;
            pointer-events: none;
            white-space: nowrap;
        }

        .lk-container {
            width: 95%;
            max-width: 1150px;
            margin: 0 auto 30px auto;
            position: relative;
            z-index: 1;
        }

        .lk-header {
            text-align: center;
            color: #ffd700;
            margin-bottom: 24px;
            font-size: 1.8rem;
            font-weight: bold;
            text-shadow: 0 0 10px rgba(255, 215, 0, 0.5);
        }

        /* ตกแต่งตารางแบบ Glassmorphism ธีมลอยกระทง */
        .lk-container table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid rgba(255, 215, 0, 0.35);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5), 0 0 15px rgba(255, 200, 50, 0.15);
        }

        /* ส่วนหัวตาราง */
        .lk-container table th {
            background: rgba(11, 19, 43, 0.85);
            color: #ffd700;
            font-weight: 600;
            font-size: 15px;
            text-align: left;
            padding: 16px 20px;
            border: none;
            border-bottom: 1px solid rgba(255, 215, 0, 0.4);
            letter-spacing: 0.3px;
        }

        /* จัดกึ่งกลางคอลัมน์รหัส รูปภาพ และจัดการ */
        .lk-container table th:first-child,
        .lk-container table td:first-child,
        .lk-container table th:nth-child(5),
        .lk-container table td:nth-child(5),
        .lk-container table th:last-child,
        .lk-container table td:last-child {
            text-align: center;
        }

        /* ช่องข้อมูลแต่ละแถว */
        .lk-container table td {
            padding: 16px 20px;
            color: #e2e8f0;
            font-size: 15px;
            border: none;
            border-bottom: 1px solid rgba(255, 215, 0, 0.15);
            vertical-align: middle;
        }

        /* สลับสีพื้นหลังแถวคู่บางๆ และเอฟเฟกต์ตอนชี้ */
        .lk-container table tr:nth-child(even) {
            background-color: rgba(11, 19, 43, 0.25);
        }

        .lk-container table tr:hover td {
            background-color: rgba(255, 215, 0, 0.1);
            transition: background-color 0.2s ease;
        }

        /* เน้นคอลัมน์รหัสสินค้า */
        .lk-container table td:first-child {
            font-weight: 700;
            color: #ffd700;
        }

        /* เน้นชื่อสินค้าและราคา */
        .lk-container table td:nth-child(2) {
            font-weight: 600;
            color: #ffffff;
        }

        .lk-container table td:nth-child(3) {
            font-weight: 600;
            color: #fbbf24;
            white-space: nowrap;
        }

        /* ตกแต่งรูปภาพสินค้า */
        .lk-container table td img {
            width: 110px;
            height: 110px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid rgba(255, 215, 0, 0.4);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.35);
            transition: transform 0.2s ease;
        }

        .lk-container table td img:hover {
            transform: scale(1.06);
        }

        /* ตกแต่งลิงก์แก้ไข / ลบ ในคอลัมน์จัดการ */
        .lk-container table td:last-child a {
            display: inline-block;
            padding: 6px 12px;
            margin: 4px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: transform 0.2s ease, opacity 0.2s ease;
        }

        .lk-container table td:last-child a:first-child {
            background: rgba(251, 191, 36, 0.2);
            color: #fde047;
            border: 1px solid rgba(251, 191, 36, 0.45);
        }

        .lk-container table td:last-child a:last-child {
            background: rgba(239, 68, 68, 0.2);
            color: #fca5a5;
            border: 1px solid rgba(239, 68, 68, 0.45);
        }

        .lk-container table td:last-child a:hover {
            transform: translateY(-1px);
            opacity: 0.9;
        }
    </style>

    <div class="lk-wrapper">
        <div class="lk-container">
            <div class="lk-header">🪷 รายการสินค้า 🌕</div>

            <table border="1">
                <tr>
                    <th>รหัส</th>
                    <th>ชื่อ</th>
                    <th>ราคา</th>
                    <th>รายละเอียด</th>
                    <th>ภาพ</th>
                    <th>จัดการ</th>
                </tr>
                @foreach ($products as $p)
                    <tr>
                        <td>{{$p->id}}</td>
                        <td>{{$p->name}}</td>
                        <td>{{$p->price}}</td>
                        <td>{{$p->desc}}</td>
                        <td>
                            <img src="{{ $p->image }}" alt="" width="200">
                        </td>
                        <td>
                            <a href="{{ route('products.edit', $p) }}">แก้ไข 📃</a>

                            <a href="{{ route('products.delete', $p) }}">ลบ 🗑️</a>
                        </td>
                    </tr>
                @endforeach
            </table>
        </div>
    </div>

@endsection
