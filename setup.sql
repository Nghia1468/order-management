-- ============================================
-- FILE: setup.sql
-- Chạy file này trong phpMyAdmin hoặc MySQL CLI
-- để tạo database và bảng orders
-- ============================================

-- Tạo database mới (nếu chưa có)
CREATE DATABASE IF NOT EXISTS order_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

-- Chọn database để làm việc
USE order_db;

-- Xóa bảng cũ nếu tồn tại (để chạy lại từ đầu)
DROP TABLE IF EXISTS orders;

-- Tạo bảng orders
CREATE TABLE orders (
    id          INT AUTO_INCREMENT PRIMARY KEY,   -- Khóa chính tự tăng
    customer    VARCHAR(100) NOT NULL,             -- Tên khách hàng
    product     VARCHAR(150) NOT NULL,             -- Tên sản phẩm
    quantity    INT NOT NULL DEFAULT 1,            -- Số lượng
    price       DECIMAL(15,0) NOT NULL DEFAULT 0, -- Giá tiền (VNĐ)
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP -- Thời gian tạo
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Chèn dữ liệu mẫu để test
INSERT INTO orders (customer, product, quantity, price) VALUES
('Nguyễn Văn An',   'Laptop Dell XPS 15',     1,  28000000),
('Trần Thị Bình',   'iPhone 15 Pro Max',       2,  29900000),
('Lê Văn Cường',    'Tai nghe Sony WH-1000XM5',3,   8500000),
('Phạm Thị Dung',   'Bàn phím cơ Keychron K2', 1,   2800000),
('Hoàng Minh Đức',  'Màn hình LG 27 inch 4K',  1,  12500000);
