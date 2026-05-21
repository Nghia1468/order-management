<?php
// ============================================
// FILE: delete.php
// Xóa đơn hàng theo ID
// Phương thức: DELETE
// Body (JSON): { id }
// Trả về: JSON kết quả xóa
// ============================================
header('Content-Type: application/json; charset=utf-8');
require_once 'db.php';
// --- Chỉ chấp nhận DELETE request ---
if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Chỉ chấp nhận DELETE request']);
    exit();
}
// --- Đọc ID từ request body (JSON) ---
$body = json_decode(file_get_contents('php://input'), true);
$id   = intval($body['id'] ?? 0);
// --- Kiểm tra ID hợp lệ ---
if ($id < 1) {
    echo json_encode(['success' => false, 'message' => 'ID đơn hàng không hợp lệ']);
    exit();
}
// --- Prepared Statement để xóa đơn hàng ---
$stmt = $conn->prepare("DELETE FROM orders WHERE id = ?");
$stmt->bind_param('i', $id);
// --- Thực thi và kiểm tra kết quả ---
if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode(['success' => true, 'message' => 'Xóa đơn hàng thành công!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Không tìm thấy đơn hàng cần xóa']);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Lỗi khi xóa: ' . $stmt->error
    ]);
}
$stmt->close();
$conn->close();
