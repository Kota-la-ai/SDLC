<?php
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "hotel_db"
);

if (!$conn) {
    die("Lỗi kết nối: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
?>