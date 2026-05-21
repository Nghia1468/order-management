<?php
// ============================================
// FILE: insert.php
// Thêm đơn hàng mới vào database
// Phương thức: POST
// Body (JSON): { customer, product, quantity, price }
// Trả về: JSON kết quả thêm
// ============================================

header('Content-Type: application/json; charset=utf-8');

require_once 'db.php';

// --- Chỉ chấp nhận POST request ---
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Chỉ chấp nhận POST request']);
    exit();
}

// --- Đọc dữ liệu JSON từ request body ---
// fetch() gửi dữ liệu dạng JSON 
$body = json_decode(file_get_contents('php://input'), true);

// --- Kiểm tra dữ liệu bắt buộc ---
$customer = trim($body['customer'] ?? '');
$product  = trim($body['product']  ?? '');
$quantity = intval($body['quantity'] ?? 0);
$price    = intval($body['price']   ?? 0);

// Validate:
if (empty($customer) || empty($product)) {
    echo json_encode(['success' => false, 'message' => 'Tên khách hàng và sản phẩm không được để trống']);
    exit();
}
if ($quantity < 1) {
    echo json_encode(['success' => false, 'message' => 'Số lượng phải lớn hơn 0']);
    exit();
}
if ($price < 0) {
    echo json_encode(['success' => false, 'message' => 'Giá tiền không hợp lệ']);
    exit();
}

// --- Dùng Prepared Statement để tránh SQL Injection ---
$stmt = $conn->prepare(
    "INSERT INTO orders (customer, product, quantity, price) VALUES (?, ?, ?, ?)"
);

// Bind tham số: s=string, i=integer
$stmt->bind_param('ssii', $customer, $product, $quantity, $price);

// --- Thực thi và trả về kết quả ---
if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'Thêm đơn hàng thành công!',
        'id'      => $stmt->insert_id   // ID của đơn hàng vừa thêm
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Lỗi khi thêm đơn hàng: ' . $stmt->error
    ]);
}

$stmt->close();
$conn->close();
