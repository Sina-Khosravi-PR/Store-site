<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('location:index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<?php require_once 'head.php'; ?>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#"><i class="fa fa-bars"></i></a>
            </li>
        </ul>
    </nav>

    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="dashboard.php" class="brand-link">
            <span class="brand-text font-weight-light">پنل مدیریت سینا خسروی</span>
        </a>
        <?php require_once 'sidebar.php'; ?>
    </aside>

    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <h1 class="m-0">داشبورد پویا - sinakhosravy.ir</h1>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-info"><div class="inner"><h3>+50</h3><p>پروژه ثبت‌شده</p></div><div class="icon"><i class="fa fa-folder-open"></i></div></div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-success"><div class="inner"><h3>+120</h3><p>کاربر فعال</p></div><div class="icon"><i class="fa fa-users"></i></div></div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-warning"><div class="inner"><h3>HTML/CSS/JS</h3><p>تکنولوژی‌های اصلی</p></div><div class="icon"><i class="fa fa-code"></i></div></div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-danger"><div class="inner"><h3>PHP + MySQL</h3><p>بک‌اند شی‌گرا</p></div><div class="icon"><i class="fa fa-database"></i></div></div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header"><h3 class="card-title">درباره من</h3></div>
                    <div class="card-body">
                        <p>نام: سینا خسروی | مدرک: فوق دیپلم کامپیوتر نرم‌افزار | تخصص: برنامه‌نویسی و طراحی سایت با وردپرس و مدیریت شبکه.</p>
                        <p>مسلط به: HTML, CSS, JavaScript, Bootstrap, jQuery, PHP, MySQL, AJAX, C#, Python, Java</p>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <footer class="main-footer text-center">پنل مدیریت شخصی سینا خسروی</footer>
</div>
<?php require_once 'footer.php'; ?>
</body>
</html>
