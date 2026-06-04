<?php
// 1. ເຊື່ອມຕໍ່ຖານຂໍ້ມູນ (Ubuntu Server)
$host = "localhost";
$user = "root";
$pass = ""; // ປ່ຽນຕາມ Server ຂອງທ່ານ (sync.php ໃຊ້ 1234)
$db   = "lth_db";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("❌ Connection failed: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");

// --- ລາຍຊື່ຂໍ້ມູນສຳລັບ Dropdown ---
$depts = ["all","Board of Directors", "Management Team", "Retail Department", "IT", "Accounting", "Warehouse", "Marketing", "HR","Product Department",];
$positions = ["CEO", "Managing Director", "Showroom Manager", "Assistant Showroom Manager", "Retail supervisor", "IT Support", "Accountant", "Staff","Product Manager"];
$branches = ["all","LTH Headquarter", "LTH Dongpalane", "LTH Luang Prabang", "LTH Pakse", "LTH Savannakhet"];

// 2. ຕົວປ່ຽນຮັບຄ່າເລີ່ມຕົ້ນ
$id = ""; $staff_code = ""; $user_val = ""; $pass_val = ""; $name_val = ""; 
$role_val = "staff"; $dept_val = ""; $pos_val = ""; $branch_val = ""; $phone_val = ""; $status_val = "active";
$error_msg = "";

// Logic ເວລາປ່ຽນ Role (Auto-Submit ເພື່ອປັບ Form)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !isset($_POST['save_btn'])) {
    $id = $_POST['id'] ?? "";
    $staff_code = $_POST['staff_code'] ?? "";
    $user_val = $_POST['username'] ?? "";
    $pass_val = $_POST['password'] ?? "";
    $name_val = $_POST['name'] ?? "";
    $role_val = $_POST['role'] ?? "staff";
    $dept_val = $_POST['department'] ?? "";
    $pos_val = $_POST['position'] ?? "";
    $branch_val = $_POST['branch'] ?? "";
    $phone_val = $_POST['phone'] ?? "";
    $status_val = $_POST['status'] ?? "active";
}

