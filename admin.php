<?php
session_start();

if (!isset($_SESSION['CustomerID']) ||
    (int)$_SESSION['RoleID'] !== 1) {

    header("Location: login.php");
    exit();
}
?>

<?php
session_start();

include 'hotel_db.php';

$message = "";

// Xử lý xác nhận hoặc từ chối đặt phòng
if (isset($_POST['update_status'])) {

    $id = (int)$_POST['booking_id'];
    $status = $_POST['status'];

    if (in_array($status, ['Confirmed', 'Rejected'], true)) {

        $sql = "UPDATE bookings SET Status = ? WHERE BookingID = ?";
        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param($stmt, "si", $status, $id);

        if (mysqli_stmt_execute($stmt)) {
            $message = "Cập nhật đơn đặt phòng thành công!";
        } else {
            $message = "Không thể cập nhật đơn đặt phòng!";
        }

        mysqli_stmt_close($stmt);
    }
}

// Hàm lấy số lượng
function getCount($conn, $sql) {
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        die("Lỗi SQL: " . mysqli_error($conn));
    }

    $row = mysqli_fetch_assoc($result);
    return $row['total'];
}

// Thống kê
$totalBookings = getCount(
    $conn,
    "SELECT COUNT(*) AS total FROM bookings"
);

$pendingBookings = getCount(
    $conn,
    "SELECT COUNT(*) AS total FROM bookings WHERE Status = 'Pending'"
);

$confirmedBookings = getCount(
    $conn,
    "SELECT COUNT(*) AS total FROM bookings WHERE Status = 'Confirmed'"
);

$rejectedBookings = getCount(
    $conn,
    "SELECT COUNT(*) AS total FROM bookings WHERE Status = 'Rejected'"
);

// Danh sách đặt phòng
$sql = "SELECT * FROM bookings ORDER BY CreatedAt DESC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Lỗi lấy danh sách: " . mysqli_error($conn));
}

