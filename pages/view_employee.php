<?php
require_once '../auth.php';
requireAuth();
require_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

// دریافت ID کارمند از URL
$employee_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$employee_id) {
    header('Location: employees.php?error=invalid_id');
    exit;
}

// دریافت اطلاعات کارمند
try {
    $query = "SELECT * FROM employees WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindValue(':id', $employee_id, PDO::PARAM_INT);
    $stmt->execute();
    $employee = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$employee) {
        header('Location: employees.php?error=employee_not_found');
        exit;
    }
} catch (Exception $e) {
    header('Location: employees.php?error=database_error');
    exit;
}

// تعریف مسیرهای فایل‌ها
define('UPLOAD_DIR', dirname(__DIR__) . '/assets/');
define('IMAGES_DIR', UPLOAD_DIR . 'images/');
define('DOCS_DIR', UPLOAD_DIR . 'docs/');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=htmlspecialchars($employee['first_name'] . ' ' . $employee['last_name'])?> - HRMS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <link rel="stylesheet" href="../assets/css/dark-mode.css">
    <style>
        .card-view-employee {
            border-radius: 24px;
            box-shadow: 0 2px 8px 0 rgba(0,0,0,0.04);
            border: none;
            background: #fff;
        }
        .tab-nav {
            border-bottom: 2px solid #ede9fe;
            margin-bottom: 2rem;
        }
        .tab-nav .nav-link {
            color: #888;
            font-weight: 500;
            border: none;
            border-bottom: 2px solid transparent;
            border-radius: 0;
            padding: 12px 28px;
            background: none;
        }
        .card-view-employee .tab-nav .nav-link.active {
            color: #6c47ff !important;
            border-bottom: 2.5px solid #6c47ff !important;
            background: none;
        }
        .profile-section {
            background: transparent;
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
        }
        .profile-photo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #fff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .btn-edit-profile {
            background: #6c47ff;
            color: #fff;
            border-radius: 8px;
            font-weight: 500;
            padding: 8px 24px;
            border: none;
        }
        .btn-edit-profile:hover {
            background: #4f46e5;
            color: #fff;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 0;
            margin-bottom: 2rem;
            border: none;
        }
        .info-row:last-child {
            margin-bottom: 0;
        }
        .info-field {
            width: 48%;
            display: flex;
            flex-direction: column;
        }
        .info-label {
            font-weight: 400;
            color: #9ca3af;
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .info-value {
            color: #1f2937;
            font-weight: 600;
            font-size: 1rem;
            margin-bottom: 0.5rem;
            position: relative;
        }
        .info-value::after {
            content: '';
            position: absolute;
            bottom: -0.5rem;
            left: 0;
            width: 100%;
            height: 1px;
            background-color: #e5e7eb;
        }
        .document-item {
            background: #f8f9fb;
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .document-name {
            font-weight: 500;
            color: #1e293b;
        }
        .document-actions {
            display: flex;
            gap: 0.5rem;
        }
        .btn-view, .btn-download {
            background: none;
            border: none;
            color: #6c47ff;
            font-size: 1.1rem;
            padding: 0.5rem;
            border-radius: 6px;
            transition: background 0.2s;
        }
        .btn-view:hover, .btn-download:hover {
            background: #ede9fe;
            color: #4f46e5;
        }
        .sub-nav {
            background: transparent;
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 2rem;
        }
        .sub-nav .nav-link {
            color: #64748b;
            border: none;
            border-radius: 8px;
            padding: 0.75rem 1rem;
            margin-bottom: 0.5rem;
            text-align: left;
            transition: all 0.2s;
        }
        .sub-nav .nav-link.active {
            background: #6c47ff;
            color: #fff;
        }
        .sub-nav .nav-link:hover:not(.active) {
            background: #ede9fe;
            color: #6c47ff;
        }
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #64748b;
        }
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #cbd5e1;
        }
    </style>
