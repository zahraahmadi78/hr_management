<?php
require_once '../auth.php';
requireAuth();
require_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

// جستجو
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = isset($_GET['perPage']) ? (int)$_GET['perPage'] : 10;
$offset = ($page - 1) * $perPage;

$where = '';
$params = [];
if ($search !== '') {
    $where = "WHERE first_name LIKE :search OR last_name LIKE :search OR designation LIKE :search OR department LIKE :search OR id LIKE :search";
    $params[':search'] = "%$search%";
}

// تعداد کل رکوردها
$countQuery = "SELECT COUNT(*) FROM employees $where";
$countStmt = $db->prepare($countQuery);
$countStmt->execute($params);
$total = $countStmt->fetchColumn();

// دریافت لیست کارمندان
$query = "SELECT * FROM employees $where ORDER BY id DESC LIMIT :offset, :perPage";
$stmt = $db->prepare($query);
if ($search !== '') $stmt->bindValue(':search', "%$search%", PDO::PARAM_STR);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->bindValue(':perPage', $perPage, PDO::PARAM_INT);
$stmt->execute();
$employees = $stmt->fetchAll(PDO::FETCH_ASSOC);

// تعداد صفحات
$totalPages = ceil($total / $perPage);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Employees - HRMS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <link rel="stylesheet" href="../assets/css/dark-mode.css">
    <style>
        .card-employees {
            border-radius: 24px;
            /* box-shadow: 0 2px 8px 0 rgba(0,0,0,0.04); */
            /* border: none; */
            background: #fff;
        }
        .table-employees th, .table-employees td {
            border: none !important;
            background: transparent !important;
        }
        .table-employees thead th {
            color: #888;
            font-weight: 600;
            font-size: 1rem;
            background: none;
        }
        .table-employees tbody tr {
            border-radius: 12px;
            transition: background 0.2s;
        }
        .table-employees tbody tr:hover {
            background: #f8f9fb;
        }
        .btn-add-employee {
            background: #6c47ff;
            color: #fff;
            border-radius: 8px;
            font-weight: 500;
            padding: 8px 20px;
        }
        .btn-add-employee:hover {
            background: #4f46e5;
            color: #fff;
        }
        .btn-filter {
            border-radius: 8px;
            font-weight: 500;
            border: 1px solid #e5e7eb;
            color: #6c47ff;
            background: #f8f9fb;
        }
        .btn-filter:hover {
            background: #ede9fe;
            color: #4f46e5;
        }
        .badge-permanent {
            background: #ede9fe;
            color: #6c47ff;
            border-radius: 6px;
            font-size: 0.95em;
            font-weight: 500;
            padding: 6px 14px;
        }
        .table-employees .action-btn {
            color: #a3a3a3;
            font-size: 1.1em;
            margin-right: 10px;
            transition: color 0.2s;
        }
        .table-employees .action-btn:hover {
            color: #6c47ff;
        }
        .table-employees .action-btn.delete:hover {
            color: #ef4444;
        }
        .pagination .page-link {
            border-radius: 8px !important;
            color: #6c47ff;
            border: none;
            margin: 0 2px;
        }
        .pagination .page-item.active .page-link {
            background: #ede9fe;
            color: #6c47ff;
            border: none;
        }
        .table-employees img.rounded-circle {
            object-fit: cover;
            border: 2px solid #fff;
        }
        .table-employees select, .table-employees input {
            background: #f8f9fb;
            border-radius: 6px;
            border: 1px solid #e5e7eb;
        }
        .table-employees select:focus, .table-employees input:focus {
            border-color: #6c47ff;
            box-shadow: 0 0 0 2px #ede9fe;
        }
    </style>
</head>
<body class="light-mode">
<div class="d-flex min-vh-100">
    <?php include '../components/sidebar.php'; ?>
    <main class="flex-grow-1 bg-light p-4">
        <?php include '../components/header.php'; ?>
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                اطلاعات کارمند با موفقیت به‌روزرسانی شد.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['deleted'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                کارمند با موفقیت حذف شد.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                خطایی رخ داد. لطفاً دوباره تلاش کنید.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <div class="card card-employees mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <form class="flex-grow-1 me-2" method="get" action="">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white border-end-0"><i class="fa fa-search"></i></span>
                            <input type="text" class="form-control border-start-0" name="search" value="<?=htmlspecialchars($search)?>" placeholder="Search">
                        </div>
                    </form>
                    <div class="d-flex gap-2">
                        <button class="btn btn-add-employee btn-sm" onclick="window.location.href='add_employee.php'"><i class="fa fa-plus"></i> Add New Employee</button>
                        <button class="btn btn-filter btn-sm"><i class="fa fa-sliders"></i> Filter</button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-employees align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Employee Name</th>
                                <th>Employee ID</th>
                                <th>Department</th>
                                <th>Designation</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($employees as $emp): ?>
                            <tr>
                                <td>
                                    <img src="../assets/images/<?=isset($emp['photo']) ? $emp['photo'] : 'Office.jpg'?>" class="rounded-circle me-2" width="32" height="32">
                                    <?=htmlspecialchars($emp['first_name'] . ' ' . $emp['last_name'])?>
                                </td>
                                <td><?=htmlspecialchars($emp['id'])?></td>
                                <td><?=htmlspecialchars($emp['department'])?></td>
                                <td><?=htmlspecialchars($emp['designation'])?></td>
                                <td><?=isset($emp['type']) ? htmlspecialchars($emp['type']) : 'Office'?></td>
                                <td><span class="badge badge-permanent">Permanent</span></td>
                                <td>
                                    <a href="view_employee.php?id=<?=htmlspecialchars($emp['id'])?>" class="action-btn" title="View"><i class="fa fa-eye"></i></a>
                                    <a href="edit_employee.php?id=<?=htmlspecialchars($emp['id'])?>" class="action-btn" title="Edit"><i class="fa fa-pen"></i></a>
                                    <a href="javascript:void(0)" onclick="deleteEmployee(<?=htmlspecialchars($emp['id'])?>)" class="action-btn delete" title="Delete"><i class="fa fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
                    <div>
                        Showing <?=($offset+1)?> to <?=min($offset+$perPage, $total)?> out of <?=$total?> records
                    </div>
                    <nav>
                        <ul class="pagination pagination-sm mb-0">
                            <?php for($i=1;$i<=$totalPages;$i++): ?>
                                <li class="page-item <?=$i==$page?'active':''?>"><a class="page-link" href="?search=<?=urlencode($search)?>&page=<?=$i?>&perPage=<?=$perPage?>"><?=$i?></a></li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
        <!-- Add Employee Modal -->
        <div class="modal fade" id="addEmployeeModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add New Employee</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary" onclick="saveEmployee()">Save</button>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/theme-manager.js"></script>

<script>
function deleteEmployee(id) {
    if (confirm('آیا از حذف این کارمند اطمینان دارید؟')) {
        window.location.href = 'delete_employee.php?id=' + id;
    }
}
</script>
</body>
</html> 