-- Bảng rooms được admin_management.php tự tạo nếu chưa tồn tại.
-- Có thể chạy đoạn SQL này thủ công trong phpMyAdmin nếu muốn:
CREATE TABLE IF NOT EXISTS rooms (
    RoomID INT AUTO_INCREMENT PRIMARY KEY,
    RoomNumber VARCHAR(30) NOT NULL UNIQUE,
    RoomType VARCHAR(50) NOT NULL,
    Price DECIMAL(12,2) NOT NULL DEFAULT 0,
    Capacity INT NOT NULL DEFAULT 1,
    Status ENUM('Available','Occupied','Maintenance') NOT NULL DEFAULT 'Available',
    Description TEXT NULL,
    CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Trang CRUD khách hàng sử dụng bảng users hiện có, với RoleID = 2.
-- Cấu trúc users được tham chiếu theo register.php trong dự án.