</head>
<body class="light-mode">
<div class="d-flex min-vh-100">
    <?php include '../components/sidebar.php'; ?>
    <main class="flex-grow-1 bg-light p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-bold mb-1"><?=htmlspecialchars($employee['first_name'] . ' ' . $employee['last_name'])?></h5>
                <span class="text-muted">All Employee &gt; <?=htmlspecialchars($employee['first_name'] . ' ' . $employee['last_name'])?></span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0"><i class="fa fa-search"></i></span>
                    <input type="text" class="form-control border-start-0" placeholder="Search">
                </div>
                <button class="btn btn-link position-relative p-0"><i class="fa-regular fa-bell fa-lg"></i></button>
                <div class="d-flex align-items-center bg-white rounded-pill px-2 py-1 shadow-sm">
                    <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="profile" class="rounded-circle me-2" width="36" height="36">
                    <div class="me-3 ms-2" style="width: max-content;">
                        <div class="fw-bold small">Robert Allen</div>
                        <div class="text-muted small">HR Manager</div>
                    </div>
                    <i class="fa-solid fa-chevron-down text-muted"></i>
                </div>
            </div>
        </div>

        <div class="card card-view-employee">
            <div class="card-body">
                <!-- Employee Profile Header -->
                <div class="profile-section">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-center">
                            <img src="../assets/images/<?=isset($employee['photo']) && $employee['photo'] ? $employee['photo'] : 'Office.jpg'?>" 
                                 alt="Profile Photo" class="profile-photo">
                        </div>
                        <div class="col-md-8">
                            <h4 class="fw-bold mb-2"><?=htmlspecialchars($employee['first_name'] . ' ' . $employee['last_name'])?></h4>
                            <p class="mb-1">
                                <i class="fa fa-briefcase me-2 text-muted"></i>
                                <?=htmlspecialchars($employee['designation'] ?? 'Not specified')?>
                            </p>
                            <p class="mb-0">
                                <i class="fa fa-envelope me-2 text-muted"></i>
                                <?=htmlspecialchars($employee['email'] ?? 'Not specified')?>
                            </p>
                        </div>
                        <div class="col-md-2 text-end">
                            <a href="edit_employee.php?id=<?=htmlspecialchars($employee['id'])?>" class="btn btn-edit-profile">
                                <i class="fa fa-pen me-2"></i>Edit Profile
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Navigation Tabs -->
                <ul class="nav nav-tabs tab-nav mb-4" id="employeeTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="personal-tab" data-bs-toggle="tab" data-bs-target="#personal" type="button" role="tab">
                            <i class="fa fa-user me-2"></i> Personal Information
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="professional-tab" data-bs-toggle="tab" data-bs-target="#professional" type="button" role="tab">
                            <i class="fa fa-briefcase me-2"></i> Professional Information
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="documents-tab" data-bs-toggle="tab" data-bs-target="#documents" type="button" role="tab">
                            <i class="fa fa-file me-2"></i> Documents
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="account-tab" data-bs-toggle="tab" data-bs-target="#account" type="button" role="tab">
                            <i class="fa fa-lock me-2"></i> Account Access
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="employeeTabContent">
                    <!-- Personal Information Tab -->
                    <div class="tab-pane fade show active" id="personal" role="tabpanel">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="sub-nav">
                                    <div class="nav flex-column nav-pills">
                                        <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#profile-info">
                                            <i class="fa fa-user me-2"></i> Profile
                                        </button>
                                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#attendance-info">
                                            <i class="fa fa-calendar me-2"></i> Attendance
                                        </button>
                                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#projects-info">
                                            <i class="fa fa-project-diagram me-2"></i> Projects
                                        </button>
                                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#leave-info">
                                            <i class="fa fa-list me-2"></i> Leave
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-9">
                                <div class="tab-content">
                                    <div class="tab-pane fade show active" id="profile-info">
                                        <div class="card border-0 bg-light">
                                            <div class="card-body">
                                                <div class="info-row">
                                                    <div class="info-field">
                                                        <span class="info-label">First Name</span>
                                                        <span class="info-value"><?=htmlspecialchars($employee['first_name'] ?? 'Not specified')?></span>
                                                    </div>
                                                    <div class="info-field">
                                                        <span class="info-label">Last Name</span>
                                                        <span class="info-value"><?=htmlspecialchars($employee['last_name'] ?? 'Not specified')?></span>
                                                    </div>
                                                </div>
                                                <div class="info-row">
                                                    <div class="info-field">
                                                        <span class="info-label">Mobile Number</span>
                                                        <span class="info-value"><?=htmlspecialchars($employee['mobile'] ?? 'Not specified')?></span>
                                                    </div>
                                                    <div class="info-field">
                                                        <span class="info-label">Email Address</span>
                                                        <span class="info-value"><?=htmlspecialchars($employee['email'] ?? 'Not specified')?></span>
                                                    </div>
                                                </div>
                                                <div class="info-row">
                                                    <div class="info-field">
                                                        <span class="info-label">Date of Birth</span>
                                                        <span class="info-value"><?=isset($employee['dob']) && $employee['dob'] ? date('F j, Y', strtotime($employee['dob'])) : 'Not specified'?></span>
                                                    </div>
                                                    <div class="info-field">
                                                        <span class="info-label">Marital Status</span>
                                                        <span class="info-value"><?=htmlspecialchars($employee['marital_status'] ?? 'Not specified')?></span>
                                                    </div>
                                                </div>
                                                <div class="info-row">
                                                    <div class="info-field">
                                                        <span class="info-label">Gender</span>
                                                        <span class="info-value"><?=htmlspecialchars($employee['gender'] ?? 'Not specified')?></span>
                                                    </div>
                                                    <div class="info-field">
                                                        <span class="info-label">Nationality</span>
                                                        <span class="info-value"><?=htmlspecialchars($employee['nationality'] ?? 'Not specified')?></span>
                                                    </div>
                                                </div>
                                                <div class="info-row">
                                                    <div class="info-field">
                                                        <span class="info-label">Address</span>
                                                        <span class="info-value"><?=htmlspecialchars($employee['address'] ?? 'Not specified')?></span>
                                                    </div>
                                                    <div class="info-field">
                                                        <span class="info-label">City</span>
                                                        <span class="info-value"><?=htmlspecialchars($employee['city'] ?? 'Not specified')?></span>
                                                    </div>
                                                </div>
                                                <div class="info-row">
                                                    <div class="info-field">
                                                        <span class="info-label">State</span>
                                                        <span class="info-value"><?=htmlspecialchars($employee['state'] ?? 'Not specified')?></span>
                                                    </div>
                                                    <div class="info-field">
                                                        <span class="info-label">Zip Code</span>
                                                        <span class="info-value"><?=htmlspecialchars($employee['zip'] ?? 'Not specified')?></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                                                         <div class="tab-pane fade" id="attendance-info">
                                         <div class="card border-0 bg-light">
                                             <div class="card-body">
                                                 <div class="table-responsive">
                                                     <table class="table table-hover">
                                                         <thead>
                                                             <tr>
                                                                 <th>Date</th>
                                                                 <th>Check In</th>
                                                                 <th>Check Out</th>
                                                                 <th>Break</th>
                                                                 <th>Working Hours</th>
                                                                 <th>Status</th>
                                                             </tr>
                                                         </thead>
                                                         <tbody>
                                                             <tr>
                                                                 <td>July 01, 2023</td>
                                                                 <td>09:28 AM</td>
                                                                 <td>07:00 PM</td>
                                                                 <td>00:30 Min</td>
                                                                 <td>09:02 Hrs</td>
                                                                 <td><span class="badge bg-success">On Time</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>July 02, 2023</td>
                                                                 <td>09:20 AM</td>
                                                                 <td>07:00 PM</td>
                                                                 <td>00:20 Min</td>
                                                                 <td>09:20 Hrs</td>
                                                                 <td><span class="badge bg-success">On Time</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>July 03, 2023</td>
                                                                 <td>09:25 AM</td>
                                                                 <td>07:00 PM</td>
                                                                 <td>00:30 Min</td>
                                                                 <td>09:05 Hrs</td>
                                                                 <td><span class="badge bg-success">On Time</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>July 04, 2023</td>
                                                                 <td>09:45 AM</td>
                                                                 <td>07:00 PM</td>
                                                                 <td>00:40 Min</td>
                                                                 <td>08:35 Hrs</td>
                                                                 <td><span class="badge bg-warning">Late</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>July 05, 2023</td>
                                                                 <td>10:00 AM</td>
                                                                 <td>07:00 PM</td>
                                                                 <td>00:30 Min</td>
                                                                 <td>08:30 Hrs</td>
                                                                 <td><span class="badge bg-warning">Late</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>July 06, 2023</td>
                                                                 <td>09:28 AM</td>
                                                                 <td>07:00 PM</td>
                                                                 <td>00:30 Min</td>
                                                                 <td>09:02 Hrs</td>
                                                                 <td><span class="badge bg-success">On Time</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>July 07, 2023</td>
                                                                 <td>09:30 AM</td>
                                                                 <td>07:00 PM</td>
                                                                 <td>00:15 Min</td>
                                                                 <td>09:15 Hrs</td>
                                                                 <td><span class="badge bg-success">On Time</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>July 08, 2023</td>
                                                                 <td>09:52 AM</td>
                                                                 <td>07:00 PM</td>
                                                                 <td>00:45 Min</td>
                                                                 <td>08:23 Hrs</td>
                                                                 <td><span class="badge bg-warning">Late</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>July 09, 2023</td>
                                                                 <td>09:10 AM</td>
                                                                 <td>07:00 PM</td>
                                                                 <td>00:30 Min</td>
                                                                 <td>09:02 Hrs</td>
                                                                 <td><span class="badge bg-success">On Time</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>July 10, 2023</td>
                                                                 <td>09:48 AM</td>
                                                                 <td>07:00 PM</td>
                                                                 <td>00:42 Min</td>
                                                                 <td>08:30 Hrs</td>
                                                                 <td><span class="badge bg-warning">Late</span></td>
                                                             </tr>
                                                         </tbody>
                                                     </table>
                                                 </div>
                                             </div>
                                         </div>
                                     </div>
                                                                         <div class="tab-pane fade" id="projects-info">
                                         <div class="card border-0 bg-light">
                                             <div class="card-body">
                                                 <div class="table-responsive">
                                                     <table class="table table-hover">
                                                         <thead>
                                                             <tr>
                                                                 <th>Sr. No.</th>
                                                                 <th>Project Name</th>
                                                                 <th>Start Date</th>
                                                                 <th>Finish Date</th>
                                                                 <th>Status</th>
                                                             </tr>
                                                         </thead>
                                                         <tbody>
                                                             <tr>
                                                                 <td>1</td>
                                                                 <td>Amongus - Discovery Phase</td>
                                                                 <td>Feb 01, 2023</td>
                                                                 <td>Mar 05, 2023</td>
                                                                 <td><span class="badge bg-success">Completed</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>2</td>
                                                                 <td>Wildcare - Development Project</td>
                                                                 <td>Feb 12, 2023</td>
                                                                 <td>April 20, 2023</td>
                                                                 <td><span class="badge bg-success">Completed</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>3</td>
                                                                 <td>Hingutsan Web Development</td>
                                                                 <td>April 05, 2023</td>
                                                                 <td>October 05, 2023</td>
                                                                 <td><span class="badge bg-warning">In Process</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>4</td>
                                                                 <td>Montilisy Ecommerce Platform</td>
                                                                 <td>May 12, 2023</td>
                                                                 <td>August 12, 2023</td>
                                                                 <td><span class="badge bg-warning">In Process</span></td>
                                                             </tr>
                                                         </tbody>
                                                     </table>
                                                 </div>
                                             </div>
                                         </div>
                                     </div>
                                                                         <div class="tab-pane fade" id="leave-info">
                                         <div class="card border-0 bg-light">
                                             <div class="card-body">
                                                 <div class="table-responsive">
                                                     <table class="table table-hover">
                                                         <thead>
                                                             <tr>
                                                                 <th>Date</th>
                                                                 <th>Duration</th>
                                                                 <th>Days</th>
                                                                 <th>Reporting Manager</th>
                                                                 <th>Status</th>
                                                             </tr>
                                                         </thead>
                                                         <tbody>
                                                             <tr>
                                                                 <td>July 01, 2023</td>
                                                                 <td>July 05 - July 08</td>
                                                                 <td>3 Days</td>
                                                                 <td>Mark Willians</td>
                                                                 <td><span class="badge bg-warning">Pending</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>Apr 05, 2023</td>
                                                                 <td>Apr 06 - Apr 10</td>
                                                                 <td>4 Days</td>
                                                                 <td>Mark Willians</td>
                                                                 <td><span class="badge bg-success">Approved</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>Mar 12, 2023</td>
                                                                 <td>Mar 14 - Mar 16</td>
                                                                 <td>2 Days</td>
                                                                 <td>Mark Willians</td>
                                                                 <td><span class="badge bg-success">Approved</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>Feb 01, 2023</td>
                                                                 <td>Feb 02 - Feb 10</td>
                                                                 <td>8 Days</td>
                                                                 <td>Mark Willians</td>
                                                                 <td><span class="badge bg-success">Approved</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>Jan 01, 2023</td>
                                                                 <td>Jan 16 - Jan 19</td>
                                                                 <td>3 Days</td>
                                                                 <td>Mark Willians</td>
                                                                 <td><span class="badge bg-danger">Reject</span></td>
                                                             </tr>
                                                         </tbody>
                                                     </table>
                                                 </div>
                                             </div>
                                         </div>
                                     </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Professional Information Tab -->
                    <div class="tab-pane fade" id="professional" role="tabpanel">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="sub-nav">
                                    <div class="nav flex-column nav-pills">
                                        <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#profile-info-prof">
                                            <i class="fa fa-user me-2"></i> Profile
                                        </button>
                                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#attendance-info-prof">
                                            <i class="fa fa-calendar me-2"></i> Attendance
                                        </button>
                                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#projects-info-prof">
                                            <i class="fa fa-project-diagram me-2"></i> Projects
                                        </button>
                                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#leave-info-prof">
                                            <i class="fa fa-list me-2"></i> Leave
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-9">
                                <div class="tab-content">
                                    <div class="tab-pane fade show active" id="profile-info-prof">
                                        <div class="card border-0 bg-light">
                                            <div class="card-body">
                                                <div class="info-row">
                                                    <div class="info-field">
                                                        <span class="info-label">Employee ID</span>
                                                        <span class="info-value"><?=htmlspecialchars($employee['employee_code'] ?? $employee['id'])?></span>
                                                    </div>
                                                    <div class="info-field">
                                                        <span class="info-label">User Name</span>
                                                        <span class="info-value"><?=htmlspecialchars($employee['username'] ?? 'Not specified')?></span>
                                                    </div>
                                                </div>
                                                <div class="info-row">
                                                    <div class="info-field">
                                                        <span class="info-label">Employee Type</span>
                                                        <span class="info-value"><?=htmlspecialchars($employee['employee_type'] ?? 'Office')?></span>
                                                    </div>
                                                    <div class="info-field">
                                                        <span class="info-label">Email Address</span>
                                                        <span class="info-value"><?=htmlspecialchars($employee['email_prof'] ?? $employee['email'] ?? 'Not specified')?></span>
                                                    </div>
                                                </div>
                                                <div class="info-row">
                                                    <div class="info-field">
                                                        <span class="info-label">Department</span>
                                                        <span class="info-value"><?=htmlspecialchars($employee['department'] ?? 'Not specified')?></span>
                                                    </div>
                                                    <div class="info-field">
                                                        <span class="info-label">Designation</span>
                                                        <span class="info-value"><?=htmlspecialchars($employee['designation'] ?? 'Not specified')?></span>
                                                    </div>
                                                </div>
                                                <div class="info-row">
                                                    <div class="info-field">
                                                        <span class="info-label">Working Days</span>
                                                        <span class="info-value"><?=htmlspecialchars($employee['working_days'] ?? 'Not specified')?></span>
                                                    </div>
                                                    <div class="info-field">
                                                        <span class="info-label">Joining Date</span>
                                                        <span class="info-value"><?=isset($employee['joining_date']) && $employee['joining_date'] ? date('F j, Y', strtotime($employee['joining_date'])) : 'Not specified'?></span>
                                                    </div>
                                                </div>
                                                <div class="info-row">
                                                    <div class="info-field w-100">
                                                        <span class="info-label">Office Location</span>
                                                        <span class="info-value"><?=htmlspecialchars($employee['office_location'] ?? 'Not specified')?></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                                                         <div class="tab-pane fade" id="attendance-info-prof">
                                         <div class="card border-0 bg-light">
                                             <div class="card-body">
                                                 <div class="table-responsive">
                                                     <table class="table table-hover">
                                                         <thead>
                                                             <tr>
                                                                 <th>Date</th>
                                                                 <th>Check In</th>
                                                                 <th>Check Out</th>
                                                                 <th>Break</th>
                                                                 <th>Working Hours</th>
                                                                 <th>Status</th>
                                                             </tr>
                                                         </thead>
                                                         <tbody>
                                                             <tr>
                                                                 <td>July 01, 2023</td>
                                                                 <td>09:28 AM</td>
                                                                 <td>07:00 PM</td>
                                                                 <td>00:30 Min</td>
                                                                 <td>09:02 Hrs</td>
                                                                 <td><span class="badge bg-success">On Time</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>July 02, 2023</td>
                                                                 <td>09:20 AM</td>
                                                                 <td>07:00 PM</td>
                                                                 <td>00:20 Min</td>
                                                                 <td>09:20 Hrs</td>
                                                                 <td><span class="badge bg-success">On Time</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>July 03, 2023</td>
                                                                 <td>09:25 AM</td>
                                                                 <td>07:00 PM</td>
                                                                 <td>00:30 Min</td>
                                                                 <td>09:05 Hrs</td>
                                                                 <td><span class="badge bg-success">On Time</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>July 04, 2023</td>
                                                                 <td>09:45 AM</td>
                                                                 <td>07:00 PM</td>
                                                                 <td>00:40 Min</td>
                                                                 <td>08:35 Hrs</td>
                                                                 <td><span class="badge bg-warning">Late</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>July 05, 2023</td>
                                                                 <td>10:00 AM</td>
                                                                 <td>07:00 PM</td>
                                                                 <td>00:30 Min</td>
                                                                 <td>08:30 Hrs</td>
                                                                 <td><span class="badge bg-warning">Late</span></td>
                                                             </tr>
                                                         </tbody>
                                                     </table>
                                                 </div>
                                             </div>
                                         </div>
                                     </div>
                                                                         <div class="tab-pane fade" id="projects-info-prof">
                                         <div class="card border-0 bg-light">
                                             <div class="card-body">
                                                 <div class="table-responsive">
                                                     <table class="table table-hover">
                                                         <thead>
                                                             <tr>
                                                                 <th>Sr. No.</th>
                                                                 <th>Project Name</th>
                                                                 <th>Start Date</th>
                                                                 <th>Finish Date</th>
                                                                 <th>Status</th>
                                                             </tr>
                                                         </thead>
                                                         <tbody>
                                                             <tr>
                                                                 <td>1</td>
                                                                 <td>Amongus - Discovery Phase</td>
                                                                 <td>Feb 01, 2023</td>
                                                                 <td>Mar 05, 2023</td>
                                                                 <td><span class="badge bg-success">Completed</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>2</td>
                                                                 <td>Wildcare - Development Project</td>
                                                                 <td>Feb 12, 2023</td>
                                                                 <td>April 20, 2023</td>
                                                                 <td><span class="badge bg-success">Completed</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>3</td>
                                                                 <td>Hingutsan Web Development</td>
                                                                 <td>April 05, 2023</td>
                                                                 <td>October 05, 2023</td>
                                                                 <td><span class="badge bg-warning">In Process</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>4</td>
                                                                 <td>Montilisy Ecommerce Platform</td>
                                                                 <td>May 12, 2023</td>
                                                                 <td>August 12, 2023</td>
                                                                 <td><span class="badge bg-warning">In Process</span></td>
                                                             </tr>
                                                         </tbody>
                                                     </table>
                                                 </div>
                                             </div>
                                         </div>
                                     </div>
                                                                         <div class="tab-pane fade" id="leave-info-prof">
                                         <div class="card border-0 bg-light">
                                             <div class="card-body">
                                                 <div class="table-responsive">
                                                     <table class="table table-hover">
                                                         <thead>
                                                             <tr>
                                                                 <th>Date</th>
                                                                 <th>Duration</th>
                                                                 <th>Days</th>
                                                                 <th>Reporting Manager</th>
                                                                 <th>Status</th>
                                                             </tr>
                                                         </thead>
                                                         <tbody>
                                                             <tr>
                                                                 <td>July 01, 2023</td>
                                                                 <td>July 05 - July 08</td>
                                                                 <td>3 Days</td>
                                                                 <td>Mark Willians</td>
                                                                 <td><span class="badge bg-warning">Pending</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>Apr 05, 2023</td>
                                                                 <td>Apr 06 - Apr 10</td>
                                                                 <td>4 Days</td>
                                                                 <td>Mark Willians</td>
                                                                 <td><span class="badge bg-success">Approved</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>Mar 12, 2023</td>
                                                                 <td>Mar 14 - Mar 16</td>
                                                                 <td>2 Days</td>
                                                                 <td>Mark Willians</td>
                                                                 <td><span class="badge bg-success">Approved</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>Feb 01, 2023</td>
                                                                 <td>Feb 02 - Feb 10</td>
                                                                 <td>8 Days</td>
                                                                 <td>Mark Willians</td>
                                                                 <td><span class="badge bg-success">Approved</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>Jan 01, 2023</td>
                                                                 <td>Jan 16 - Jan 19</td>
                                                                 <td>3 Days</td>
                                                                 <td>Mark Willians</td>
                                                                 <td><span class="badge bg-danger">Reject</span></td>
                                                             </tr>
                                                         </tbody>
                                                     </table>
                                                 </div>
                                             </div>
                                         </div>
                                     </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Documents Tab -->
                    <div class="tab-pane fade" id="documents" role="tabpanel">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="sub-nav">
                                    <div class="nav flex-column nav-pills">
                                        <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#profile-info-doc">
                                            <i class="fa fa-user me-2"></i> Profile
                                        </button>
                                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#attendance-info-doc">
                                            <i class="fa fa-calendar me-2"></i> Attendance
                                        </button>
                                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#projects-info-doc">
                                            <i class="fa fa-project-diagram me-2"></i> Projects
                                        </button>
                                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#leave-info-doc">
                                            <i class="fa fa-list me-2"></i> Leave
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-9">
                                <div class="tab-content">
                                    <div class="tab-pane fade show active" id="profile-info-doc">
                                        <div class="row">
                                            <?php
                                            $documents = [
                                                'appointment_letter' => 'Appointment Letter',
                                                'salary_letter' => 'Salary Slip',
                                                'reliving_letter' => 'Reliving Letter',
                                                'experience_letter' => 'Experience Letter'
                                            ];
                                            $hasDocuments = false;
                                            ?>
                                            
                                            <?php foreach ($documents as $field => $title): ?>
                                                <?php if (!empty($employee[$field])): ?>
                                                    <?php $hasDocuments = true; ?>
                                                    <div class="col-md-6 mb-3">
                                                        <div class="document-item">
                                                            <div class="document-name">
                                                                <i class="fa fa-file-pdf me-2 text-danger"></i>
                                                                <?=htmlspecialchars($title)?>.pdf
                                                            </div>
                                                            <div class="document-actions">
                                                                <a href="../assets/docs/<?=htmlspecialchars($employee[$field])?>" target="_blank" class="btn-view" title="View">
                                                                    <i class="fa fa-eye"></i>
                                                                </a>
                                                                <a href="../assets/docs/<?=htmlspecialchars($employee[$field])?>" download class="btn-download" title="Download">
                                                                    <i class="fa fa-download"></i>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                            
                                            <?php if (!$hasDocuments): ?>
                                                <div class="col-12">
                                                    <div class="empty-state">
                                                        <i class="fa fa-file"></i>
                                                        <h5>No Documents Available</h5>
                                                        <p>No documents have been uploaded for this employee.</p>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                                                         <div class="tab-pane fade" id="attendance-info-doc">
                                         <div class="card border-0 bg-light">
                                             <div class="card-body">
                                                 <div class="table-responsive">
                                                     <table class="table table-hover">
                                                         <thead>
                                                             <tr>
                                                                 <th>Date</th>
                                                                 <th>Check In</th>
                                                                 <th>Check Out</th>
                                                                 <th>Break</th>
                                                                 <th>Working Hours</th>
                                                                 <th>Status</th>
                                                             </tr>
                                                         </thead>
                                                         <tbody>
                                                             <tr>
                                                                 <td>July 01, 2023</td>
                                                                 <td>09:28 AM</td>
                                                                 <td>07:00 PM</td>
                                                                 <td>00:30 Min</td>
                                                                 <td>09:02 Hrs</td>
                                                                 <td><span class="badge bg-success">On Time</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>July 02, 2023</td>
                                                                 <td>09:20 AM</td>
                                                                 <td>07:00 PM</td>
                                                                 <td>00:20 Min</td>
                                                                 <td>09:20 Hrs</td>
                                                                 <td><span class="badge bg-success">On Time</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>July 03, 2023</td>
                                                                 <td>09:25 AM</td>
                                                                 <td>07:00 PM</td>
                                                                 <td>00:30 Min</td>
                                                                 <td>09:05 Hrs</td>
                                                                 <td><span class="badge bg-success">On Time</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>July 04, 2023</td>
                                                                 <td>09:45 AM</td>
                                                                 <td>07:00 PM</td>
                                                                 <td>00:40 Min</td>
                                                                 <td>08:35 Hrs</td>
                                                                 <td><span class="badge bg-warning">Late</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>July 05, 2023</td>
                                                                 <td>10:00 AM</td>
                                                                 <td>07:00 PM</td>
                                                                 <td>00:30 Min</td>
                                                                 <td>08:30 Hrs</td>
                                                                 <td><span class="badge bg-warning">Late</span></td>
                                                             </tr>
                                                         </tbody>
                                                     </table>
                                                 </div>
                                             </div>
                                         </div>
                                     </div>
                                                                         <div class="tab-pane fade" id="projects-info-doc">
                                         <div class="card border-0 bg-light">
                                             <div class="card-body">
                                                 <div class="table-responsive">
                                                     <table class="table table-hover">
                                                         <thead>
                                                             <tr>
                                                                 <th>Sr. No.</th>
                                                                 <th>Project Name</th>
                                                                 <th>Start Date</th>
                                                                 <th>Finish Date</th>
                                                                 <th>Status</th>
                                                             </tr>
                                                         </thead>
                                                         <tbody>
                                                             <tr>
                                                                 <td>1</td>
                                                                 <td>Amongus - Discovery Phase</td>
                                                                 <td>Feb 01, 2023</td>
                                                                 <td>Mar 05, 2023</td>
                                                                 <td><span class="badge bg-success">Completed</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>2</td>
                                                                 <td>Wildcare - Development Project</td>
                                                                 <td>Feb 12, 2023</td>
                                                                 <td>April 20, 2023</td>
                                                                 <td><span class="badge bg-success">Completed</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>3</td>
                                                                 <td>Hingutsan Web Development</td>
                                                                 <td>April 05, 2023</td>
                                                                 <td>October 05, 2023</td>
                                                                 <td><span class="badge bg-warning">In Process</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>4</td>
                                                                 <td>Montilisy Ecommerce Platform</td>
                                                                 <td>May 12, 2023</td>
                                                                 <td>August 12, 2023</td>
                                                                 <td><span class="badge bg-warning">In Process</span></td>
                                                             </tr>
                                                         </tbody>
                                                     </table>
                                                 </div>
                                             </div>
                                         </div>
                                     </div>
                                                                         <div class="tab-pane fade" id="leave-info-doc">
                                         <div class="card border-0 bg-light">
                                             <div class="card-body">
                                                 <div class="table-responsive">
                                                     <table class="table table-hover">
                                                         <thead>
                                                             <tr>
                                                                 <th>Date</th>
                                                                 <th>Duration</th>
                                                                 <th>Days</th>
                                                                 <th>Reporting Manager</th>
                                                                 <th>Status</th>
                                                             </tr>
                                                         </thead>
                                                         <tbody>
                                                             <tr>
                                                                 <td>July 01, 2023</td>
                                                                 <td>July 05 - July 08</td>
                                                                 <td>3 Days</td>
                                                                 <td>Mark Willians</td>
                                                                 <td><span class="badge bg-warning">Pending</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>Apr 05, 2023</td>
                                                                 <td>Apr 06 - Apr 10</td>
                                                                 <td>4 Days</td>
                                                                 <td>Mark Willians</td>
                                                                 <td><span class="badge bg-success">Approved</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>Mar 12, 2023</td>
                                                                 <td>Mar 14 - Mar 16</td>
                                                                 <td>2 Days</td>
                                                                 <td>Mark Willians</td>
                                                                 <td><span class="badge bg-success">Approved</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>Feb 01, 2023</td>
                                                                 <td>Feb 02 - Feb 10</td>
                                                                 <td>8 Days</td>
                                                                 <td>Mark Willians</td>
                                                                 <td><span class="badge bg-success">Approved</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>Jan 01, 2023</td>
                                                                 <td>Jan 16 - Jan 19</td>
                                                                 <td>3 Days</td>
                                                                 <td>Mark Willians</td>
                                                                 <td><span class="badge bg-danger">Reject</span></td>
                                                             </tr>
                                                         </tbody>
                                                     </table>
                                                 </div>
                                             </div>
                                         </div>
                                     </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Account Access Tab -->
                    <div class="tab-pane fade" id="account" role="tabpanel">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="sub-nav">
                                    <div class="nav flex-column nav-pills">
                                        <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#profile-info-acc">
                                            <i class="fa fa-user me-2"></i> Profile
                                        </button>
                                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#attendance-info-acc">
                                            <i class="fa fa-calendar me-2"></i> Attendance
                                        </button>
                                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#projects-info-acc">
                                            <i class="fa fa-project-diagram me-2"></i> Projects
                                        </button>
                                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#leave-info-acc">
                                            <i class="fa fa-list me-2"></i> Leave
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-9">
                                <div class="tab-content">
                                    <div class="tab-pane fade show active" id="profile-info-acc">
                                        <div class="card border-0 bg-light">
                                            <div class="card-body">
                                                <div class="info-row">
                                                    <div class="info-field">
                                                        <span class="info-label">Email Address</span>
                                                        <span class="info-value"><?=htmlspecialchars($employee['email_access'] ?? $employee['email'] ?? 'Not specified')?></span>
                                                    </div>
                                                    <div class="info-field">
                                                        <span class="info-label">Slack ID</span>
                                                        <span class="info-value"><?=htmlspecialchars($employee['slack_id'] ?? 'Not specified')?></span>
                                                    </div>
                                                </div>
                                                <div class="info-row">
                                                    <div class="info-field">
                                                        <span class="info-label">Skype ID</span>
                                                        <span class="info-value"><?=htmlspecialchars($employee['skype_id'] ?? 'Not specified')?></span>
                                                    </div>
                                                    <div class="info-field">
                                                        <span class="info-label">Github ID</span>
                                                        <span class="info-value"><?=htmlspecialchars($employee['github_id'] ?? 'Not specified')?></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                                                         <div class="tab-pane fade" id="attendance-info-acc">
                                         <div class="card border-0 bg-light">
                                             <div class="card-body">
                                                 <div class="table-responsive">
                                                     <table class="table table-hover">
                                                         <thead>
                                                             <tr>
                                                                 <th>Date</th>
                                                                 <th>Check In</th>
                                                                 <th>Check Out</th>
                                                                 <th>Break</th>
                                                                 <th>Working Hours</th>
                                                                 <th>Status</th>
                                                             </tr>
                                                         </thead>
                                                         <tbody>
                                                             <tr>
                                                                 <td>July 01, 2023</td>
                                                                 <td>09:28 AM</td>
                                                                 <td>07:00 PM</td>
                                                                 <td>00:30 Min</td>
                                                                 <td>09:02 Hrs</td>
                                                                 <td><span class="badge bg-success">On Time</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>July 02, 2023</td>
                                                                 <td>09:20 AM</td>
                                                                 <td>07:00 PM</td>
                                                                 <td>00:20 Min</td>
                                                                 <td>09:20 Hrs</td>
                                                                 <td><span class="badge bg-success">On Time</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>July 03, 2023</td>
                                                                 <td>09:25 AM</td>
                                                                 <td>07:00 PM</td>
                                                                 <td>00:30 Min</td>
                                                                 <td>09:05 Hrs</td>
                                                                 <td><span class="badge bg-success">On Time</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>July 04, 2023</td>
                                                                 <td>09:45 AM</td>
                                                                 <td>07:00 PM</td>
                                                                 <td>00:40 Min</td>
                                                                 <td>08:35 Hrs</td>
                                                                 <td><span class="badge bg-warning">Late</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>July 05, 2023</td>
                                                                 <td>10:00 AM</td>
                                                                 <td>07:00 PM</td>
                                                                 <td>00:30 Min</td>
                                                                 <td>08:30 Hrs</td>
                                                                 <td><span class="badge bg-warning">Late</span></td>
                                                             </tr>
                                                         </tbody>
                                                     </table>
                                                 </div>
                                             </div>
                                         </div>
                                     </div>
                                                                         <div class="tab-pane fade" id="projects-info-acc">
                                         <div class="card border-0 bg-light">
                                             <div class="card-body">
                                                 <div class="table-responsive">
                                                     <table class="table table-hover">
                                                         <thead>
                                                             <tr>
                                                                 <th>Sr. No.</th>
                                                                 <th>Project Name</th>
                                                                 <th>Start Date</th>
                                                                 <th>Finish Date</th>
                                                                 <th>Status</th>
                                                             </tr>
                                                         </thead>
                                                         <tbody>
                                                             <tr>
                                                                 <td>1</td>
                                                                 <td>Amongus - Discovery Phase</td>
                                                                 <td>Feb 01, 2023</td>
                                                                 <td>Mar 05, 2023</td>
                                                                 <td><span class="badge bg-success">Completed</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>2</td>
                                                                 <td>Wildcare - Development Project</td>
                                                                 <td>Feb 12, 2023</td>
                                                                 <td>April 20, 2023</td>
                                                                 <td><span class="badge bg-success">Completed</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>3</td>
                                                                 <td>Hingutsan Web Development</td>
                                                                 <td>April 05, 2023</td>
                                                                 <td>October 05, 2023</td>
                                                                 <td><span class="badge bg-warning">In Process</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>4</td>
                                                                 <td>Montilisy Ecommerce Platform</td>
                                                                 <td>May 12, 2023</td>
                                                                 <td>August 12, 2023</td>
                                                                 <td><span class="badge bg-warning">In Process</span></td>
                                                             </tr>
                                                         </tbody>
                                                     </table>
                                                 </div>
                                             </div>
                                         </div>
                                     </div>
                                                                         <div class="tab-pane fade" id="leave-info-acc">
                                         <div class="card border-0 bg-light">
                                             <div class="card-body">
                                                 <div class="table-responsive">
                                                     <table class="table table-hover">
                                                         <thead>
                                                             <tr>
                                                                 <th>Date</th>
                                                                 <th>Duration</th>
                                                                 <th>Days</th>
                                                                 <th>Reporting Manager</th>
                                                                 <th>Status</th>
                                                             </tr>
                                                         </thead>
                                                         <tbody>
                                                             <tr>
                                                                 <td>July 01, 2023</td>
                                                                 <td>July 05 - July 08</td>
                                                                 <td>3 Days</td>
                                                                 <td>Mark Willians</td>
                                                                 <td><span class="badge bg-warning">Pending</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>Apr 05, 2023</td>
                                                                 <td>Apr 06 - Apr 10</td>
                                                                 <td>4 Days</td>
                                                                 <td>Mark Willians</td>
                                                                 <td><span class="badge bg-success">Approved</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>Mar 12, 2023</td>
                                                                 <td>Mar 14 - Mar 16</td>
                                                                 <td>2 Days</td>
                                                                 <td>Mark Willians</td>
                                                                 <td><span class="badge bg-success">Approved</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>Feb 01, 2023</td>
                                                                 <td>Feb 02 - Feb 10</td>
                                                                 <td>8 Days</td>
                                                                 <td>Mark Willians</td>
                                                                 <td><span class="badge bg-success">Approved</span></td>
                                                             </tr>
                                                             <tr>
                                                                 <td>Jan 01, 2023</td>
                                                                 <td>Jan 16 - Jan 19</td>
                                                                 <td>3 Days</td>
                                                                 <td>Mark Willians</td>
                                                                 <td><span class="badge bg-danger">Reject</span></td>
                                                             </tr>
                                                         </tbody>
                                                     </table>
                                                 </div>
                                             </div>
                                         </div>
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
<script src="../assets/js/theme-manager.js"></script>

</body>
</html> 