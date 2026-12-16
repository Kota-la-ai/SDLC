<?php
session_start();

if (!isset($_SESSION['CustomerID']) ||
    (int)$_SESSION['RoleID'] !== 2) {

    header("Location: login.php");
    exit();
}
?>

<?php
include 'db.php';

$message = "";

// Kiểm tra kết nối database
if (!$conn) {
    die("Kết nối database thất bại: " . mysqli_connect_error());
}

// Thiết lập bảng mã UTF-8
mysqli_set_charset($conn, "utf8mb4");

// Xử lý đặt phòng
if (isset($_POST['booking'])) {

    // Lấy dữ liệu từ form
    $fullname = trim($_POST['fullname'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $roomtype = trim($_POST['roomtype'] ?? '');
    $checkin = $_POST['checkin'] ?? '';
    $checkout = $_POST['checkout'] ?? '';
    $guests = (int)($_POST['guests'] ?? 0);
    $request = trim($_POST['request'] ?? '');

    // Kiểm tra loại phòng
    $allowedRooms = [
        'Standard',
        'Deluxe',
        'Superior',
        'Suite',
        'Family'
    ];

    // Kiểm tra ngày
    $today = date('Y-m-d');

    $checkinTime = strtotime($checkin);
    $checkoutTime = strtotime($checkout);
    $todayTime = strtotime($today);

    // Validate dữ liệu
    if (
        $fullname == '' ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !preg_match('/^[0-9+\-\s]{9,15}$/', $phone) ||
        !in_array($roomtype, $allowedRooms) ||
        $guests < 1 ||
        $guests > 20 ||
        !$checkinTime ||
        !$checkoutTime ||
        $checkinTime < $todayTime ||
        $checkoutTime <= $checkinTime
    ) {

        $message = "Thông tin đặt phòng không hợp lệ. Vui lòng kiểm tra lại!";

    } else {

        // Câu lệnh SQL thêm dữ liệu
        $sql = "INSERT INTO bookings
        (FullName, Phone, Email, RoomType, CheckIn,
        CheckOut, Guests, SpecialRequest)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        // Chuẩn bị câu lệnh SQL
        $stmt = mysqli_prepare($conn, $sql);

        // Kiểm tra prepare có thành công không
        if (!$stmt) {

            // Ghi lỗi SQL vào log để kiểm tra
            error_log("SQL Prepare Error: " . mysqli_error($conn));

            $message = "Không thể xử lý đặt phòng. Vui lòng kiểm tra lại cấu trúc database!";

        } else {

            // Gắn dữ liệu vào câu lệnh SQL
            mysqli_stmt_bind_param(
                $stmt,
                "ssssssis",
                $fullname,
                $phone,
                $email,
                $roomtype,
                $checkin,
                $checkout,
                $guests,
                $request
            );

            // Thực thi câu lệnh
            if (mysqli_stmt_execute($stmt)) {

                $message = "Đặt phòng thành công! Vui lòng chờ khách sạn xác nhận.";

            } else {

                error_log("SQL Execute Error: " . mysqli_stmt_error($stmt));

                $message = "Đặt phòng thất bại. Vui lòng thử lại!";

            }

            // Đóng câu lệnh
            mysqli_stmt_close($stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Hotel Booking</title>

    <link rel="stylesheet" href="homepage.css">
</head>

<body>

<!-- HEADER -->
<header>

    <div class="logo">
        HOTEL<span> LUXURY</span>
    </div>

    <nav>
        <a href="homepage.php">Trang chủ</a>
        <a href="#booking">Đặt phòng</a>
        <a href="#contact">Liên hệ</a>
    </nav>

</header>


<!-- BANNER -->
<section class="banner">

    <div>
        <h1>ĐẶT PHÒNG KHÁCH SẠN</h1>

        <p>
            Trải nghiệm nghỉ dưỡng tuyệt vời cùng chúng tôi
        </p>
    </div>

</section>


<!-- BOOKING FORM -->
<div class="booking-container" id="booking">

    <div class="booking-title">

        <h2>Thông tin đặt phòng</h2>

        <p>
            Vui lòng điền đầy đủ thông tin bên dưới
        </p>

    </div>


    <!-- THÔNG BÁO -->
    <?php if ($message != "") { ?>

        <div class="message">
            <?php echo htmlspecialchars($message); ?>
        </div>

    <?php } ?>


    <form method="POST" action="">

        <!-- THÔNG TIN KHÁCH HÀNG -->
        <h3>Thông tin khách hàng</h3>

        <div class="form-grid">

            <div class="form-group">

                <label>Họ và tên *</label>

                <input
                    type="text"
                    name="fullname"
                    placeholder="Nhập họ và tên"
                    maxlength="100"
                    required
                    value="<?php echo htmlspecialchars($_POST['fullname'] ?? ''); ?>"
                >

            </div>


            <div class="form-group">

                <label>Số điện thoại *</label>

                <input
                    type="tel"
                    name="phone"
                    placeholder="Nhập số điện thoại"
                    maxlength="20"
                    required
                    value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>"
                >

            </div>


            <div class="form-group">

                <label>Email *</label>

                <input
                    type="email"
                    name="email"
                    placeholder="Nhập email"
                    required
                    value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                >

            </div>


            <div class="form-group">

                <label>Số lượng khách *</label>

                <input
                    type="number"
                    name="guests"
                    min="1"
                    max="20"
                    value="<?php echo htmlspecialchars($_POST['guests'] ?? '1'); ?>"
                    required
                >

            </div>

        </div>


        <!-- THÔNG TIN PHÒNG -->
        <h3>Thông tin phòng</h3>

        <div class="form-grid">

            <div class="form-group">

                <label>Loại phòng *</label>

                <select name="roomtype" required>

                    <option value="">-- Chọn loại phòng --</option>

                    <option value="Standard">Standard Room</option>

                    <option value="Deluxe">Deluxe Room</option>

                    <option value="Superior">Superior Room</option>

                    <option value="Suite">Suite Room</option>

                    <option value="Family">Family Room</option>

                </select>

            </div>


            <div class="form-group">

                <label>Ngày nhận phòng *</label>

                <input
                    type="date"
                    name="checkin"
                    min="<?php echo date('Y-m-d'); ?>"
                    value="<?php echo htmlspecialchars($_POST['checkin'] ?? ''); ?>"
                    required
                >

            </div>


            <div class="form-group">

                <label>Ngày trả phòng *</label>

                <input
                    type="date"
                    name="checkout"
                    min="<?php echo date('Y-m-d'); ?>"
                    value="<?php echo htmlspecialchars($_POST['checkout'] ?? ''); ?>"
                    required
                >

            </div>

        </div>


        <!-- YÊU CẦU ĐẶC BIỆT -->
        <div class="form-group">

            <label>Yêu cầu đặc biệt</label>

            <textarea
                name="request"
                placeholder="Ví dụ: Phòng có ban công, giường đôi..."
            ><?php echo htmlspecialchars($_POST['request'] ?? ''); ?></textarea>

        </div>


        <!-- BUTTON -->
        <button type="submit" name="booking">

            ĐẶT PHÒNG NGAY

        </button>


        <a href="homepage.php" class="back-home">

            ← Quay lại trang chủ

        </a>

    </form>

</div>


<!-- FOOTER -->
<footer id="contact">

    <h2>HOTEL LUXURY</h2>

    <p>Địa chỉ: Hà Nội, Việt Nam</p>

    <p>Hotline: 1900 1234</p>

    <p>Email: hotelluxury@gmail.com</p>

    <p>© 2026 Hotel Luxury. All Rights Reserved.</p>

</footer>

</body>
</html>
