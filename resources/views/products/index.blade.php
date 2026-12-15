@extends('layouts.app')


@section('title', 'รายการสินค้า')


@section('content')
    {{-- นำเข้าฟอนต์แนวรายงานสืบสวน/พิมพ์ดีด และฟอนต์อ่านง่ายจาก Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Thai:wght@400;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">

    <style>
        /* พื้นหลังโทนห้องสืบสวนมืดขรึม (Noir / Midnight Slate) */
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
            padding: 20px;
        }

        /* ตกแต่งปุ่มเมนูด้านบน (หน้าแรก / เพิ่มสินค้า) ให้เหมือนป้ายแฟ้มคดี/เทปเหลือง */
        body a {
            display: inline-block;
            color: #facc15 !important;
            text-decoration: none !important;
            font-family: 'IBM Plex Sans Thai', sans-serif;
            font-weight: 600;
            font-size: 15px;
            padding: 10px 20px;
            margin: 5px 8px 15px 0;
            background-color: #111827;
            border: 1px solid #854d0e;
            border-left: 4px solid #eab308;
            border-radius: 6px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.6);
            transition: all 0.25s ease;
            letter-spacing: 0.3px;
        }

        body a:hover {
            background-color: #eab308;
            color: #090d16 !important;
            border-color: #fef08a;
            box-shadow: 0 0 18px rgba(234, 179, 8, 0.5);
            transform: translateY(-2px);
        }

        /* ตกแต่งตารางให้ดูเหมือนตารางหลักฐานในแฟ้มคดีลับ (Evidence Log) */
        table {
            width: 90%;
            max-width: 1100px;
            margin: 30px auto;
            border-collapse: collapse;
            background-color: #111827;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #334155;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.75), 0 0 0 1px rgba(234, 179, 8, 0.15);
            font-family: 'IBM Plex Sans Thai', sans-serif;
        }

        /* ตกแต่งส่วนหัวตาราง (Header) สไตล์แถบเทปกั้นที่เกิดเหตุ */
        table th {
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            color: #facc15;
            font-weight: 700;
            font-size: 15px;
            text-align: left;
            padding: 18px 20px;
            border: none;
            border-bottom: 2px solid #eab308;
            letter-spacing: 0.8px;
            text-transform: uppercase;
        }

        /* จัดกึ่งกลางคอลัมน์รหัสและรูปภาพ */
        table th:first-child,
        table td:first-child,
        table th:last-child,
        table td:last-child {
            text-align: center;
        }

        /* ตกแต่งช่องข้อมูลแต่ละแถว */
        table td {
            padding: 16px 20px;
            color: #cbd5e1;
            font-size: 15px;
            border: none;
            border-bottom: 1px solid #1e293b;
            vertical-align: middle;
        }

        /* สลับสีพื้นหลังแถวคู่บางๆ และเพิ่มเอฟเฟกต์ไฮไลต์ไฟฉายส่องหลักฐานตอนชี้ */
        table tr:nth-child(even) {
            background-color: #151e32;
        }

        table tr:hover td {
            background-color: rgba(234, 179, 8, 0.08);
            color: #f8fafc;
            transition: background-color 0.2s ease;
        }

        /* เน้นคอลัมน์รหัสสินค้าให้เหมือนรหัสวัตถุพยาน (Case ID) */
        table td:first-child {
            font-family: 'Space Mono', monospace;
            font-weight: 700;
            color: #eab308;
            font-size: 15px;
        }

        /* เน้นตัวหนาให้ชื่อสินค้า */
        table td:nth-child(2) {
            font-weight: 600;
            color: #f1f5f9;
            font-size: 16px;
        }

        /* เน้นคอลัมน์ราคาด้วยโทนสีฟ้าเรดาร์สืบสวน */
        table td:nth-child(3) {
            font-family: 'Space Mono', monospace;
            font-weight: 700;
            color: #38bdf8;
            white-space: nowrap;
        }

        /* ตกแต่งรูปภาพสินค้าให้เหมือนภาพถ่ายหลักฐานโพลารอยด์/แฟ้มคดี */
        table td img {
            width: 110px;
            height: 110px;
            object-fit: cover;
            border-radius: 6px;
            border: 2px solid #475569;
            padding: 3px;
            background-color: #0f172a;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.6);
            filter: contrast(105%) saturate(85%);
            transition: all 0.25s ease;
        }

        table td img:hover {
            transform: scale(1.08);
            border-color: #eab308;
            filter: contrast(110%) saturate(105%);
            box-shadow: 0 0 15px rgba(234, 179, 8, 0.45);
        }
    </style>


    <table border="1">
        <tr>
            <th>รหัส</th>
            <th>ชื่อ</th>
            <th>ราคา</th>
            <th>รายละเอียด</th>
            <th>ภาพ</th>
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
            </tr>
        @endforeach
    </table>


@endsection
