<?php
// ============================================
// FILE: update.php
// Cập nhật thông tin đơn hàng theo ID
// Phương thức: PUT
// Body (JSON): { id, customer, product, quantity, price }
// Trả về: JSON kết quả cập nhật
// ============================================
header('Content-Type: application/json; charset=utf-8');
require_once 'db.php';
// --- Chỉ chấp nhận PUT request ---
if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Chỉ chấp nhận PUT request']);
    exit();
}
// --- Đọc dữ liệu JSON từ request body ---
$body = json_decode(file_get_contents('php://input'), true);
// --- Lấy và kiểm tra dữ liệu ---
$id       = intval($body['id']       ?? 0);
$customer = trim($body['customer']   ?? '');
$product  = trim($body['product']    ?? '');
$quantity = intval($body['quantity'] ?? 0);
$price    = intval($body['price']    ?? 0);
// Validate
if ($id < 1) {
    echo json_encode(['success' => false, 'message' => 'ID đơn hàng không hợp lệ']);
    exit();
}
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
// --- Prepared Statement để cập nhật đơn hàng ---
$stmt = $conn->prepare(
    "UPDATE orders SET customer = ?, product = ?, quantity = ?, price = ? WHERE id = ?"
);
// Gắn dữ liệu vào SQL
$stmt->bind_param('ssiii', $customer, $product, $quantity, $price, $id);

// UPDATE dữ liệu trong MySQL.
if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        // Cập nhật thành công
        echo json_encode(['success' => true, 'message' => 'Cập nhật đơn hàng thành công!']);
    } else {
        // Không tìm thấy đơn hàng với ID này
        echo json_encode(['success' => false, 'message' => 'Không tìm thấy đơn hàng cần cập nhật']);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Lỗi khi cập nhật: ' . $stmt->error
    ]);
}
$stmt->close();
$conn->close();