function e($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard - Hotel Luxury</title>

    <link rel="stylesheet" href="admin.css">
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <div class="logo">
        HOTEL <span>LUXURY</span>
    </div>

    <p class="menu-title">MAIN MENU</p>

    <a href="admin.php" class="active">
        🏠 Dashboard
    </a>

    <a href="#bookings">
        📋 Quản lý đặt phòng
    </a>

    <a href="#customers">
        👥 Khách hàng đặt phòng
    </a>

    <a href="admin_management.php?section=customers">
        ⚙️ CRUD khách hàng
    </a>

    <a href="admin_management.php?section=rooms">
        🛏️ CRUD phòng
    </a>

    <a href="homepage.php#booking">
        ➕ Đặt phòng
    </a>

    <div class="sidebar-bottom">
        <a href="homepage.php">
            🌐 Về trang chủ
        </a>

        <a href="login.php">
            🚪 Đăng xuất
        </a>
    </div>

</div>

<!-- MAIN CONTENT -->
<div class="main">

    <!-- TOPBAR -->
    <div class="topbar">

        <div>
            <h1>Dashboard</h1>
            <p>Chào mừng đến với hệ thống quản lý khách sạn</p>
        </div>

        <div class="admin-profile">
            <div class="avatar">A</div>
            <div>
                <b>Administrator</b>
                <small>Quản trị viên</small>
            </div>
        </div>

    </div>

    <?php if ($message != "") { ?>
        <div class="message">
            <?php echo e($message); ?>
        </div>
    <?php } ?>

    <!-- STATISTICS -->
    <div class="stats">

        <div class="stat-card blue">
            <div class="stat-icon">📋</div>
            <h3>Tổng đặt phòng</h3>
            <h2><?php echo $totalBookings; ?></h2>
        </div>

        <div class="stat-card orange">
            <div class="stat-icon">⏳</div>
            <h3>Chờ xác nhận</h3>
            <h2><?php echo $pendingBookings; ?></h2>
        </div>

        <div class="stat-card green">
            <div class="stat-icon">✓</div>
            <h3>Đã xác nhận</h3>
            <h2><?php echo $confirmedBookings; ?></h2>
        </div>

        <div class="stat-card red">
            <div class="stat-icon">✕</div>
            <h3>Đã từ chối</h3>
            <h2><?php echo $rejectedBookings; ?></h2>
        </div>

    </div>

    <!-- BOOKING TABLE -->
    <div class="content-box" id="bookings">

        <div class="section-header">
            <div>
                <h2>Quản lý đặt phòng</h2>
                <p>Danh sách khách hàng đặt phòng khách sạn</p>
            </div>
        </div>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Khách hàng</th>
                        <th>Số điện thoại</th>
                        <th>Loại phòng</th>
                        <th>Nhận phòng</th>
                        <th>Trả phòng</th>
                        <th>Số khách</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (mysqli_num_rows($result) > 0) { ?>

                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                        <tr>

                            <td>#<?php echo e($row['BookingID']); ?></td>

                            <td>
                                <b><?php echo e($row['FullName']); ?></b>
                                <small class="email">
                                    <?php echo e($row['Email']); ?>
                                </small>
                            </td>

                            <td><?php echo e($row['Phone']); ?></td>

                            <td><?php echo e($row['RoomType']); ?></td>

                            <td><?php echo e($row['CheckIn']); ?></td>

                            <td><?php echo e($row['CheckOut']); ?></td>

                            <td><?php echo e($row['Guests']); ?></td>

                            <td>
                                <span class="status
                                <?php
                                    if ($row['Status'] == 'Pending') echo 'pending';
                                    elseif ($row['Status'] == 'Confirmed') echo 'confirmed';
                                    else echo 'rejected';
                                ?>">
                                    <?php echo e($row['Status']); ?>
                                </span>
                            </td>

                            <td>

                                <?php if ($row['Status'] == 'Pending') { ?>

                                    <form method="POST" class="action-form">

                                        <input type="hidden"
                                               name="booking_id"
                                               value="<?php echo e($row['BookingID']); ?>">

                                        <button type="submit"
                                                name="update_status"
                                                value="1"
                                                class="confirm"
                                                onclick="this.form.status.value='Confirmed'">
                                            ✓
                                        </button>

                                        <button type="submit"
                                                name="update_status"
                                                value="1"
                                                class="reject"
                                                onclick="this.form.status.value='Rejected'">
                                            ✕
                                        </button>

                                        <input type="hidden" name="status" value="">

                                    </form>

                                <?php } else { ?>

                                    <span class="processed">Đã xử lý</span>

                                <?php } ?>

                            </td>

                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="9" class="empty">
                            Chưa có đơn đặt phòng nào!
                        </td>
                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

    <!-- CUSTOMER INFORMATION -->
    <div class="content-box" id="customers">

        <div class="section-header">
            <div>
                <h2>Thông tin khách hàng</h2>
                <p>Thông tin liên hệ của khách đặt phòng</p>
            </div>
        </div>

        <div class="customer-list">

            <?php
            $customerSql = "SELECT * FROM bookings ORDER BY BookingID DESC";
            $customerResult = mysqli_query($conn, $customerSql);

            $shown = 0;

            while ($customer = mysqli_fetch_assoc($customerResult)) {
                if ($shown >= 5) break;
                $shown++;
            ?>

                <div class="customer-item">
                    <div class="customer-avatar">
                        <?php echo e(strtoupper(substr($customer['FullName'], 0, 1))); ?>
                    </div>

                    <div>
                        <b><?php echo e($customer['FullName']); ?></b>
                        <p><?php echo e($customer['Email']); ?></p>
                    </div>

                    <span><?php echo e($customer['Phone']); ?></span>
                </div>

            <?php } ?>

            <?php if ($shown == 0) { ?>
                <p>Chưa có thông tin khách hàng.</p>
            <?php } ?>

        </div>

    </div>

    <footer>
        © 2026 HOTEL LUXURY - Admin Management System
    </footer>

</div>

</body>
</html>
