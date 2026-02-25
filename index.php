<?php
session_start();
if (isset($_SESSION['user'])) {
    header('location:dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ورود | sinakhosravy.ir</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container auth-container">
    <div class="curved-shape"></div>
    <div class="curved-shape2"></div>

    <div class="form-box Login">
        <h2 class="animation" style="--D:0; --S:21">ورود</h2>
        <form action="#" id="loginForm">
            <div class="input-box animation" style="--D:1; --S:22">
                <input type="text" id="username" required>
                <label for="username">نام کاربری</label>
                <box-icon type='solid' name='user' color="gray"></box-icon>
            </div>

            <div class="input-box animation" style="--D:2; --S:23">
                <input type="password" id="password" required>
                <label for="password">رمز عبور</label>
                <box-icon name='lock-alt' type='solid' color="gray"></box-icon>
            </div>

            <div id="ErrorRes" class="mt-2"></div>
            <div class="input-box animation" style="--D:3; --S:24">
                <button class="btn" type="button" onclick="LoginAdmin()">ورود</button>
            </div>

            <div class="regi-link animation" style="--D:4; --S:25">
                <p>حساب کاربری ندارید؟ <br> <a href="#" class="SignUpLink">ثبت نام</a></p>
            </div>
        </form>
    </div>

    <div class="info-content Login">
        <h2 class="animation" style="--D:0; --S:20">سینا خسروی</h2>
        <p class="animation" style="--D:1; --S:21">برنامه نویس وب، مدیر شبکه و طراح سایت وردپرسی. به پنل مدیریتی sinakhosravy.ir خوش آمدید.</p>
    </div>

    <div class="form-box Register">
        <h2 class="animation" style="--li:17; --S:0">ثبت نام</h2>
        <form action="#" id="registerForm">
            <div class="input-box animation" style="--li:18; --S:1">
                <input type="text" id="reg_username" required>
                <label for="reg_username">نام کاربری</label>
                <box-icon type='solid' name='user' color="gray"></box-icon>
            </div>

            <div class="input-box animation" style="--li:19; --S:3">
                <input type="password" id="reg_password" required>
                <label for="reg_password">رمز عبور</label>
                <box-icon name='lock-alt' type='solid' color="gray"></box-icon>
            </div>

            <div class="input-box animation" style="--li:20; --S:4">
                <input type="password" id="reg_conf_password" required>
                <label for="reg_conf_password">تکرار رمز عبور</label>
                <box-icon name='lock-alt' type='solid' color="gray"></box-icon>
            </div>

            <div id="RegisterRes" class="mt-2"></div>
            <div class="input-box animation" style="--li:20; --S:4">
                <button class="btn" type="button" onclick="RegisterAdmin()">ثبت نام</button>
            </div>

            <div class="regi-link animation" style="--li:21; --S:5">
                <p>حساب کاربری دارید؟ <br> <a href="#" class="SignInLink">ورود</a></p>
            </div>
        </form>
    </div>

    <div class="info-content Register">
        <h2 class="animation" style="--li:17; --S:0">پروفایل پویا</h2>
        <p class="animation" style="--li:18; --S:1">ثبت‌نام کنید تا بتوانید با سایت تعامل داشته باشید، پیام ارسال کنید و پروژه‌ها را دنبال کنید.</p>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="lib/function.js"></script>
<script src="script.js"></script>
<script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
</body>
</html>
