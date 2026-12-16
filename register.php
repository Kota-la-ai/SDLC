<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="register.css">
</head>

<body>
   <div class="container">

    <h2>ĐĂNG KÝ TÀI KHOẢN</h2>

    <form action="" method="post" enctype="multipart/form-data">

        <!-- Giữ nguyên các input của bạn -->

    </form>

</div>

</div>
    <!-- Form đăng ký tài khoản-->
    <form action="" method="post" enctype="multipart/form-data">

        <input name="FullName" placeholder="Họ tên" required>
        <input name="UserName" placeholder="Tên đăng nhập" required>
        <input name="Password" type="password" placeholder="Mật khẩu" required>
        <input name="PhoneNumber" placeholder="Số điện thoại">
        <input name="Address" type="text">
        <input name="Avatar" type="file">

        <input name="Email" type="email" placeholder="Email" required>




        <!-- <select name="RoleID">
            <option value="2">Khách hàng</option>
            <option value="1">Quản trị viên</option>
        </select> -->


        <button name="register">Đăng ký</button>

    </form>
    <?php
    include("db.php");
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $fullname = $_POST['FullName'];
        $username = $_POST['UserName'];
        $email = $_POST['Email'];
        $phone = $_POST['PhoneNumber'];
        $address = $_POST['Address'];
        $password = password_hash($_POST['Password'], PASSWORD_DEFAULT);
        //$role = $_POST['RoleID'];

        // chú ý nhận dữ liệu kiểu file từ Form
        $avatar = $_FILES['Avatar']['name'];
        //upload file vào thư mục tạm trong htdocs
        $avatar_tmp = $_FILES['Avatar']['tmp_name'];
        //Di chuyển file vào thư mục Image/DemoWebsite (thư mục cần lưu trên host)
        move_uploaded_file($avatar_tmp, "uploads/$avatar");



        //Xây dựng câu truy vấn
        $sql = "INSERT INTO customers
        (FullName, Username, Email, Password, Phone, Address, Avatar, RoleID)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        $role_num = 2;

        mysqli_stmt_bind_param(
            $stmt,
            "sssssssi",
            $fullname,
            $username,
            $email,
            $password,
            $phone,
            $address,
            $avatar,
            $role_num
        );

        $result = mysqli_stmt_execute($stmt);

        if ($result) {
            echo "Đăng ký tài khoản thành công!";
        } else {
            echo "Đăng ký thất bại: " . mysqli_stmt_error($stmt);
        }

        // $result = mysqli_query($conn, $sql);
        // if ($result) {
        //     echo "Đăng ký tài khoản thành công";
        // } else {
        //     echo "Đăng ký tài khoản thất bại";
        // }
    }
    ?>
    <!-- Tạo form có CSS-->
    <!-- user_id đặt tự tăng, ko cần nhập từ form-->
</body>

</html>
