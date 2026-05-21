<?php
// ============================================
// FILE: fetch.php
// Lấy danh sách tất cả đơn hàng từ database
// Phương thức: GET
// Trả về: JSON array chứa danh sách đơn hàng
// ============================================

// Thiết lập header để trả về JSON và hỗ trợ tiếng Việt
header('Content-Type: application/json; charset=utf-8');

// Kết nối database
require_once 'db.php';

// --- Câu lệnh SQL lấy tất cả đơn hàng, sắp xếp mới nhất lên đầu ---
$sql    = "SELECT id, customer, product, quantity, price, created_at
           FROM orders
           ORDER BY id DESC";

$result = $conn->query($sql);

// --- Kiểm tra lỗi query ---
if (!$result) {
    echo json_encode([
        'success' => false,
        'message' => 'Lỗi truy vấn: ' . $conn->error
    ]);
    exit();
}

// --- Lấy tất cả dòng dữ liệu và đưa vào mảng ---
$orders = [];
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}

// --- Trả về JSON ---
echo json_encode([
    'success' => true,
    'data'    => $orders,
    'total'   => count($orders)   // Tổng số đơn hàng
]);

// Đóng kết nối
$conn->close();
