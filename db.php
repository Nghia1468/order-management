<?php
// ============================================
// FILE: db.php
// Kết nối tới cơ sở dữ liệu MySQL
// File này được include vào các file PHP khác
// ============================================
// --- Cấu hình kết nối ---
define('DB_HOST', 'localhost');   // Địa chỉ server MySQL (mặc định XAMPP)
define('DB_USER', 'root');        // Tên đăng nhập MySQL (mặc định XAMPP)
define('DB_PASS', '1234');            // Mật khẩu (XAMPP mặc định để trống)
define('DB_NAME', 'order_db');    // Tên database đã tạo trong setup.sql
// --- Tạo kết nối bằng mysqli ---
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
// --- Thiết lập charset UTF-8 (hỗ trợ tiếng Việt) ---
$conn->set_charset('utf8mb4');
// --- Kiểm tra kết nối ---
if ($conn->connect_error) {
    // Nếu kết nối thất bại → trả về JSON lỗi và dừng script
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Kết nối database thất bại: ' . $conn->connect_error
    ]);
    exit();
}
