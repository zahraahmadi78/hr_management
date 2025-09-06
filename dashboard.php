<?php
require_once 'auth.php';
requireAuth();
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HRMS Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/dark-mode.css">
</head>
<body>
<div class="d-flex min-vh-100">
    <!-- Sidebar -->
    <aside class="sidebar bg-white border-end p-4 d-flex flex-column justify-content-between">
        <div>
            <div class="d-flex align-items-center mb-5">
                <div class="sidebar-logo bg-primary rounded d-flex align-items-center justify-content-center me-2" style="width:40px;height:40px;">
                    <i class="fa-solid fa-infinity fa-lg text-white"></i>
                </div>
                <span class="fw-bold fs-5">HRMS</span>
            </div>
            <ul class="nav flex-column gap-2">
                <li class="nav-item">
                    <a class="nav-link active" href="#"><i class="fa-solid fa-table-columns me-2"></i>Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/hr_management/pages/employees.php"><i class="fa-solid fa-users me-2"></i>All Employees</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#"><i class="fa-solid fa-building me-2"></i>All Departments</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#"><i class="fa-solid fa-calendar-check me-2"></i>Attendance</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#"><i class="fa-solid fa-dollar-sign me-2"></i>Payroll</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#"><i class="fa-solid fa-briefcase me-2"></i>Jobs</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#"><i class="fa-solid fa-users me-2"></i>Candidates</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#"><i class="fa-solid fa-list me-2"></i>Leaves</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#"><i class="fa-solid fa-list me-2"></i>Holidays</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#"><i class="fa-solid fa-gear me-2"></i>Settings</a>
                </li>
            </ul>
        </div>
        <div class="d-flex gap-2 align-items-center">
            <button class="btn btn-primary btn-sm theme-toggle" id="lightBtn"><i class="fa-solid fa-sun"></i> Light</button>
            <button class="btn btn-light btn-sm theme-toggle" id="darkBtn"><i class="fa-solid fa-moon"></i> Dark</button>
        </div>
    </aside>
    
    <!-- Main Content -->
    <main class="flex-grow-1 bg-light p-4">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-bold mb-1">Hello Robert <span>👋🏻</span></h5>
                <span class="text-muted">Good Morning</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0"><i class="fa fa-search"></i></span>
                    <input type="text" class="form-control border-start-0" placeholder="Search">
                </div>
                <button class="btn btn-link position-relative p-0"><i class="fa-regular fa-bell fa-lg"></i></button>
                <div class="dropdown">
                    <div class="d-flex align-items-center bg-white rounded-pill px-2 py-1 shadow-sm" data-bs-toggle="dropdown" style="cursor: pointer;">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="profile" class="rounded-circle me-2" width="36" height="36">
                        <div class="me-3 ms-2" style="width: max-content;">
                            <div class="fw-bold small">Robert Allen</div>
                            <div class="text-muted small">HR Manager</div>
                        </div>
                        <i class="fa-solid fa-chevron-down text-muted"></i>
                    </div>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#"><i class="fa-solid fa-user me-2"></i>Profile</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fa-solid fa-cog me-2"></i>Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="logout.php"><i class="fa-solid fa-sign-out-alt me-2"></i>Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Main Row -->
        <div class="row g-3">
            <div class="col-lg-8">
                <!-- Stats Cards -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <div class="card card-stat h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="icon-box bg-primary bg-opacity-10 text-primary me-2">
                                        <i class="fa-solid fa-users"></i>
                                    </div>
                                    <span class="fw-bold">Total Employee</span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between"><span class="fs-3 fw-bold">560</span><span><i class="fa-solid fa-arrow-up text-success me-1"></i> 12%</span></div>
                                <div class="d-flex align-items-center small text-muted">
                                    
                                    <span class="ms-2">Update: July 16, 2023</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card card-stat h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="icon-box bg-purple bg-opacity-10 text-purple me-2">
                                        <i class="fa-solid fa-briefcase"></i>
                                    </div>
                                    <span class="fw-bold">Total Applicant</span>
                                </div>
                                <div class="fs-3 fw-bold">1050</div>
                                <div class="d-flex align-items-center small text-muted">
                                    <i class="fa-solid fa-arrow-up text-success me-1"></i> 5%
                                    <span class="ms-2">Update: July 14, 2023</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card card-stat h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="icon-box bg-info bg-opacity-10 text-info me-2">
                                        <i class="fa-solid fa-calendar-check"></i>
                                    </div>
                                    <span class="fw-bold">Today Attendance</span>
                                </div>
                                <div class="fs-3 fw-bold">470</div>
                                <div class="d-flex align-items-center small text-muted">
                                    <i class="fa-solid fa-arrow-down text-danger me-1"></i> 8%
                                    <span class="ms-2">Update: July 14, 2023</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card card-stat h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="icon-box bg-success bg-opacity-10 text-success me-2">
                                        <i class="fa-solid fa-file-lines"></i>
                                    </div>
                                    <span class="fw-bold">Total Projects</span>
                                </div>
                                <div class="fs-3 fw-bold">250</div>
                                <div class="d-flex align-items-center small text-muted">
                                    <i class="fa-solid fa-arrow-up text-success me-1"></i> 12%
                                    <span class="ms-2">Update: July 10, 2023</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="fw-bold">Attendance Overview</span>
                            <select class="form-select form-select-sm w-auto">
                                <option>Today</option>
                                <option>This Week</option>
                                <option>This Month</option>
                            </select>
                        </div>
                        <div class="chart-container">
                            <div class="chart-bars">
                                <div class="chart-bar-group">
                                    <div class="chart-bar-label">Mon</div>
                                    <div class="chart-bars-container">
                                        <div class="chart-bar present" style="height: 65%">
                                            <span class="chart-tooltip">Present: 65%</span>
                                        </div>
                                        <div class="chart-bar late" style="height: 30%">
                                            <span class="chart-tooltip">Late: 20%</span>
                                        </div>
                                        <div class="chart-bar absent" style="height: 15%">
                                            <span class="chart-tooltip">Absent: 15%</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="chart-bar-group">
                                    <div class="chart-bar-label">Tue</div>
                                    <div class="chart-bars-container">
                                        <div class="chart-bar present" style="height: 75%">
                                            <span class="chart-tooltip">Present: 75%</span>
                                        </div>
                                        <div class="chart-bar late" style="height: 15%">
                                            <span class="chart-tooltip">Late: 15%</span>
                                        </div>
                                        <div class="chart-bar absent" style="height: 10%">
                                            <span class="chart-tooltip">Absent: 10%</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="chart-bar-group">
                                    <div class="chart-bar-label">Wed</div>
                                    <div class="chart-bars-container">
                                        <div class="chart-bar present" style="height: 90%">
                                            <span class="chart-tooltip">Present: 90%</span>
                                        </div>
                                        <div class="chart-bar late" style="height: 5%">
                                            <span class="chart-tooltip">Late: 5%</span>
                                        </div>
                                        <div class="chart-bar absent" style="height: 5%">
                                            <span class="chart-tooltip">Absent: 5%</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="chart-bar-group">
                                    <div class="chart-bar-label">Thu</div>
                                    <div class="chart-bars-container">
                                        <div class="chart-bar present" style="height: 80%">
                                            <span class="chart-tooltip">Present: 80%</span>
                                        </div>
                                        <div class="chart-bar late" style="height: 12%">
                                            <span class="chart-tooltip">Late: 12%</span>
                                        </div>
                                        <div class="chart-bar absent" style="height: 8%">
                                            <span class="chart-tooltip">Absent: 8%</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="chart-bar-group">
                                    <div class="chart-bar-label">Fri</div>
                                    <div class="chart-bars-container">
                                        <div class="chart-bar present" style="height: 60%">
                                            <span class="chart-tooltip">Present: 60%</span>
                                        </div>
                                        <div class="chart-bar late" style="height: 20%">
                                            <span class="chart-tooltip">Late: 20%</span>
                                        </div>
                                        <div class="chart-bar absent" style="height: 20%">
                                            <span class="chart-tooltip">Absent: 20%</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="chart-bar-group">
                                    <div class="chart-bar-label">Sat</div>
                                    <div class="chart-bars-container">
                                        <div class="chart-bar present" style="height: 85%">
                                            <span class="chart-tooltip">Present: 85%</span>
                                        </div>
                                        <div class="chart-bar late" style="height: 10%">
                                            <span class="chart-tooltip">Late: 10%</span>
                                        </div>
                                        <div class="chart-bar absent" style="height: 5%">
                                            <span class="chart-tooltip">Absent: 5%</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="chart-bar-group">
                                    <div class="chart-bar-label">Sun</div>
                                    <div class="chart-bars-container">
                                        <div class="chart-bar present" style="height: 70%">
                                            <span class="chart-tooltip">Present: 70%</span>
                                        </div>
                                        <div class="chart-bar late" style="height: 20%">
                                            <span class="chart-tooltip">Late: 20%</span>
                                        </div>
                                        <div class="chart-bar absent" style="height: 10%">
                                            <span class="chart-tooltip">Absent: 10%</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="chart-legend">
                                <div class="legend-item">
                                    <div class="legend-color present"></div>
                                    <span>Present</span>
                                </div>
                                <div class="legend-item">
                                    <div class="legend-color late"></div>
                                    <span>Late</span>
                                </div>
                                <div class="legend-item">
                                    <div class="legend-color absent"></div>
                                    <span>Absent</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="fw-bold">Attendance Overview</span>
                            <a href="#" class="btn btn-outline-primary btn-sm">View All</a>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Employee Name</th>
                                        <th>Designation</th>
                                        <th>Type</th>
                                        <th>Check In Time</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="https://randomuser.me/api/portraits/women/1.jpg" class="rounded-circle me-2" width="32" height="32">
                                                <span>Leasie Watson</span>
                                            </div>
                                        </td>
                                        <td>Team Lead - Design</td>
                                        <td>Office</td>
                                        <td>09:27 AM</td>
                                        <td><span class="badge bg-success bg-opacity-10 text-success">On Time</span></td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="https://randomuser.me/api/portraits/women/2.jpg" class="rounded-circle me-2" width="32" height="32">
                                                <span>Darlene Robertson</span>
                                            </div>
                                        </td>
                                        <td>Web Designer</td>
                                        <td>Office</td>
                                        <td>10:15 AM</td>
                                        <td><span class="badge bg-danger bg-opacity-10 text-danger">Late</span></td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="https://randomuser.me/api/portraits/men/3.jpg" class="rounded-circle me-2" width="32" height="32">
                                                <span>Jacob Jones</span>
                                            </div>
                                        </td>
                                        <td>Medical Assistant</td>
                                        <td>Remote</td>
                                        <td>10:24 AM</td>
                                        <td><span class="badge bg-danger bg-opacity-10 text-danger">Late</span></td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="https://randomuser.me/api/portraits/women/4.jpg" class="rounded-circle me-2" width="32" height="32">
                                                <span>Kathryn Murphy</span>
                                            </div>
                                        </td>
                                        <td>Marketing Coordinator</td>
                                        <td>Office</td>
                                        <td>09:10 AM</td>
                                        <td><span class="badge bg-success bg-opacity-10 text-success">On Time</span></td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="https://randomuser.me/api/portraits/men/5.jpg" class="rounded-circle me-2" width="32" height="32">
                                                <span>Leslie Alexander</span>
                                            </div>
                                        </td>
                                        <td>Data Analyst</td>
                                        <td>Office</td>
                                        <td>09:15 AM</td>
                                        <td><span class="badge bg-success bg-opacity-10 text-success">On Time</span></td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="https://randomuser.me/api/portraits/men/6.jpg" class="rounded-circle me-2" width="32" height="32">
                                                <span>Ronald Richards</span>
                                            </div>
                                        </td>
                                        <td>Phyton Developer</td>
                                        <td>Remote</td>
                                        <td>09:29 AM</td>
                                        <td><span class="badge bg-success bg-opacity-10 text-success">On Time</span></td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="https://randomuser.me/api/portraits/women/7.jpg" class="rounded-circle me-2" width="32" height="32">
                                                <span>Jenny Wilson</span>
                                            </div>
                                        </td>
                                        <td>React JS Developer</td>
                                        <td>Remote</td>
                                        <td>11:30 AM</td>
                                        <td><span class="badge bg-danger bg-opacity-10 text-danger">Late</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="fw-bold">My Schedule</span>
                            <i class="fa-solid fa-calendar"></i>
                        </div>
                        <div class="mb-3">
                            <div class="calendar-box p-3 rounded">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <button class="btn btn-sm btn-light" id="prevMonth"><i class="fa-solid fa-chevron-left"></i></button>
                                    <span class="fw-bold" id="calendarTitle">August 2025</span>
                                    <button class="btn btn-sm btn-light" id="nextMonth"><i class="fa-solid fa-chevron-right"></i></button>
                                </div>
                                <div class="calendar-header mb-3">
                                    <div class="row text-center">
                                        <div class="col">SU</div>
                                        <div class="col">MO</div>
                                        <div class="col">TU</div>
                                        <div class="col">WE</div>
                                        <div class="col">TH</div>
                                        <div class="col">FR</div>
                                        <div class="col">SA</div>
                                    </div>
                                </div>
                                <div class="calendar-dates" id="calendarBody">
                                    <!-- Calendar will be generated by JavaScript -->
                                </div>
                            </div>
                        </div>
                        <div class="schedule-list">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="text-muted small" id="selectedDate">Today</div>
                                <i class="fa-solid fa-ellipsis-vertical text-muted"></i>
                            </div>
                            <div id="scheduleItems">
                                <div class="d-flex align-items-start mb-2 schedule-item">
                                    <span class="fw-bold me-2 small">09:30</span>
                                    <div class="flex-grow-1">
                                        <div class="fw-bold small">UI/UX Designer</div>
                                        <div class="text-muted small">Practical Task Review</div>
                                    </div>
                                </div>
                                <div class="d-flex align-items-start mb-2 schedule-item">
                                    <span class="fw-bold me-2 small">12:00</span>
                                    <div class="flex-grow-1">
                                        <div class="fw-bold small">Magento Developer</div>
                                        <div class="text-muted small">Resume Review</div>
                                    </div>
                                </div>
                                <div class="d-flex align-items-start mb-2 schedule-item">
                                    <span class="fw-bold me-2 small">01:30</span>
                                    <div class="flex-grow-1">
                                        <div class="fw-bold small">Sales Manager</div>
                                        <div class="text-muted small">Final HR Round</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/theme-manager.js"></script>
<script src="assets/js/dashboard.js"></script>
</body>
</html> 