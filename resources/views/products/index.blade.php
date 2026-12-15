@extends('layouts.app')


@section('title', 'รายการสินค้า')


@section('content')
    <style>
        /* ตกแต่งตารางให้ดูเป็นการ์ดสีขาวสะอาดตา เข้าชุดกับหน้าฟอร์ม */
        table {
            width: 90%;
            max-width: 1100px;
            margin: 40px auto;
            border-collapse: collapse;
            background-color: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            border: none;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08), 0 8px 10px -6px rgba(0, 0, 0, 0.04);
            font-family: 'Sarabun', sans-serif;
        }


        /* ตกแต่งส่วนหัวตาราง (Header) */
        table th {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff;
            font-weight: 600;
            font-size: 15px;
            text-align: left;
            padding: 16px 20px;
            border: none;
            letter-spacing: 0.3px;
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
            color: #334155;
            font-size: 15px;
            border: none;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }


        /* สลับสีพื้นหลังแถวคู่บางๆ และเพิ่มเอฟเฟกต์ตอนเอาเมาส์ชี้ */
        table tr:nth-child(even) {
            background-color: #f8fafc;
        }


        table tr:hover td {
            background-color: #ecfdf5;
            transition: background-color 0.2s ease;
        }


        /* เน้นคอลัมน์รหัสสินค้าให้ดูเหมือนป้าย Badge */
        table td:first-child {
            font-weight: 700;
            color: #059669;
        }


        /* เน้นตัวหนาให้ชื่อสินค้าและราคา */
        table td:nth-child(2) {
            font-weight: 600;
            color: #0f172a;
        }


        table td:nth-child(3) {
            font-weight: 600;
            color: #10b981;
            white-space: nowrap;
        }


        /* ตกแต่งรูปภาพสินค้าให้ขอบมนและขยายเล็กน้อยเมื่อชี้ */
        table td img {
            width: 110px;
            height: 110px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
            transition: transform 0.2s ease;
        }


        table td img:hover {
            transform: scale(1.06);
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
