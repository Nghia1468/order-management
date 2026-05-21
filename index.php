<?php // Trang quản lý đơn hàng ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Lý Đơn Hàng</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- CSS -->
    <link href="style.css" rel="stylesheet">
</head>
<body>
<!-- Header -->
<header class="topbar">
    <a href="#" class="topbar-brand">
        <div class="brand-icon">📦</div>
        OrderManager
    </a>
    <div class="topbar-right">
        <span class="badge-total" id="totalBadge">Đang tải...</span>
        <span style="font-size:.85rem;color:var(--text-muted)">
            <?= date('d/m/Y') ?>
        </span>
    </div>
</header>
<div class="main-wrapper">
    <!-- Thống kê -->
    <div class="stat-cards">
        <div class="stat-card">
            <div class="stat-icon blue">📋</div>
            <div>
                <div class="stat-label">Tổng đơn hàng</div>
                <div class="stat-value" id="statOrders">—</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green">💰</div>
            <div>
                <div class="stat-label">Tổng doanh thu</div>
                <div class="stat-value" id="statRevenue">—</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon orange">📦</div>
            <div>
                <div class="stat-label">Tổng sản phẩm</div>
                <div class="stat-value" id="statQty">—</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon purple">📊</div>
            <div>
                <div class="stat-label">Giá TB / đơn</div>
                <div class="stat-value" id="statAvg">—</div>
            </div>
        </div>
    </div>
    <!-- Form thêm -->
    <div class="content-card mb-4">
        <div class="card-header-custom">
            <h5><span>➕</span> Thêm đơn hàng mới</h5>
        </div>
        <div class="add-form-section">
            <form id="addForm">
                <div class="row g-3">
                    <div class="col-md-6 col-lg-3">
                        <label class="form-label-custom">Tên khách hàng</label>
                        <input type="text" id="addCustomer" class="form-control"
                            placeholder="VD: Nguyễn Văn An" required maxlength="100">
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <label class="form-label-custom">Tên sản phẩm</label>
                        <input type="text" id="addProduct" class="form-control"
                            placeholder="VD: Laptop Dell XPS" required maxlength="150">
                    </div>
                    <div class="col-md-6 col-lg-2">
                        <label class="form-label-custom">Số lượng</label>
                        <input type="number" id="addQuantity" class="form-control"
                            min="1" max="9999" value="1" required>
                    </div>
                    <div class="col-md-6 col-lg-2">
                        <label class="form-label-custom">Giá tiền</label>
                        <input type="number" id="addPrice" class="form-control"
                            min="0" value="0" required>
                    </div>
                    <div class="col-lg-2 d-flex align-items-end">
                        <button type="submit" id="btnAdd"
                            class="btn-primary-custom w-100">
                            ＋ Thêm
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- Danh sách -->
    <div class="content-card">
        <div class="card-header-custom">
            <h5><span>📋</span> Danh sách đơn hàng</h5>
            <div style="display:flex;gap:12px;flex-wrap:wrap">
                <div class="search-wrapper">
                    <span class="search-icon">🔍</span>
                    <input type="text"
                        id="searchInput"
                        class="form-control"
                        placeholder="Tìm kiếm...">
                </div>
                <button class="btn-outline-custom" onclick="loadOrders()">
                    🔄 Tải lại
                </button>
            </div>
        </div>
        <!-- Bảng -->
        <div class="table-wrapper">
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Khách hàng</th>
                        <th>Sản phẩm</th>
                        <th>Số lượng</th>
                        <th>Đơn giá</th>
                        <th>Thành tiền</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody id="orderTableBody">
                    <tr>
                        <td colspan="7">
                            <div class="loading-overlay">
                                <div class="spinner-border spinner-border-sm text-primary"></div>
                                <span>Đang tải...</span>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- Modal sửa -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">✏️ Chỉnh sửa đơn hàng</h5>
                <button type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>
            </div>
            <div class="modal-body">
                <form id="editForm">
                    <input type="hidden" id="editId">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label-custom">Tên khách hàng</label>
                            <input type="text"
                                id="editCustomer"
                                class="form-control"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">Tên sản phẩm</label>
                            <input type="text"
                                id="editProduct"
                                class="form-control"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">Số lượng</label>
                            <input type="number"
                                id="editQuantity"
                                class="form-control"
                                min="1"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">Giá tiền</label>
                            <input type="number"
                                id="editPrice"
                                class="form-control"
                                min="0"
                                required>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button"
                    class="btn-outline-custom"
                    data-bs-dismiss="modal">
                    Hủy
                </button>
                <button type="button"
                    id="btnUpdate"
                    class="btn-primary-custom"
                    onclick="document.getElementById('editForm').dispatchEvent(new Event('submit'))">
                    💾 Lưu
                </button>
            </div>
        </div>
    </div>
</div>
<!-- Toast -->
<div id="toastContainer" class="toast-container-custom"></div>
<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="app.js"></script>
</body>
</html>