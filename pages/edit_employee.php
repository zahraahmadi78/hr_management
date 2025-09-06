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

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// دریافت اطلاعات کارمند
$query = "SELECT * FROM employees WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$employee = $stmt->fetch(PDO::FETCH_ASSOC);
// echo '<pre>';
// print_r($employee);
// die();
if (!$employee) {
    header('Location: employees.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    
    try {
        // به‌روزرسانی اطلاعات در جدول employees
        $query = "UPDATE employees SET 
            first_name = :first_name,
            last_name = :last_name,
            mobile = :mobile,
            email = :email,
            dob = :dob,
            marital_status = :marital_status,
            gender = :gender,
            nationality = :nationality,
            address = :address,
            city = :city,
            state = :state,
            zip = :zip,
            employee_code = :employee_code,
            username = :username,
            employee_type = :employee_type,
            email_prof = :email_prof,
            department = :department,
            designation = :designation,
            working_days = :working_days,
            joining_date = :joining_date,
            office_location = :office_location,
            email_access = :email_access,
            slack_id = :slack_id,
            skype_id = :skype_id,
            github_id = :github_id
            WHERE id = :id";
            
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
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        
        // Upload Photo
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
            $photo = uniqid('emp_') . '.' . $ext;
            move_uploaded_file($_FILES['photo']['tmp_name'], IMAGES_DIR . $photo);
            
            // حذف عکس قبلی
            if (!empty($employee['photo']) && file_exists(IMAGES_DIR . $employee['photo'])) {
                unlink(IMAGES_DIR . $employee['photo']);
            }
            
            $stmt->bindValue(':photo', $photo);
        }
        
        // Upload Documents
        $docs = ['appointment', 'salary', 'reliving', 'experience'];
        foreach($docs as $doc) {
            if (isset($_FILES[$doc]) && $_FILES[$doc]['error'] === UPLOAD_ERR_OK) {
                $ext = pathinfo($_FILES[$doc]['name'], PATHINFO_EXTENSION);
                $fname = uniqid($doc.'_') . '.' . $ext;
                move_uploaded_file($_FILES[$doc]['tmp_name'], DOCS_DIR . $fname);
                
                // حذف فایل قبلی
                if (!empty($employee[$doc . '_letter']) && file_exists(DOCS_DIR . $employee[$doc . '_letter'])) {
                    unlink(DOCS_DIR . $employee[$doc . '_letter']);
                }
                
                $stmt->bindValue(':' . $doc . '_letter', $fname);
            }
        }
        
        $stmt->execute();
        echo json_encode(['success' => true, 'message' => 'Employee information updated successfully']);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error updating information: ' . $e->getMessage()]);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Employee - HRMS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <link rel="stylesheet" href="../assets/css/dark-mode.css">
    <style>
        .card-add-employee {border-radius: 24px;box-shadow: 0 2px 8px 0 rgba(0,0,0,0.04);border: none;background: #fff;}
        .tab-nav {border-bottom: 2px solid #ede9fe;margin-bottom: 2rem;}
        .tab-nav .nav-link {color: #888;font-weight: 500;border: none;border-bottom: 2px solid transparent;border-radius: 0;padding: 12px 28px;background: none;}
        .card-add-employee .tab-nav .nav-link.active {color: #6c47ff !important;border-bottom: 2.5px solid #6c47ff !important;background: none;}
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
        <?php include '../components/header.php'; ?>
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
                                    <label class="photo-upload-box <?=!empty($employee['photo']) ? 'has-image' : ''?>" title="Upload Photo">
                                        <input type="file" name="photo" accept="image/*">
                                        <i class="fa fa-camera fa-2x text-muted upload-icon"></i>
                                        <img src="<?=!empty($employee['photo']) ? '../assets/images/' . $employee['photo'] : ''?>" alt="Preview" class="preview-image">
                                        <button type="button" class="remove-photo" title="Remove Photo">
                                            <i class="fa fa-times"></i>
                                        </button>
                                    </label>
                                </div>
                                <div class="col-md-5">
                                    <input type="text" class="form-control mb-3" name="first_name" placeholder="First Name" value="<?=htmlspecialchars($employee['first_name'])?>" >
                                    <input type="text" class="form-control mb-3" name="mobile" placeholder="Mobile Number" value="<?=htmlspecialchars($employee['mobile'])?>" >
                                    <input type="date" class="form-control mb-3" name="dob" placeholder="Date of Birth" value="<?=htmlspecialchars($employee['dob'])?>">
                                    <select class="form-select mb-3" name="gender">
                                        <option value="">Gender</option>
                                        <option value="Male" <?=$employee['gender'] == 'Male' ? 'selected' : ''?>>Male</option>
                                        <option value="Female" <?=$employee['gender'] == 'Female' ? 'selected' : ''?>>Female</option>
                                    </select>
                                </div>
                                <div class="col-md-5">
                                    <input type="text" class="form-control mb-3" name="last_name" placeholder="Last Name" value="<?=htmlspecialchars($employee['last_name'])?>" >
                                    <input type="email" class="form-control mb-3" name="email" placeholder="Email" value="<?=htmlspecialchars($employee['email'])?>" >
                                    <select class="form-select mb-3" name="marital_status">
                                        <option value="">Marital Status</option>
                                        <option value="Single" <?=$employee['marital_status'] == 'Single' ? 'selected' : ''?>>Single</option>
                                        <option value="Married" <?=$employee['marital_status'] == 'Married' ? 'selected' : ''?>>Married</option>
                                    </select>
                                    <input type="text" class="form-control mb-3" name="nationality" placeholder="Nationality" value="<?=htmlspecialchars($employee['nationality'])?>">
                                </div>
                                <div class="col-12">
                                    <textarea class="form-control mb-3" name="address" placeholder="Address" rows="3"><?=htmlspecialchars($employee['address'])?></textarea>
                                </div>
                                <div class="col-md-4">
                                    <select class="form-select mb-3" name="city">
                                        <option value="">City</option>
                                        <option value="Tehran" <?=$employee['city'] == 'Tehran' ? 'selected' : ''?>>Tehran</option>
                                        <option value="Mashhad" <?=$employee['city'] == 'Mashhad' ? 'selected' : ''?>>Mashhad</option>
                                        <option value="Isfahan" <?=$employee['city'] == 'Isfahan' ? 'selected' : ''?>>Isfahan</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control mb-3" name="state" placeholder="State" value="<?=htmlspecialchars($employee['state'])?>">
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control mb-3" name="zip" placeholder="ZIP Code" value="<?=htmlspecialchars($employee['zip'])?>">
                                </div>
                            </div>
                            <div class="d-flex justify-content-end">
                                <button type="button" class="btn btn-cancel me-2" onclick="window.location.href='employees.php'">Cancel</button>
                                <button type="button" class="btn btn-next" onclick="nextTab('professional-tab')">Next</button>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="professional" role="tabpanel" aria-labelledby="professional-tab">
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <input type="text" class="form-control mb-3" name="username" placeholder="Username" value="<?=htmlspecialchars($employee['username'])?>" >
                                    <input type="email" class="form-control mb-3" name="email_prof" placeholder="Work Email" value="<?=htmlspecialchars($employee['email_prof'])?>">
                                </div>
                                <div class="col-md-6">
                                    <input type="text" class="form-control mb-3" name="employee_id" placeholder="Employee ID" value="<?=htmlspecialchars($employee['employee_code'])?>" >
                                    <select class="form-select mb-3" name="employee_type">
                                        <option value="">Select Employee Type</option>
                                        <option value="Permanent" <?=$employee['employee_type'] == 'Permanent' ? 'selected' : ''?>>Permanent</option>
                                        <option value="Contract" <?=$employee['employee_type'] == 'Contract' ? 'selected' : ''?>>Contract</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mt-0">
                                    <select class="form-select mb-3" name="department">
                                        <option value="">Select Department</option>
                                        <option value="Design" <?=$employee['department'] == 'Design' ? 'selected' : ''?>>Design Department</option>
                                        <option value="Sales" <?=$employee['department'] == 'Sales' ? 'selected' : ''?>>Sales Department</option>
                                        <option value="Manager" <?=$employee['department'] == 'Manager' ? 'selected' : ''?>>Project Manager Department</option>
                                        <option value="Marketing" <?=$employee['department'] == 'Marketing' ? 'selected' : ''?>>Marketing Department</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mt-0">
                                    <input type="text" class="form-control mb-3" name="designation" placeholder="Designation" value="<?=htmlspecialchars($employee['designation'])?>" >
                                </div>
                                <div class="col-md-6 mt-0">
                                    <select class="form-select mb-3" name="working_days">
                                        <option value="">Working Days</option>
                                        <option value="Monday-Friday" <?=$employee['working_days'] == 'Monday-Friday' ? 'selected' : ''?>>Monday-Friday</option>
                                        <option value="Sunday-Thursday" <?=$employee['working_days'] == 'Sunday-Thursday' ? 'selected' : ''?>>Sunday-Thursday</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mt-0">
                                    <input type="date" class="form-control mb-3" name="joining_date" placeholder="Joining Date" value="<?=htmlspecialchars($employee['joining_date'])?>">
                                </div>
                                <div class="col-12">
                                    <select class="form-select mb-3" name="office_location">
                                        <option value="">Office Location</option>
                                        <option value="Tehran" <?=$employee['office_location'] == 'Tehran' ? 'selected' : ''?>>Tehran</option>
                                        <option value="Mashhad" <?=$employee['office_location'] == 'Mashhad' ? 'selected' : ''?>>Mashhad</option>
                                        <option value="Isfahan" <?=$employee['office_location'] == 'Isfahan' ? 'selected' : ''?>>Isfahan</option>
                                    </select>
                                </div>
                            </div>
                            <div class="d-flex justify-content-end">
                                <button type="button" class="btn btn-cancel me-2" onclick="prevTab('personal-tab')">Previous</button>
                                <button type="button" class="btn btn-next" onclick="nextTab('documents-tab')">Next</button>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="documents" role="tabpanel" aria-labelledby="documents-tab">
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <div class="upload-box mb-3">
                                        <input type="file" name="appointment" accept=".pdf,.doc,.docx">
                                        <i class="fa fa-upload mb-2"></i>
                                        <h6>Appointment Letter</h6>
                                        <p class="mb-2">PDF or Word files</p>
                                        <?php if (!empty($employee['appointment_letter'])): ?>
                                            <a href="../assets/docs/<?=htmlspecialchars($employee['appointment_letter'])?>" target="_blank">View Current File</a>
                                        <?php endif; ?>
                                    </div>
                                    <div class="upload-box mb-3">
                                        <input type="file" name="salary" accept=".pdf,.doc,.docx">
                                        <i class="fa fa-upload mb-2"></i>
                                        <h6>Salary Letter</h6>
                                        <p class="mb-2">PDF or Word files</p>
                                        <?php if (!empty($employee['salary_letter'])): ?>
                                            <a href="../assets/docs/<?=htmlspecialchars($employee['salary_letter'])?>" target="_blank">View Current File</a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="upload-box mb-3">
                                        <input type="file" name="reliving" accept=".pdf,.doc,.docx">
                                        <i class="fa fa-upload mb-2"></i>
                                        <h6>Resignation Letter</h6>
                                        <p class="mb-2">PDF or Word files</p>
                                        <?php if (!empty($employee['reliving_letter'])): ?>
                                            <a href="../assets/docs/<?=htmlspecialchars($employee['reliving_letter'])?>" target="_blank">View Current File</a>
                                        <?php endif; ?>
                                    </div>
                                    <div class="upload-box mb-3">
                                        <input type="file" name="experience" accept=".pdf,.doc,.docx">
                                        <i class="fa fa-upload mb-2"></i>
                                        <h6>Experience Certificate</h6>
                                        <p class="mb-2">PDF or Word files</p>
                                        <?php if (!empty($employee['experience_letter'])): ?>
                                            <a href="../assets/docs/<?=htmlspecialchars($employee['experience_letter'])?>" target="_blank">View Current File</a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-end">
                                <button type="button" class="btn btn-cancel me-2" onclick="prevTab('professional-tab')">Previous</button>
                                <button type="button" class="btn btn-next" onclick="nextTab('account-tab')">Next</button>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="account" role="tabpanel" aria-labelledby="account-tab">
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <input type="email" class="form-control mb-3" name="email_access" placeholder="Access Email" value="<?=htmlspecialchars($employee['email_access'])?>">
                                    <input type="text" class="form-control mb-3" name="slack" placeholder="Slack ID" value="<?=htmlspecialchars($employee['slack_id'])?>">
                                </div>
                                <div class="col-md-6">
                                    <input type="text" class="form-control mb-3" name="skype" placeholder="Skype ID" value="<?=htmlspecialchars($employee['skype_id'])?>">
                                    <input type="text" class="form-control mb-3" name="github" placeholder="GitHub ID" value="<?=htmlspecialchars($employee['github_id'])?>">
                                </div>
                            </div>
                            <div class="d-flex justify-content-end">
                                <button type="button" class="btn btn-cancel me-2" onclick="prevTab('documents-tab')">Previous</button>
                                <button type="submit" class="btn btn-next">Save Changes</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/theme-manager.js"></script>
<script>
function nextTab(tabId) {
    document.getElementById(tabId).click();
}

function prevTab(tabId) {
    document.getElementById(tabId).click();
}

// نمایش پیش‌نمایش عکس
document.querySelector('input[name="photo"]').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.querySelector('.preview-image');
            preview.src = e.target.result;
            preview.parentElement.classList.add('has-image');
        }
        reader.readAsDataURL(file);
    }
});

// حذف عکس
document.querySelector('.remove-photo').addEventListener('click', function(e) {
    e.preventDefault();
    const preview = document.querySelector('.preview-image');
    preview.src = '';
    preview.parentElement.classList.remove('has-image');
    document.querySelector('input[name="photo"]').value = '';
});

// ارسال فرم با Ajax
document.getElementById('employeeForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch(window.location.href, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.href = 'employees.php?success=1';
        } else {
            alert(data.message);
        }
    })
    .catch(error => {
        alert('Error sending information');
    });
});
</script>
</body>
</html> 