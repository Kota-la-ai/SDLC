
<?php
session_start();
include("db.php");

$message = "";

if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Tìm tài khoản trong bảng customers
    $sql = "SELECT * FROM customers
            WHERE Username = ? OR Email = ?
            LIMIT 1";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ss",
        $username,
        $username
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if ($user = mysqli_fetch_assoc($result)) {

        // Kiểm tra mật khẩu
        if (password_verify($password, $user['Password'])) {

            // Tạo session mới
            session_regenerate_id(true);

            $_SESSION['CustomerID'] = $user['CustomerID'];
            $_SESSION['FullName'] = $user['FullName'];
            $_SESSION['Username'] = $user['Username'];
            $_SESSION['Email'] = $user['Email'];
            $_SESSION['Avatar'] = $user['Avatar'];
            $_SESSION['RoleID'] = $user['RoleID'];

            // Phân quyền chuyển trang
            if ((int)$user['RoleID'] === 1) {

                // Admin
                header("Location: admin.php");
                exit();

            } elseif ((int)$user['RoleID'] === 2) {

                // Customer
                header("Location: homepage.php");
                exit();

            } else {

                $message = "Tài khoản không có quyền truy cập!";
            }

        } else {

            $message = "Mật khẩu không chính xác!";
        }

    } else {

        $message = "Tài khoản không tồn tại!";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login</title>

    <link rel="stylesheet" href="login.css">
</head>

<body>

<div class="login-container">

    <h2>ĐĂNG NHẬP</h2>

    <?php if (!empty($message)) { ?>
        <p style="color:red;">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <form method="POST" action="">

        <input
            type="text"
            name="username"
            placeholder="Username hoặc Email"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="Password"
            required
        >

        <button type="submit" name="login">
            Login
        </button>

    </form>

    <p>
        Don't have an account?
        <a href="register.php">Register</a>
    </p>

</div>

</body>
</html>
