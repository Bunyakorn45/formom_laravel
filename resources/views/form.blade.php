<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ลงนามไว้อาลัย</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/form.css">
</head>
<body>
    <div class="main-center">
        <img src="/images/S__104144950.png" alt="header" class="header-img">
        <form class="form-container" method="POST" action="/submit" novalidate id="signForm">
            @csrf
            <img src="/images/line2.png" alt="ornament" class="ornament">
            <div class="form-title">ข้าพระพุทธเจ้า</div>
            <div class="form-group">
                <label for="firstname">ชื่อ</label>
                <input type="text" id="firstname" name="firstname" class="text-input" required autocomplete="given-name" />
                <div class="field-error" id="error-firstname" aria-live="polite">กรุณากรอกชื่อ</div>
            </div>
            <div class="form-group">
                <label for="lastname">นามสกุล</label>
                <input type="text" id="lastname" name="lastname" class="text-input" required autocomplete="family-name" />
                <div class="field-error" id="error-lastname" aria-live="polite">กรุณากรอกนามสกุล</div>
            </div>
            <img src="/images/line2.png" alt="ornament" class="ornament">
            <button type="submit" class="submit-btn">
                ลงนามถวายอาลัย
            </button>
        </form>
    </div>
    <script src="/js/form.js"></script>
</body>
</html>