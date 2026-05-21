// ==========================
// CRUD ORDER MANAGER
// ==========================

document.addEventListener('DOMContentLoaded', () => {
    loadOrders();

    addForm.addEventListener('submit', handleAdd);
    editForm.addEventListener('submit', handleUpdate);
    searchInput.addEventListener('input', filterTable);
});


// ==========================
// API HELPER
// ==========================
async function api(url, method = 'GET', body = null) {
    const options = {
        method,
        headers: { 'Content-Type': 'application/json' }
    };

    if (body) options.body = JSON.stringify(body);

    const res = await fetch(url, options);
    const data = await res.json();

    if (!data.success) throw new Error(data.message);
    return data;
}
// LOAD ORDERS
async function loadOrders() {
    const tbody = orderTableBody;
    tbody.innerHTML = `
        <tr><td colspan="7" class="text-center p-4">
            <div class="spinner-border spinner-border-sm"></div>
            Đang tải...
        </td></tr>`;
    try {
        const data = await api('fetch.php');
        totalBadge.textContent = `${data.total} đơn hàng`;
        updateStats(data.data);
        renderTable(data.data);
    } catch (err) {
        tbody.innerHTML = `
            <tr><td colspan="7" class="text-danger text-center p-4">
                ${err.message}
            </td></tr>`;
    }
}
// UPDATE STATS
function updateStats(orders) {
    statOrders.textContent = orders.length;
    const revenue = orders.reduce((s, o) => s + o.price * o.quantity, 0);
    const qty     = orders.reduce((s, o) => s + Number(o.quantity), 0);
    const avg     = orders.length ? revenue / orders.length : 0;
    statRevenue.textContent = money(revenue);
    statQty.textContent     = qty;
    statAvg.textContent     = money(avg);
}
// RENDER TABLE
function renderTable(orders) {
    if (!orders.length) {
        orderTableBody.innerHTML = `
            <tr>
                <td colspan="7" class="text-center p-4">
                    Chưa có đơn hàng
                </td>
            </tr>`;
        return;
    }
    orderTableBody.innerHTML = orders.map(o => `
        <tr data-id="${o.id}">
            <td>${o.id}</td>
            <td>${escapeHtml(o.customer)}</td>
            <td>${escapeHtml(o.product)}</td>
            <td>${o.quantity}</td>
            <td>${money(o.price)}</td>
            <td>${money(o.price * o.quantity)}</td>
            <td>
                <button class="btn-edit"
                    onclick="openEditModal(${o.id}, '${escapeJs(o.customer)}', '${escapeJs(o.product)}', ${o.quantity}, ${o.price})">
                    Sửa
                </button>
                <button class="btn-delete"
                    onclick="handleDelete(${o.id})">
                    Xóa
                </button>
            </td>
        </tr>
    `).join('');
}
// ADD
async function handleAdd(e) {
    e.preventDefault();
    const payload = {
        customer: addCustomer.value.trim(),
        product:  addProduct.value.trim(),
        quantity: Number(addQuantity.value),
        price:    Number(addPrice.value)
    };
    try {
        await api('insert.php', 'POST', payload);
        addForm.reset();
        loadOrders();
        toast('Thêm thành công');
    } catch (err) {
        toast(err.message, 'error');
    }
}
// OPEN EDIT MODAL
function openEditModal(id, customer, product, quantity, price) {
    editId.value       = id;
    editCustomer.value = customer;
    editProduct.value  = product;
    editQuantity.value = quantity;
    editPrice.value    = price;
    new bootstrap.Modal(editModal).show();
}
// UPDATE
async function handleUpdate(e) {
    e.preventDefault();
    const payload = {
        id:       Number(editId.value),
        customer: editCustomer.value.trim(),
        product:  editProduct.value.trim(),
        quantity: Number(editQuantity.value),
        price:    Number(editPrice.value)
    };
    try {
        await api('update.php', 'PUT', payload);
        bootstrap.Modal.getInstance(editModal).hide();
        loadOrders();
        toast('Cập nhật thành công');
    } catch (err) {
        toast(err.message, 'error');
    }
}
// DELETE
async function handleDelete(id) {
    if (!confirm('Xóa đơn hàng này?')) return;
    try {
        await api('delete.php', 'DELETE', { id });
        loadOrders();
        toast('Xóa thành công');
    } catch (err) {
        toast(err.message, 'error');
    }
}
// SEARCH
function filterTable() {

    const keyword = searchInput.value.toLowerCase();
    document.querySelectorAll('#orderTableBody tr[data-id]')
        .forEach(row => {
            row.style.display =
                row.textContent.toLowerCase().includes(keyword)
                    ? ''
                    : 'none';
        });
}
// HELPERS
function money(v) {
    return Number(v).toLocaleString('vi-VN') + ' ₫';
}

function escapeHtml(str) {
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}

function escapeJs(str) {
    return String(str)
        .replace(/\\/g, '\\\\')
        .replace(/'/g, "\\'");
}

function toast(message, type = 'success') {
    const div = document.createElement('div');
    div.className = `toast-item ${type}`;
    div.textContent = message;
    toastContainer.appendChild(div);
    setTimeout(() => div.remove(), 3000);
}