<?php
session_start();
require_once 'hotel_db.php';

if (!isset($_SESSION['RoleID']) || (int)$_SESSION['RoleID'] !== 1) {
    header('Location: login.php');
    exit;
}
mysqli_set_charset($conn, 'utf8mb4');

// Bảng rooms được tạo tự động nếu chưa tồn tại.
$createRooms = "CREATE TABLE IF NOT EXISTS rooms (
    RoomID INT AUTO_INCREMENT PRIMARY KEY,
    RoomNumber VARCHAR(30) NOT NULL UNIQUE,
    RoomType VARCHAR(50) NOT NULL,
    Price DECIMAL(12,2) NOT NULL DEFAULT 0,
    Capacity INT NOT NULL DEFAULT 1,
    Status ENUM('Available','Occupied','Maintenance') NOT NULL DEFAULT 'Available',
    Description TEXT NULL,
    CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
if (!mysqli_query($conn, $createRooms)) {
    die('Không thể khởi tạo bảng rooms: ' . htmlspecialchars(mysqli_error($conn)));
}

function e($v) { return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8'); }
function go($section) {
    header('Location: admin_management.php?section=' . urlencode($section));
    exit;
}
$message = '';
$error = '';
$section = $_GET['section'] ?? 'customers';
if (!in_array($section, ['customers', 'rooms'], true)) $section = 'customers';

// XỬ LÝ CRUD
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $section = $_POST['section'] ?? 'customers';

    if ($section === 'customers') {
        if ($action === 'create' || $action === 'update') {
            $id = (int)($_POST['id'] ?? 0);
            $fullName = trim($_POST['FullName'] ?? '');
            $userName = trim($_POST['UserName'] ?? '');
            $email = trim($_POST['Email'] ?? '');
            $phone = trim($_POST['PhoneNumber'] ?? '');
            $address = trim($_POST['Address'] ?? '');
            $password = $_POST['Password'] ?? '';

            if ($fullName === '' || $userName === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Vui lòng nhập họ tên, tên đăng nhập và email hợp lệ.';
            } elseif ($action === 'create' && strlen($password) < 6) {
                $error = 'Mật khẩu khách hàng phải có ít nhất 6 ký tự.';
            } else {
                // RoleID = 2: tài khoản khách hàng; không cho tạo/sửa admin tại trang này.
                if ($action === 'create') {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $sql = "INSERT INTO users (FullName, UserName, Password, PhoneNumber, Address, Avatar, Email, RoleID)
                            VALUES (?, ?, ?, ?, ?, '', ?, 2)";
                    $stmt = mysqli_prepare($conn, $sql);
                    mysqli_stmt_bind_param($stmt, 'ssssss', $fullName, $userName, $hash, $phone, $address, $email);
                } else {
                    if ($password !== '') {
                        if (strlen($password) < 6) {
                            $error = 'Mật khẩu mới phải có ít nhất 6 ký tự.';
                        } else {
                            $hash = password_hash($password, PASSWORD_DEFAULT);
                            $sql = "UPDATE users SET FullName=?, UserName=?, Password=?, PhoneNumber=?, Address=?, Email=? WHERE UserID=? AND RoleID=2";
                            $stmt = mysqli_prepare($conn, $sql);
                            mysqli_stmt_bind_param($stmt, 'ssssssi', $fullName, $userName, $hash, $phone, $address, $email, $id);
                        }
                    } else {
                        $sql = "UPDATE users SET FullName=?, UserName=?, PhoneNumber=?, Address=?, Email=? WHERE UserID=? AND RoleID=2";
                        $stmt = mysqli_prepare($conn, $sql);
                        mysqli_stmt_bind_param($stmt, 'sssssi', $fullName, $userName, $phone, $address, $email, $id);
                    }
                }

                if ($error === '' && isset($stmt)) {
                    if (mysqli_stmt_execute($stmt)) {
                        mysqli_stmt_close($stmt);
                        go('customers');
                    }
                    $error = 'Không thể lưu khách hàng. Có thể tên đăng nhập hoặc email đã tồn tại.';
                    mysqli_stmt_close($stmt);
                }
            }
        } elseif ($action === 'delete') {
            $id = (int)($_POST['id'] ?? 0);
            $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE UserID=? AND RoleID=2");
            mysqli_stmt_bind_param($stmt, 'i', $id);
            if (mysqli_stmt_execute($stmt)) go('customers');
            $error = 'Không thể xóa khách hàng.';
            mysqli_stmt_close($stmt);
        }
    } elseif ($section === 'rooms') {
        if ($action === 'create' || $action === 'update') {
            $id = (int)($_POST['id'] ?? 0);
            $number = trim($_POST['RoomNumber'] ?? '');
            $type = trim($_POST['RoomType'] ?? '');
            $price = (float)($_POST['Price'] ?? 0);
            $capacity = (int)($_POST['Capacity'] ?? 1);
            $status = $_POST['Status'] ?? 'Available';
            $description = trim($_POST['Description'] ?? '');

            if ($number === '' || $type === '' || $price < 0 || $capacity < 1 ||
                !in_array($status, ['Available','Occupied','Maintenance'], true)) {
                $error = 'Vui lòng kiểm tra lại thông tin phòng.';
            } else {
                if ($action === 'create') {
                    $sql = "INSERT INTO rooms (RoomNumber, RoomType, Price, Capacity, Status, Description) VALUES (?,?,?,?,?,?)";
                    $stmt = mysqli_prepare($conn, $sql);
                    // bind bên dưới
                } else {
                    $sql = "UPDATE rooms SET RoomNumber=?, RoomType=?, Price=?, Capacity=?, Status=?, Description=? WHERE RoomID=?";
                    $stmt = mysqli_prepare($conn, $sql);
                    // bind bên dưới
                }
                // bind_param type strings không có dấu cách
                if ($action === 'create') {
                    mysqli_stmt_bind_param($stmt, 'ssdiss', $number, $type, $price, $capacity, $status, $description);
                }
                if ($action === 'update') {
                    mysqli_stmt_bind_param($stmt, 'ssdissi', $number, $type, $price, $capacity, $status, $description, $id);
                }
                if (mysqli_stmt_execute($stmt)) {
                    mysqli_stmt_close($stmt);
                    go('rooms');
                }
                $error = 'Không thể lưu phòng. Mã phòng có thể đã được sử dụng.';
                mysqli_stmt_close($stmt);
            }
        } elseif ($action === 'delete') {
            $id = (int)($_POST['id'] ?? 0);
            $stmt = mysqli_prepare($conn, "DELETE FROM rooms WHERE RoomID=?");
            mysqli_stmt_bind_param($stmt, 'i', $id);
            if (mysqli_stmt_execute($stmt)) go('rooms');
            $error = 'Không thể xóa phòng.';
            mysqli_stmt_close($stmt);
        }
    }
}

