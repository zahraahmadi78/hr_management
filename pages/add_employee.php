<?php
require_once '../auth.php';
requireAuth();
require_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

// تعریف مسیرهای آپلود
define('UPLOAD_DIR', dirname(__DIR__) . '/assets/');
define('IMAGES_DIR', UPLOAD_DIR . 'images/');
define('DOCS_DIR', UPLOAD_DIR . 'docs/');

// اطمینان از وجود پوشه‌ها
if (!file_exists(IMAGES_DIR)) {
    mkdir(IMAGES_DIR, 0777, true);
}
if (!file_exists(DOCS_DIR)) {
    mkdir(DOCS_DIR, 0777, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    
    try {
        // ذخیره نهایی در جدول employees
        $query = "INSERT INTO employees (
            first_name, last_name, mobile, email, dob, marital_status, gender, nationality, 
            address, city, state, zip, photo, employee_code, username, employee_type, email_prof, 
            department, designation, working_days, joining_date, office_location, appointment_letter, 
            salary_letter, reliving_letter, experience_letter, email_access, slack_id, skype_id, github_id, status
        ) VALUES (
            :first_name, :last_name, :mobile, :email, :dob, :marital_status, :gender, :nationality,
            :address, :city, :state, :zip, :photo, :employee_code, :username, :employee_type, :email_prof,
            :department, :designation, :working_days, :joining_date, :office_location, :appointment_letter,
            :salary_letter, :reliving_letter, :experience_letter, :email_access, :slack_id, :skype_id, :github_id, 'active'
        )";
        $stmt = $db->prepare($query);
        
        // Personal Information
        $stmt->bindValue(':first_name', trim($_POST['first_name'] ?? ''));
        $stmt->bindValue(':last_name', trim($_POST['last_name'] ?? ''));
        $stmt->bindValue(':mobile', trim($_POST['mobile'] ?? ''));
        $stmt->bindValue(':email', trim($_POST['email'] ?? ''));
        $stmt->bindValue(':dob', trim($_POST['dob'] ?? null));
        $stmt->bindValue(':marital_status', trim($_POST['marital_status'] ?? ''));
        $stmt->bindValue(':gender', trim($_POST['gender'] ?? ''));
        $stmt->bindValue(':nationality', trim($_POST['nationality'] ?? ''));
        $stmt->bindValue(':address', trim($_POST['address'] ?? ''));
        $stmt->bindValue(':city', trim($_POST['city'] ?? ''));
        $stmt->bindValue(':state', trim($_POST['state'] ?? ''));
        $stmt->bindValue(':zip', trim($_POST['zip'] ?? ''));
        
        // Professional Information
        $stmt->bindValue(':employee_code', trim($_POST['employee_id'] ?? ''));
        $stmt->bindValue(':username', trim($_POST['username'] ?? ''));
        $stmt->bindValue(':employee_type', trim($_POST['employee_type'] ?? ''));
        $stmt->bindValue(':email_prof', trim($_POST['email_prof'] ?? ''));
        $stmt->bindValue(':department', trim($_POST['department'] ?? ''));
        $stmt->bindValue(':designation', trim($_POST['designation'] ?? ''));
        $stmt->bindValue(':working_days', trim($_POST['working_days'] ?? ''));
        $stmt->bindValue(':joining_date', trim($_POST['joining_date'] ?? null));
        $stmt->bindValue(':office_location', trim($_POST['office_location'] ?? ''));
        
        // Account Access
        $stmt->bindValue(':email_access', trim($_POST['email_access'] ?? ''));
        $stmt->bindValue(':slack_id', trim($_POST['slack'] ?? ''));
        $stmt->bindValue(':skype_id', trim($_POST['skype'] ?? ''));
        $stmt->bindValue(':github_id', trim($_POST['github'] ?? ''));
        
        // Upload Photo
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
            $photo = uniqid('emp_') . '.' . $ext;
            move_uploaded_file($_FILES['photo']['tmp_name'], IMAGES_DIR . $photo);
            $stmt->bindValue(':photo', $photo);
        } else {
            $stmt->bindValue(':photo', '');
        }
        
        // Upload Documents
        $docs = ['appointment', 'salary', 'reliving', 'experience'];
        foreach($docs as $doc) {
            if (isset($_FILES[$doc]) && $_FILES[$doc]['error'] === UPLOAD_ERR_OK) {
                $ext = pathinfo($_FILES[$doc]['name'], PATHINFO_EXTENSION);
                $fname = uniqid($doc.'_') . '.' . $ext;
                move_uploaded_file($_FILES[$doc]['tmp_name'], DOCS_DIR . $fname);
                $stmt->bindValue(':' . $doc . '_letter', $fname);
            } else {
                $stmt->bindValue(':' . $doc . '_letter', '');
            }
        }
        
        $stmt->execute();
        echo json_encode(['success' => true, 'message' => 'کارمند با موفقیت اضافه شد']);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'خطا در ثبت اطلاعات: ' . $e->getMessage()]);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Employee - HRMS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <link rel="stylesheet" href="../assets/css/dark-mode.css">
    <style>
        .card-add-employee {border-radius: 24px;box-shadow: 0 2px 8px 0 rgba(0,0,0,0.04);border: none;background: #fff;}
        .tab-nav {border-bottom: 2px solid #ede9fe;margin-bottom: 2rem;}
        .tab-nav .nav-link {color: #888;font-weight: 500;border: none;border-bottom: 2px solid transparent;border-radius: 0;padding: 12px 28px;background: none;}
        .tab-nav .nav-link.active {color: #6c47ff;border-bottom: 2.5px solid #6c47ff;background: none;}
        .photo-upload-box {width: 100px;height: 100px;border: 2px dashed #ede9fe;border-radius: 12px;display: flex;align-items: center;justify-content: center;background: #fafaff;margin-bottom: 1.5rem;cursor: pointer;position: relative;overflow: hidden;}
        .photo-upload-box input[type=file] {display: none;}
        .photo-upload-box img {width: 100%;height: 100%;object-fit: cover;display: none;}
        .photo-upload-box .remove-photo {position: absolute;top: 5px;right: 5px;background: rgba(255,255,255,0.9);border-radius: 50%;width: 24px;height: 24px;display: none;align-items: center;justify-content: center;cursor: pointer;color: #ef4444;font-size: 14px;border: none;}
        .photo-upload-box .remove-photo:hover {background: #fff;}
        .photo-upload-box.has-image {border: none;}
        .photo-upload-box.has-image img {display: block;}
        .photo-upload-box.has-image .remove-photo {display: flex;}
        .photo-upload-box.has-image .upload-icon {display: none;}
        .form-control, .form-select {background: #f8f9fb;border-radius: 8px;border: 1px solid #e5e7eb;font-size: 1rem;}
        .form-control:focus, .form-select:focus {border-color: #6c47ff;box-shadow: 0 0 0 2px #ede9fe;}
        .btn-next {background: #6c47ff;color: #fff;border-radius: 8px;font-weight: 500;padding: 8px 32px;}
        .btn-next:hover {background: #4f46e5;color: #fff;}
        .btn-cancel {border-radius: 8px;font-weight: 500;border: 1px solid #e5e7eb;color: #222;background: #fff;padding: 8px 32px;}
        .btn-cancel:hover {background: #f8f9fb;}
        .upload-box {border: 2px dashed #a78bfa;border-radius: 16px;padding: 32px;text-align: center;color: #6c47ff;background: #fafaff;transition: border-color 0.2s;}
        .upload-box:hover {border-color: #6c47ff;}
        .upload-box input[type=file] {display: none;}
        .upload-box .fa-upload {font-size: 2rem;}
        .upload-box a {color: #6c47ff;text-decoration: underline;}
        .toast {position: fixed;top: 20px;right: 20px;z-index: 1000;min-width: 300px;}
        .toast.bg-success {background-color: #10b981 !important;color: white;}
        .toast.bg-danger {background-color: #ef4444 !important;color: white;}
        .toast .toast-header {background-color: transparent;border-bottom: 1px solid rgba(255,255,255,0.1);color: white;}
        .toast .btn-close {filter: brightness(0) invert(1);}
        .toast .toast-body {padding: 0.75rem 1rem;}
    </style>
</head>
<body class="light-mode">
<div class="d-flex min-vh-100">
    <?php include '../components/sidebar.php'; ?>
    <main class="flex-grow-1 bg-light p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-bold mb-1">Add New Employee</h5>
                <span class="text-muted">All Employee &gt; Add New Employee</span>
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
        <div class="card card-add-employee">
            <div class="card-body">
                <ul class="nav nav-tabs tab-nav mb-4" id="addEmpTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="personal-tab" data-bs-toggle="tab" data-bs-target="#personal" type="button" role="tab" aria-controls="personal" aria-selected="true">
                            <i class="fa fa-user me-2"></i> Personal Information
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="professional-tab" data-bs-toggle="tab" data-bs-target="#professional" type="button" role="tab" aria-controls="professional" aria-selected="false">
                            <i class="fa fa-briefcase me-2"></i> Professional Information
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="documents-tab" data-bs-toggle="tab" data-bs-target="#documents" type="button" role="tab" aria-controls="documents" aria-selected="false">
                            <i class="fa fa-file me-2"></i> Documents
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="account-tab" data-bs-toggle="tab" data-bs-target="#account" type="button" role="tab" aria-controls="account" aria-selected="false">
                            <i class="fa fa-lock me-2"></i> Account Access
                        </button>
                    </li>
                </ul>
                <form id="employeeForm" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="ajax" value="1">
                    <div class="tab-content" id="addEmpTabContent">
                        <div class="tab-pane fade show active" id="personal" role="tabpanel" aria-labelledby="personal-tab">
                            <div class="row g-3 mb-4">
                                <div class="col-md-2">
                                    <label class="photo-upload-box" title="Upload Photo">
                                        <input type="file" name="photo" accept="image/*">
                                        <i class="fa fa-camera fa-2x text-muted upload-icon"></i>
                                        <img src="" alt="Preview" class="preview-image">
                                        <button type="button" class="remove-photo" title="حذف عکس">
                                            <i class="fa fa-times"></i>
                                        </button>
                                    </label>
                                </div>
                                <div class="col-md-5">
                                    <input type="text" class="form-control mb-3" name="first_name" placeholder="First Name" >
                                    <input type="text" class="form-control mb-3" name="mobile" placeholder="Mobile Number" >
                                    <input type="date" class="form-control mb-3" name="dob" placeholder="Date of Birth">
                                    <select class="form-select mb-3" name="gender">
                                        <option value="">Gender</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                        <option value="Other">Other</option>
                                    </select>
                                    <input type="text" class="form-control mb-3" name="address" placeholder="Address">
                                </div>
                                <div class="col-md-5">
                                    <input type="text" class="form-control mb-3" name="last_name" placeholder="Last Name" >
                                    <input type="email" class="form-control mb-3" name="email" placeholder="Email Address" >
                                    <select class="form-select mb-3" name="marital_status">
                                        <option value="">Marital Status</option>
                                        <option value="Single">Single</option>
                                        <option value="Married">Married</option>
                                    </select>
                                    <input type="text" class="form-control mb-3" name="nationality" placeholder="Nationality">
                                </div>
                            </div>
                            <div class="row g-3 mb-4">
                                <div class="col-md-4">
                                    <select class="form-select mb-3" name="city">
                                        <option value="">City</option>
                                        <option value="Tehran">Tehran</option>
                                        <option value="Mashhad">Mashhad</option>
                                        <option value="Isfahan">Isfahan</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control mb-3" name="state" placeholder="State">
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control mb-3" name="zip" placeholder="ZIP Code">
                                </div>
                            </div>
                            <div class="d-flex justify-content-end gap-2">
                                <a href="employees.php" class="btn btn-cancel">Cancel</a>
                                <button type="button" class="btn btn-next" onclick="nextTab('professional-tab')">Next</button>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="professional" role="tabpanel" aria-labelledby="professional-tab">
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <input type="text" class="form-control mb-3" name="employee_id" placeholder="Employee ID">
                                    <select class="form-select mb-3" name="employee_type">
                                        <option value="">Select Employee Type</option>
                                        <option value="Permanent">Permanent</option>
                                        <option value="Contract">Contract</option>
                                    </select>
                                    <select class="form-select mb-3" name="department">
                                        <option value="" disabled selected>Select Department</option>
                                        <option value="Design">Design Department</option>
                                        <option value="Sales">Sales Department</option>
                                        <option value="Manager">Project Manager Department</option>
                                        <option value="Marketing">Marketing Department</option>
                                    </select>
                                    <select class="form-select mb-3" name="working_days">
                                        <option value="">Select Working Days</option>
                                        <option value="Sat-Thu">Sat-Thu</option>
                                        <option value="Mon-Fri">Mon-Fri</option>
                                    </select>
                                    <select class="form-select mb-3" name="office_location">
                                        <option value="">Select Office Location</option>
                                        <option value="Tehran">Tehran</option>
                                        <option value="Mashhad">Mashhad</option>
                                        <option value="Isfahan">Isfahan</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" class="form-control mb-3" name="username" placeholder="User Name">
                                    <input type="email" class="form-control mb-3" name="email_prof" placeholder="Email Address">
                                    <input type="text" class="form-control mb-3" name="designation" placeholder="Enter Designation">
                                    <input type="date" class="form-control mb-3" name="joining_date" placeholder="Select Joining Date">
                                </div>
                            </div>
                            <div class="d-flex justify-content-end gap-2">
                                <button type="button" class="btn btn-cancel" onclick="prevTab('personal-tab')">Previous</button>
                                <button type="button" class="btn btn-next" onclick="nextTab('documents-tab')">Next</button>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="documents" role="tabpanel" aria-labelledby="documents-tab">
                            <div class="row g-4 mb-4">
                                <div class="col-md-6">
                                    <label class="mb-2">Upload Appointment Letter</label>
                                    <label class="upload-box w-100">
                                        <input type="file" name="appointment" accept=".jpg,.jpeg,.pdf">
                                        <i class="fa fa-upload"></i><br>
                                        Drag & Drop or <a href="#" onclick="this.previousElementSibling.click();return false;">choose file</a> to upload
                                        <div class="small text-muted">Supported formats : Jpeg, pdf</div>
                                    </label>
                                </div>
                                <div class="col-md-6">
                                    <label class="mb-2">Upload Salary Slips</label>
                                    <label class="upload-box w-100">
                                        <input type="file" name="salary" accept=".jpg,.jpeg,.pdf">
                                        <i class="fa fa-upload"></i><br>
                                        Drag & Drop or <a href="#" onclick="this.previousElementSibling.click();return false;">choose file</a> to upload
                                        <div class="small text-muted">Supported formats : Jpeg, pdf</div>
                                    </label>
                                </div>
                                <div class="col-md-6">
                                    <label class="mb-2">Upload Reliving Letter</label>
                                    <label class="upload-box w-100">
                                        <input type="file" name="reliving" accept=".jpg,.jpeg,.pdf">
                                        <i class="fa fa-upload"></i><br>
                                        Drag & Drop or <a href="#" onclick="this.previousElementSibling.click();return false;">choose file</a> to upload
                                        <div class="small text-muted">Supported formats : Jpeg, pdf</div>
                                    </label>
                                </div>
                                <div class="col-md-6">
                                    <label class="mb-2">Upload Experience Letter</label>
                                    <label class="upload-box w-100">
                                        <input type="file" name="experience" accept=".jpg,.jpeg,.pdf">
                                        <i class="fa fa-upload"></i><br>
                                        Drag & Drop or <a href="#" onclick="this.previousElementSibling.click();return false;">choose file</a> to upload
                                        <div class="small text-muted">Supported formats : Jpeg, pdf</div>
                                    </label>
                                </div>
                            </div>
                            <div class="d-flex justify-content-end gap-2">
                                <button type="button" class="btn btn-cancel" onclick="prevTab('professional-tab')">Previous</button>
                                <button type="button" class="btn btn-next" onclick="nextTab('account-tab')">Next</button>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="account" role="tabpanel" aria-labelledby="account-tab">
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <input type="email" class="form-control mb-3" name="email_access" placeholder="Enter Email Address">
                                    <input type="text" class="form-control mb-3" name="skype" placeholder="Enter Skype ID">
                                </div>
                                <div class="col-md-6">
                                    <input type="text" class="form-control mb-3" name="slack" placeholder="Enter Slack ID">
                                    <input type="text" class="form-control mb-3" name="github" placeholder="Enter Github ID">
                                </div>
                            </div>
                            <div class="d-flex justify-content-end gap-2">
                                <button type="button" class="btn btn-cancel" onclick="prevTab('documents-tab')">Previous</button>
                                <button type="submit" class="btn btn-next">Add</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>

<div class="toast" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="toast-header">
        <strong class="me-auto">پیام سیستم</strong>
        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
    <div class="toast-body"></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="../assets/js/theme-manager.js"></script>
<script>
function nextTab(tabId) {
    const tab = document.getElementById(tabId);
    const tabInstance = new bootstrap.Tab(tab);
    tabInstance.show();
}

function prevTab(tabId) {
    const tab = document.getElementById(tabId);
    const tabInstance = new bootstrap.Tab(tab);
    tabInstance.show();
}

// تابع نمایش نوتیفیکیشن
function showToast(message, type = 'success') {
    const toast = document.querySelector('.toast');
    const toastBody = toast.querySelector('.toast-body');
    toastBody.textContent = message;
    toast.classList.remove('bg-success', 'bg-danger');
    toast.classList.add(type === 'success' ? 'bg-success' : 'bg-danger');
    const bsToast = new bootstrap.Toast(toast);
    bsToast.show();
}

// تابع پیش‌نمایش عکس
function previewImage(input) {
    const photoBox = input.closest('.photo-upload-box');
    const preview = photoBox.querySelector('.preview-image');
    const file = input.files[0];
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            photoBox.classList.add('has-image');
        }
        reader.readAsDataURL(file);
    }
}

// تابع حذف عکس
function removeImage(button) {
    const photoBox = button.closest('.photo-upload-box');
    const input = photoBox.querySelector('input[type="file"]');
    const preview = photoBox.querySelector('.preview-image');
    
    input.value = '';
    preview.src = '';
    photoBox.classList.remove('has-image');
}

// تابع بررسی وضعیت آپلود فایل
function checkFileUpload(input) {
    const file = input.files[0];
    if (file) {
        const maxSize = 5 * 1024 * 1024; // 5MB
        const allowedTypes = ['image/jpeg', 'image/png', 'application/pdf'];
        
        if (file.size > maxSize) {
            showToast('حجم فایل نباید بیشتر از 5 مگابایت باشد', 'error');
            input.value = '';
            return false;
        }
        
        if (!allowedTypes.includes(file.type)) {
            showToast('فرمت فایل باید jpg، png یا pdf باشد', 'error');
            input.value = '';
            return false;
        }
        
        showToast('فایل با موفقیت انتخاب شد', 'success');
        return true;
    }
    return false;
}

$(document).ready(function() {
    // اضافه کردن event listener برای همه input های file
    $('input[type="file"]').on('change', function() {
        if (this.name === 'photo') {
            previewImage(this);
        }
        checkFileUpload(this);
    });
    
    // اضافه کردن event listener برای دکمه حذف عکس
    $('.remove-photo').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        removeImage(this);
    });
    
    $('#employeeForm').on('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        $.ajax({
            url: window.location.href,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (typeof response === 'string') {
                    try {
                        response = JSON.parse(response);
                    } catch (e) {
                        showToast('خطا در پردازش پاسخ سرور', 'error');
                        return;
                    }
                }
                
                showToast(response.message, response.success ? 'success' : 'error');
                
                if (response.success) {
                    setTimeout(function() {
                        window.location.href = 'employees.php';
                    }, 2000);
                }
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                showToast('خطا در ارسال اطلاعات: ' + error, 'error');
            }
        });
    });
});
</script>
</body>
</html> 