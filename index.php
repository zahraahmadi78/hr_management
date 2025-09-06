<?php
require_once 'auth.php';
requireAuth();
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سیستم مدیریت منابع انسانی</title>
    <!-- Bootstrap RTL CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/dark-mode.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="assets/images/logo.png" alt="لوگو" height="40">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">داشبورد</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="employees.php">کارمندان</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="attendance.php">حضور و غیاب</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="payroll.php">حقوق و دستمزد</a>
                    </li>
                </ul>
                <div class="d-flex">
                    <div class="dropdown">
                        <button class="btn btn-light dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i> کاربر
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="profile.php">پروفایل</a></li>
                            <li><a class="dropdown-item" href="settings.php">تنظیمات</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php">خروج</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-4">
        <div class="row">
            <!-- Dashboard Cards -->
            <div class="col-md-3 mb-4">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h5 class="card-title">تعداد کل کارمندان</h5>
                        <h2 class="card-text">150</h2>
                        <i class="fas fa-users position-absolute top-50 end-0 me-3 opacity-50 fa-2x"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h5 class="card-title">حضور امروز</h5>
                        <h2 class="card-text">142</h2>
                        <i class="fas fa-user-check position-absolute top-50 end-0 me-3 opacity-50 fa-2x"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <h5 class="card-title">مرخصی‌های در انتظار</h5>
                        <h2 class="card-text">8</h2>
                        <i class="fas fa-calendar-alt position-absolute top-50 end-0 me-3 opacity-50 fa-2x"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h5 class="card-title">پروژه‌های فعال</h5>
                        <h2 class="card-text">12</h2>
                        <i class="fas fa-project-diagram position-absolute top-50 end-0 me-3 opacity-50 fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">فعالیت‌های اخیر</h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group">
                            <a href="#" class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">ثبت حضور جدید</h6>
                                    <small>3 دقیقه پیش</small>
                                </div>
                                <p class="mb-1">علی محمدی ساعت 8:30 وارد شد.</p>
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">درخواست مرخصی</h6>
                                    <small>1 ساعت پیش</small>
                                </div>
                                <p class="mb-1">سارا احمدی درخواست مرخصی استعلاجی ثبت کرد.</p>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">تست‌های در انتظار</h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group">
                            <a href="#" class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">تست عملکرد</h6>
                                    <span class="badge bg-primary rounded-pill">5</span>
                                </div>
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">تست امنیت</h6>
                                    <span class="badge bg-warning rounded-pill">3</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Theme Manager -->
    <script src="assets/js/theme-manager.js"></script>

</body>
</html> 