// Dữ liệu để điền form sửa
$editCustomer = null;
$editRoom = null;
if (isset($_GET['edit']) && $section === 'customers') {
    $id = (int)$_GET['edit'];
    $stmt = mysqli_prepare($conn, "SELECT UserID, FullName, UserName, PhoneNumber, Address, Email FROM users WHERE UserID=? AND RoleID=2");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $editCustomer = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
}
if (isset($_GET['edit']) && $section === 'rooms') {
    $id = (int)$_GET['edit'];
    $stmt = mysqli_prepare($conn, "SELECT * FROM rooms WHERE RoomID=?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $editRoom = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
}

$customers = mysqli_query($conn, "SELECT UserID, FullName, UserName, PhoneNumber, Address, Email FROM users WHERE RoleID=2 ORDER BY UserID DESC");
$rooms = mysqli_query($conn, "SELECT * FROM rooms ORDER BY RoomID DESC");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Quản lý khách hàng & phòng - Hotel Luxury</title>
<link rel="stylesheet" href="admin_crud.css">
</head>
<body>
<div class="layout">
    <aside class="sidebar">
        <div class="brand">HOTEL <span>LUXURY</span></div>
        <p class="menu-label">ADMIN MENU</p>
        <a href="admin.php">🏠 Admin Dashboard</a>
        <a class="<?= $section === 'customers' ? 'active' : '' ?>" href="?section=customers">👥 Quản lý khách hàng</a>
        <a class="<?= $section === 'rooms' ? 'active' : '' ?>" href="?section=rooms">🛏️ Quản lý phòng</a>
        <div class="sidebar-bottom"><a href="homepage.php">🌐 Về trang chủ</a></div>
    </aside>

    <main class="main">
        <header class="topbar">
            <div><h1>Quản lý dữ liệu</h1><p>Thêm, xem, sửa và xóa khách hàng hoặc phòng khách sạn.</p></div>
            <div class="admin-tag">Administrator</div>
        </header>

        <nav class="tabs">
            <a class="<?= $section === 'customers' ? 'selected' : '' ?>" href="?section=customers">👥 Khách hàng</a>
            <a class="<?= $section === 'rooms' ? 'selected' : '' ?>" href="?section=rooms">🛏️ Phòng khách sạn</a>
        </nav>

        <?php if ($error !== ''): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>

        <?php if ($section === 'customers'): ?>
        <section class="panel">
            <div class="panel-heading"><div><h2><?= $editCustomer ? 'Cập nhật khách hàng' : 'Thêm khách hàng mới' ?></h2><p>Quản lý tài khoản khách hàng (RoleID = 2).</p></div></div>
            <form method="post" class="form-grid">
                <input type="hidden" name="section" value="customers">
                <input type="hidden" name="action" value="<?= $editCustomer ? 'update' : 'create' ?>">
                <input type="hidden" name="id" value="<?= e($editCustomer['UserID'] ?? '') ?>">
                <label>Họ và tên<input name="FullName" maxlength="100" required value="<?= e($editCustomer['FullName'] ?? '') ?>"></label>
                <label>Tên đăng nhập<input name="UserName" maxlength="100" required value="<?= e($editCustomer['UserName'] ?? '') ?>"></label>
                <label>Email<input type="email" name="Email" required value="<?= e($editCustomer['Email'] ?? '') ?>"></label>
                <label>Số điện thoại<input name="PhoneNumber" value="<?= e($editCustomer['PhoneNumber'] ?? '') ?>"></label>
                <label>Địa chỉ<input name="Address" value="<?= e($editCustomer['Address'] ?? '') ?>"></label>
                <label>Mật khẩu <?= $editCustomer ? '<small>(để trống nếu không đổi)</small>' : '' ?><input type="password" name="Password" <?= $editCustomer ? '' : 'required minlength="6"' ?> placeholder="<?= $editCustomer ? 'Không bắt buộc' : 'Ít nhất 6 ký tự' ?>"></label>
                <div class="form-actions">
                    <button class="btn primary" type="submit"><?= $editCustomer ? 'Lưu thay đổi' : 'Thêm khách hàng' ?></button>
                    <?php if ($editCustomer): ?><a class="btn secondary" href="?section=customers">Hủy sửa</a><?php endif; ?>
                </div>
            </form>
        </section>

        <section class="panel">
            <div class="panel-heading"><div><h2>Danh sách khách hàng</h2><p><?= mysqli_num_rows($customers) ?> khách hàng</p></div></div>
            <div class="table-wrap"><table><thead><tr><th>ID</th><th>Họ tên</th><th>Tên đăng nhập</th><th>Email</th><th>Điện thoại</th><th>Địa chỉ</th><th>Thao tác</th></tr></thead><tbody>
            <?php if (mysqli_num_rows($customers)): while ($c = mysqli_fetch_assoc($customers)): ?>
                <tr><td>#<?= e($c['UserID']) ?></td><td><strong><?= e($c['FullName']) ?></strong></td><td><?= e($c['UserName']) ?></td><td><?= e($c['Email']) ?></td><td><?= e($c['PhoneNumber']) ?></td><td><?= e($c['Address']) ?></td><td class="actions"><a class="btn small edit" href="?section=customers&edit=<?= (int)$c['UserID'] ?>">Sửa</a><form method="post" onsubmit="return confirm('Bạn chắc chắn muốn xóa khách hàng này?')"><input type="hidden" name="section" value="customers"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$c['UserID'] ?>"><button class="btn small delete" type="submit">Xóa</button></form></td></tr>
            <?php endwhile; else: ?><tr><td colspan="7" class="empty">Chưa có khách hàng.</td></tr><?php endif; ?>
            </tbody></table></div>
        </section>

        <?php else: ?>
        <section class="panel">
            <div class="panel-heading"><div><h2><?= $editRoom ? 'Cập nhật phòng' : 'Thêm phòng mới' ?></h2><p>Quản lý số phòng, loại phòng, giá và tình trạng.</p></div></div>
            <form method="post" class="form-grid">
                <input type="hidden" name="section" value="rooms"><input type="hidden" name="action" value="<?= $editRoom ? 'update' : 'create' ?>"><input type="hidden" name="id" value="<?= e($editRoom['RoomID'] ?? '') ?>">
                <label>Mã / số phòng<input name="RoomNumber" required value="<?= e($editRoom['RoomNumber'] ?? '') ?>" placeholder="Ví dụ: 101"></label>
                <label>Loại phòng<select name="RoomType" required><?php foreach (['Standard','Superior','Deluxe','Suite','Family'] as $type): ?><option value="<?= $type ?>" <?= (($editRoom['RoomType'] ?? '') === $type) ? 'selected' : '' ?>><?= $type ?></option><?php endforeach; ?></select></label>
                <label>Giá mỗi đêm (VNĐ)<input type="number" name="Price" min="0" step="1000" required value="<?= e($editRoom['Price'] ?? '0') ?>"></label>
                <label>Sức chứa (người)<input type="number" name="Capacity" min="1" max="20" required value="<?= e($editRoom['Capacity'] ?? '2') ?>"></label>
                <label>Trạng thái<select name="Status"><?php foreach (['Available'=>'Còn trống','Occupied'=>'Đang sử dụng','Maintenance'=>'Bảo trì'] as $value=>$label): ?><option value="<?= $value ?>" <?= (($editRoom['Status'] ?? 'Available') === $value) ? 'selected' : '' ?>><?= $label ?></option><?php endforeach; ?></select></label>
                <label class="wide">Mô tả<textarea name="Description" rows="3"><?= e($editRoom['Description'] ?? '') ?></textarea></label>
                <div class="form-actions"><button class="btn primary" type="submit"><?= $editRoom ? 'Lưu thay đổi' : 'Thêm phòng' ?></button><?php if ($editRoom): ?><a class="btn secondary" href="?section=rooms">Hủy sửa</a><?php endif; ?></div>
            </form>
        </section>
        <section class="panel">
            <div class="panel-heading"><div><h2>Danh sách phòng</h2><p><?= mysqli_num_rows($rooms) ?> phòng</p></div></div>
            <div class="table-wrap"><table><thead><tr><th>ID</th><th>Số phòng</th><th>Loại phòng</th><th>Giá / đêm</th><th>Sức chứa</th><th>Trạng thái</th><th>Mô tả</th><th>Thao tác</th></tr></thead><tbody>
            <?php if (mysqli_num_rows($rooms)): while ($r = mysqli_fetch_assoc($rooms)): ?>
                <tr><td>#<?= e($r['RoomID']) ?></td><td><strong><?= e($r['RoomNumber']) ?></strong></td><td><?= e($r['RoomType']) ?></td><td><?= number_format((float)$r['Price'], 0, ',', '.') ?> đ</td><td><?= e($r['Capacity']) ?></td><td><span class="status <?= strtolower(e($r['Status'])) ?>"><?= $r['Status']==='Available'?'Còn trống':($r['Status']==='Occupied'?'Đang sử dụng':'Bảo trì') ?></span></td><td><?= e($r['Description']) ?></td><td class="actions"><a class="btn small edit" href="?section=rooms&edit=<?= (int)$r['RoomID'] ?>">Sửa</a><form method="post" onsubmit="return confirm('Bạn chắc chắn muốn xóa phòng này?')"><input type="hidden" name="section" value="rooms"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$r['RoomID'] ?>"><button class="btn small delete" type="submit">Xóa</button></form></td></tr>
            <?php endwhile; else: ?><tr><td colspan="8" class="empty">Chưa có phòng. Hãy thêm phòng ở biểu mẫu phía trên.</td></tr><?php endif; ?>
            </tbody></table></div>
        </section>
        <?php endif; ?>
        <footer>© 2026 HOTEL LUXURY - Admin Management</footer>
    </main>
</div>
</body>
</html>
