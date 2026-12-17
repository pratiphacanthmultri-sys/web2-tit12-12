@extends('layouts.app')


@section('title', 'แก้ไขสินค้า')


@section('content')
    <style>
        /* สไตล์ธีมลอยกระทง */
        .lk-wrapper {
            background: linear-gradient(135deg, #0b132b 0%, #1c2541 60%, #3a506b 100%);
            padding: 40px 20px;
            border-radius: 16px;
            min-height: 75vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Prompt', 'Kanit', sans-serif;
            position: relative;
            overflow: hidden;
        }

        /* แสงสะท้อนสีทองบนผิวน้ำ */
        .lk-wrapper::after {
            content: "🏮 ✨ 🪷 ✨ 🏮";
            position: absolute;
            bottom: 12px;
            font-size: 1.5rem;
            letter-spacing: 18px;
            opacity: 0.4;
            pointer-events: none;
        }

        .lk-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 215, 0, 0.4);
            border-radius: 16px;
            padding: 35px 30px;
            width: 100%;
            max-width: 480px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5), 0 0 15px rgba(255, 200, 50, 0.15);
            z-index: 1;
        }

        .lk-header {
            text-align: center;
            color: #ffd700;
            margin-bottom: 25px;
            font-size: 1.5rem;
            font-weight: bold;
            text-shadow: 0 0 10px rgba(255, 215, 0, 0.5);
        }

        .lk-card form label {
            display: block;
            color: #fceea7;
            margin-bottom: 6px;
            margin-top: 12px;
            font-weight: 500;
            font-size: 0.95rem;
        }

        .lk-card form input[type="text"] {
            width: 100%;
            padding: 12px 14px;
            border-radius: 8px;
            border: 1px solid rgba(255, 215, 0, 0.35);
            background: rgba(11, 19, 43, 0.65);
            color: #fff;
            font-size: 0.95rem;
            box-sizing: border-box;
            transition: all 0.3s ease;
        }

        .lk-card form input[type="text"]:focus {
            outline: none;
            border-color: #ffd700;
            box-shadow: 0 0 10px rgba(255, 215, 0, 0.45);
            background: rgba(11, 19, 43, 0.85);
        }

        .lk-card form br {
            display: none; /* ซ่อน br เพื่อจัดระยะด้วย CSS แทน */
        }

        .lk-card form button[type="submit"] {
            width: 100%;
            margin-top: 26px;
            padding: 12px;
            background: linear-gradient(90deg, #f59e0b 0%, #fbbf24 50%, #f59e0b 100%);
            color: #0b132b;
            border: none;
            border-radius: 8px;
            font-size: 1.05rem;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.4);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .lk-card form button[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(251, 191, 36, 0.65);
        }
    </style>

    <div class="lk-wrapper">
        <div class="lk-card">
            <div class="lk-header">🪷 แก้ไขสินค้า 🌕</div>

            <form action="{{ route('products.update', $products) }}" method="post">
                @csrf
                @method('PUT')
                <label for="">ชื่อสินค้า</label>
                <input type="text" name="name" value="{{ $products->name }}">


                <br>


                <label for="">ราคา</label>
                <input type="text" name="price" value="{{ $products->price }}">


                <br>


                <label for="">รายละเอียด</label>
                <input type="text" name="desc" value="{{ $products->desc }}">


                <br>


                <label for="">ลิงค์ภาพ</label>
                <input type="text" name="image" value="{{ $products->image }}">


                <br>


                <button type="submit">บันทึก</button>
            </form>
        </div>
    </div>

@endsection