// 3. ພາກສ່ວນບັນທຶກຂໍ້ມູນ (INSERT / UPDATE)
if (isset($_POST['save_btn'])) {
    $id = $_POST['id'];
    $staff_code = mysqli_real_escape_string($conn, $_POST['staff_code']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $role = $_POST['role'];
    $department = $_POST['department'];
    $position = mysqli_real_escape_string($conn, $_POST['position']);
    $branch = $_POST['branch'];
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $status = $_POST['status'];

    if ($id == "") {
        // ✨ INSERT (ປ້ອງກັນ Duplicate ດ້ວຍການກວດ Error ຈາກ SQL)
        $sql = "INSERT INTO users (staff_code, username, password, name, role, department, position, branch, phone, status) 
                VALUES ('$staff_code', '$username', '$password', '$name', '$role', '$department', '$position', '$branch', '$phone', '$status')";
    } else {
        // ✨ UPDATE
        $sql = "UPDATE users SET 
                staff_code='$staff_code', username='$username', password='$password', name='$name', 
                role='$role', department='$department', position='$position', branch='$branch', 
                phone='$phone', status='$status' WHERE id=$id";
    }

    if (mysqli_query($conn, $sql)) {
        header("location:index.php");
        exit;
    } else {
        if (mysqli_errno($conn) == 1062) {
            $error_msg = "❌ ຜິດພາດ: Staff Code ຫຼື Username ນີ້ມີໃນລະບົບແລ້ວ! (ຂໍ້ມູນຊ້ຳ)";
        } else {
            $error_msg = "❌ Error: " . mysqli_error($conn);
        }
    }
}

// 4. ລຶບຂໍ້ມູນ
if (isset($_GET['del'])) {
    $del_id = (int)$_GET['del'];
    mysqli_query($conn, "DELETE FROM users WHERE id=$del_id");
    header("location:index.php");
    exit;
}

// 5. ດຶງຂໍ້ມູນມາສະແດງເພື່ອແກ້ໄຂ
if (isset($_GET['edit']) && $_SERVER['REQUEST_METHOD'] != 'POST') {
    $edit_id = (int)$_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM users WHERE id=$edit_id");
    if($row = mysqli_fetch_assoc($res)){
        $id = $row['id'];
        $staff_code = $row['staff_code'];
        $user_val = $row['username'];
        $pass_val = $row['password'];
        $name_val = $row['name'];
        $role_val = $row['role'];
        $dept_val = $row['department'];
        $pos_val = $row['position'];
        $branch_val = $row['branch'];
        $phone_val = $row['phone'];
        $status_val = $row['status'];
    }
}
?>

<!DOCTYPE html>
<html lang="lo">
<head>
    <meta charset="UTF-8">
    <title>User Management - LTH ERP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Lao:wght@400;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Noto Sans Lao', sans-serif; background-color: #f8f9fa; }</style>
</head>
<body>

<div class="container py-5">
    <?php if($error_msg): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= $error_msg ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow p-4 mb-4">
        <h5 class="mb-4 text-primary fw-bold">ຈັດການບັນຊີພະນັກງານ (Ubuntu Server)</h5>
        <form method="POST" action="index.php">
            <input type="hidden" name="id" value="<?= $id ?>">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label">ສິດການໃຊ້ງານ (Role)</label>
                    <select name="role" class="form-select border-primary" onchange="this.form.submit()">
                        <option value="staff" <?= ($role_val=='staff')?'selected':'' ?>>Staff</option>
                        <option value="supervisor" <?= ($role_val=='supervisor')?'selected':'' ?>>Supervisor</option>
                        <option value="mgr" <?= ($role_val=='mgr')?'selected':'' ?>>Manager</option>
                        <option value="management" <?= ($role_val=='management')?'selected':'' ?>>Management</option>
                        <option value="admin" <?= ($role_val=='admin')?'selected':'' ?>>Admin</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3"><label class="form-label">Staff Code</label><input type="text" name="staff_code" class="form-control" value="<?= $staff_code ?>" placeholder="ຕົວຢ່າງ: 900001" required></div>
                <div class="col-md-3 mb-3"><label class="form-label">Username</label><input type="text" name="username" class="form-control" value="<?= $user_val ?>" required></div>
                <div class="col-md-3 mb-3"><label class="form-label">Password</label><input type="text" name="password" class="form-control" value="<?= $pass_val ?>" required></div>
                
                <div class="col-md-6 mb-3"><label class="form-label">ຊື່ພະນັກງານ</label><input type="text" name="name" class="form-control" value="<?= $name_val ?>" required></div>
                <div class="col-md-6 mb-3"><label class="form-label">ເບີໂທລະສັບ</label><input type="text" name="phone" class="form-control" value="<?= $phone_val ?>" placeholder="020..."></div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">ພະແນກ (Department)</label>
                    <select name="department" class="form-select">
                        <option value="">-- ເລືອກພະແນກ --</option>
                        <?php foreach($depts as $d) echo "<option value='$d' ".($dept_val==$d?'selected':'').">$d</option>"; ?>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">ຕຳແໜ່ງ (Position)</label>
                    <?php if ($role_val == 'management' || $role_val == 'admin'): ?>
                        <input type="text" name="position" class="form-control border-warning shadow-sm" value="<?= $pos_val ?>" placeholder="ພິມຕຳແໜ່ງເອງ">
                    <?php else: ?>
                        <select name="position" class="form-select">
                            <option value="">-- ເລືອກຕຳແໜ່ງ --</option>
                            <?php foreach($positions as $p) echo "<option value='$p' ".($pos_val==$p?'selected':'').">$p</option>"; ?>
                        </select>
                    <?php endif; ?>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">ສາຂາ (Branch)</label>
                    <select name="branch" class="form-select">
                        <option value="">-- ເລືອກສາຂາ --</option>
                        <?php foreach($branches as $b) echo "<option value='$b' ".($branch_val==$b?'selected':'').">$b</option>"; ?>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">ສະຖານະ (Status)</label>
                    <select name="status" class="form-select">
                        <option value="active" <?= ($status_val=='active')?'selected':'' ?>>Active (ເປີດໃຊ້)</option>
                        <option value="inactive" <?= ($status_val=='inactive')?'selected':'' ?>>Inactive (ປິດໃຊ້)</option>
                    </select>
                </div>
            </div>
            <button type="submit" name="save_btn" class="btn btn-success w-100 mt-3 fw-bold py-2"><?= ($id == "") ? "ເພີ່ມພະນັກງານໃໝ່" : "ບັນທຶກການແກ້ໄຂ" ?></button>
            <?php if($id != ""): ?><a href="index.php" class="btn btn-outline-secondary w-100 mt-2">ຍົກເລີກການແກ້ໄຂ</a><?php endif; ?>
        </form>
    </div>

    <div class="card shadow overflow-hidden">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <span class="fw-bold">ລາຍຊື່ພະນັກງານທັງໝົດ</span>
        </div>
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>ID</th><th>Staff Code</th><th>Name</th><th>Dept</th><th>Branch</th><th>Role</th><th class="text-center">ຈັດການ</th></tr>
            </thead>
            <tbody>
                <?php
                $query = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
                while ($row = mysqli_fetch_assoc($query)) { ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><span class="badge bg-light text-dark border"><?= $row['staff_code'] ?></span></td>
                        <td><?= $row['name'] ?></td>
                        <td><?= $row['department'] ?></td>
                        <td><?= $row['branch'] ?></td>
                        <td><span class="badge bg-info text-dark"><?= strtoupper($row['role']) ?></span></td>
                        <td class="text-center">
                            <div class="btn-group">
                                <a href="?edit=<?= $row['id'] ?>" class="btn btn-sm btn-warning">ແກ້ໄຂ</a>
                                <a href="?del=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('ຢືນຢັນການລຶບ?')">ລຶບ</a>
                            </div>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>