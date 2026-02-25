<?php

class Api
{
    private mysqli $con;

    public function __construct()
    {
        $host = getenv('DB_HOST') ?: '127.0.0.1';
        $user = getenv('DB_USER') ?: 'root';
        $pass = getenv('DB_PASS') ?: '';
        $db = getenv('DB_NAME') ?: 'webc';

        $this->con = mysqli_connect($host, $user, $pass, $db) or die(mysqli_connect_error());
        $this->con->set_charset('utf8mb4');
    }

    public function __destruct()
    {
        if (isset($this->con)) {
            $this->con->close();
        }
    }

    public function adminLogin(): string
    {
        $user = trim($_POST['user'] ?? '');
        $pass = trim($_POST['pass'] ?? '');

        if ($user === '' || $pass === '') {
            return json_encode([
                'status' => '0',
                'mess' => "<div class='alert alert-danger'>نام کاربری و رمز عبور را وارد کنید</div>"
            ], JSON_UNESCAPED_UNICODE);
        }

        $stmt = $this->con->prepare('SELECT token, password FROM admin WHERE username = ? LIMIT 1');
        $stmt->bind_param('s', $user);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();
            if (password_verify($pass, $row['password'])) {
                session_start();
                $_SESSION['user'] = $row['token'];

                return json_encode([
                    'status' => '1',
                    'mess' => 'ورود با موفقیت انجام شد'
                ], JSON_UNESCAPED_UNICODE);
            }
        }

        return json_encode([
            'status' => '0',
            'mess' => "<div class='alert alert-danger'>نام کاربری یا رمز عبور اشتباه است</div>"
        ], JSON_UNESCAPED_UNICODE);
    }

    public function adminRegister(): string
    {
        $user = trim($_POST['user'] ?? '');
        $pass = trim($_POST['pass'] ?? '');
        $cPass = trim($_POST['Cpass'] ?? '');

        if ($user === '') {
            return json_encode(['status' => '0', 'mess' => "<div class='alert alert-danger'>نام کاربری نمیتواند خالی باشد</div>"], JSON_UNESCAPED_UNICODE);
        }
        if ($pass === '') {
            return json_encode(['status' => '0', 'mess' => "<div class='alert alert-danger'>رمز عبور نمیتواند خالی باشد</div>"], JSON_UNESCAPED_UNICODE);
        }
        if ($cPass === '') {
            return json_encode(['status' => '0', 'mess' => "<div class='alert alert-danger'>تکرار رمز عبور را وارد کنید</div>"], JSON_UNESCAPED_UNICODE);
        }
        if ($cPass !== $pass) {
            return json_encode(['status' => '0', 'mess' => "<div class='alert alert-danger'>تکرار رمز عبور صحیح نیست</div>"], JSON_UNESCAPED_UNICODE);
        }

        $checkStmt = $this->con->prepare('SELECT id FROM admin WHERE username = ? LIMIT 1');
        $checkStmt->bind_param('s', $user);
        $checkStmt->execute();
        if ($checkStmt->get_result()->num_rows > 0) {
            return json_encode(['status' => '0', 'mess' => "<div class='alert alert-danger'>این نام کاربری قبلا ثبت شده است</div>"], JSON_UNESCAPED_UNICODE);
        }

        $token = md5('1300' . $user . '1530' . time());
        $hash = password_hash($pass, PASSWORD_DEFAULT);

        $stmt = $this->con->prepare('INSERT INTO admin(token, username, password) VALUES(?, ?, ?)');
        $stmt->bind_param('sss', $token, $user, $hash);
        $stmt->execute();

        return json_encode([
            'status' => '1',
            'mess' => "<div class='alert alert-success'>ثبت نام با موفقیت انجام شد</div>"
        ], JSON_UNESCAPED_UNICODE);
    }
}
