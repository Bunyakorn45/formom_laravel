<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ถวายพระพร</title>
    <!-- เพิ่ม Google Fonts Kanit -->
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #232526 0%, #616161 100%);
            font-family: 'Kanit', sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            max-width: 800px;
            width: 100%;
            background: rgba(40,40,40,0.96);
            border-radius: 18px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.25);
            padding: 32px 24px 24px 24px;
            text-align: center;
            margin: auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            font-family: 'Kanit', sans-serif; /* ใช้ Kanit กับ container ด้วย */
        }
        .royal-img {
            width: 100%;
            max-width: 700px;
            border-radius: 18px;
            box-shadow: 0 4px 32px rgba(0,0,0,0.25);
            margin-bottom: 24px;
            display: block;
            filter: grayscale(60%) brightness(0.92);
        }
        .wish-btn {
            background: #424242;
            color: #fff;
            font-size: 1.1rem;
            padding: 12px 36px;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            margin: 24px 0 18px 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.18);
            transition: background 0.2s;
            font-family: 'Kanit', sans-serif;
            align-self: center;
        }
        .wish-btn:hover {
            background: #212121;
        }
        .wish-btn:active {
            background: #212121;
        }
        .ornament {
            margin: 0 auto 18px auto;
            display: block;
            height: 48px;
            opacity: 0.7;
            filter: grayscale(80%);
            max-width: 90vw;
        }
        .count {
            font-size: 1.3rem;
            color: #bdbdbd;
            margin-top: 12px;
            font-weight: 500;
            text-align: center;
            font-family: 'Kanit', sans-serif;
        }
        @media (max-width: 900px) {
            .container {
                max-width: 98vw;
                padding: 18px 4vw 18px 4vw;
            }
            .royal-img {
                max-width: 98vw;
                border-radius: 12px;
            }
        }
        @media (max-width: 600px) {
            body {
                padding: 0;
            }
            .container {
                max-width: 100vw;
                padding: 8px 2vw 12px 2vw;
                border-radius: 8px;
            }
            .royal-img {
                max-width: 98vw;
                border-radius: 8px;
                margin-bottom: 16px;
            }
            .wish-btn {
                font-size: 1rem;
                padding: 10px 18px;
                margin: 16px 0 12px 0;
            }
            .ornament {
                height: 32px;
                margin-bottom: 12px;
            }
            .count {
                font-size: 1.1rem;
                margin-top: 8px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <img src="/images/S__104144950.png" alt="ถวายพระพร" class="royal-img">
        <button class="wish-btn" style="
    color: #bdbdbdff;
    font-size: 1.3rem;
    font-weight: 700;
    letter-spacing: 1px;
    padding: 16px 48px;
    border: none;
    border-radius: 40px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.28);
    transition: background 0.2s, color 0.2s, transform 0.1s;
    font-family: 'Kanit', sans-serif;
    align-self: center;
    margin: 32px 0 24px 0;
"
onclick="window.location.href='/form'">
    ลงนามถวายอาลัย
</button>
        <img src="/images/line2.png" alt="ornament" class="ornament">
        <div class="count">จำนวนผู้ร่วมลงนาม : {{ $thai_count }} คน</div>
    </div>
</body>
</html>