<!-- Table Management View with QR Code -->
<div class="page-header">
    <div>
        <h1 class="page-title">Quản lý Bàn ăn</h1>
        <p class="page-description">Danh sách bàn và mã QR</p>
    </div>
    <div class="page-actions">
        <button class="btn btn-primary" onclick="openAddDialog()">
            <i class="bi bi-plus-lg"></i>
            Thêm bàn mới
        </button>
    </div>
</div>

<!-- Tables Grid -->
<div class="tables-container">
    <div class="row g-4" id="tablesGrid">
        <div class="col-12 text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Đang tải...</span>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="tableModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Thêm bàn mới</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            
            <form id="tableForm" onsubmit="return submitForm(event)">
                <div class="modal-body">
                    <input type="hidden" id="tableId" name="id">
                    
                    <div class="mb-3">
                        <label class="form-label required">Số bàn</label>
                        <input type="text" class="form-control" id="table_number" name="table_number" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label required">Sức chứa (số người)</label>
                        <input type="number" class="form-control" id="capacity" name="capacity" min="1" value="4" required>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-warning" id="regenerateQrBtn" onclick="regenerateQrInEdit()" style="display:none;">
                        <i class="bi bi-arrow-clockwise"></i> Tạo lại QR
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        <span class="btn-text">Lưu</span>
                        <span class="spinner-border spinner-border-sm d-none" id="btnSpinner"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- QR Code Modal -->
<div class="modal fade" id="qrModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Mã QR - Bàn <span id="qrTableNumber"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            
            <div class="modal-body text-center">
                <div class="mb-3">
                    <div id="qrCanvas" class="border rounded d-inline-block" style="padding: 10px;"></div>
                </div>
                
                <div class="alert alert-info">
                    <small>
                        <i class="bi bi-info-circle"></i>
                        Khách quét mã QR này để đặt món tại bàn
                    </small>
                </div>
                
                <div class="mb-3">
                    <label class="form-label small">Link đặt món:</label>
                    <div class="input-group">
                        <input type="text" class="form-control form-control-sm" id="qrUrl" readonly>
                        <button class="btn btn-outline-secondary btn-sm" onclick="copyQrUrl()" title="Copy">
                            <i class="bi bi-clipboard"></i>
                        </button>
                    </div>
                </div>
                
                <div class="text-muted small mb-3">
                    <div>Token: <code id="qrToken"></code></div>
                    <div>Tạo lúc: <span id="qrGeneratedAt"></span></div>
                    <div>Số lần regenerate: <span id="qrRegenerateCount"></span></div>
                </div>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" onclick="downloadQr()">
                    <i class="bi bi-download"></i> Tải xuống
                </button>
                <button type="button" class="btn btn-warning" onclick="regenerateQr()">
                    <i class="bi bi-arrow-clockwise"></i> Tạo lại mã QR
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirm Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title">Xác nhận xóa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            
            <div class="modal-body text-center">
                <div class="mb-3">
                    <i class="bi bi-exclamation-triangle-fill text-danger" style="font-size: 3rem;"></i>
                </div>
                <p>Bạn có chắc chắn muốn xóa bàn <strong id="deleteItemName"></strong>?</p>
            </div>
            
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="button" class="btn btn-danger" onclick="confirmDelete()">
                    <i class="bi bi-trash"></i> Xóa
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Table Orders Modal -->
<div class="modal fade" id="ordersModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-receipt"></i> Đơn hàng - Bàn <span id="ordersTableNumber"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            
            <div class="modal-body" id="ordersContent">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary"></div>
                    <div class="mt-2">Đang tải...</div>
                </div>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>

<style>
.tables-container {
    padding: 1rem 0;
}

.table-card {
    background: white;
    border: 2px solid #e5e7eb;
    border-radius: 12px;
    padding: 1.5rem;
    transition: all 0.2s;
    height: 100%;
}

.table-card:hover {
    border-color: #3b82f6;
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.1);
}

.table-card.status-free {
    border-left: 4px solid #10b981;
}

.table-card.status-occupied {
    border-left: 4px solid #ef4444;
    background: #fef2f2;
}

.table-number {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 0.5rem;
}

.table-capacity {
    color: #6b7280;
    font-size: 0.875rem;
    margin-bottom: 1rem;
}

.table-status {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    border-radius: 9999px;
    font-size: 0.75rem;
    font-weight: 600;
    margin-bottom: 1rem;
}

.table-status.free {
    background: #d1fae5;
    color: #065f46;
}

.table-status.occupied {
    background: #fee2e2;
    color: #991b1b;
}

.table-actions {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.table-actions .btn {
    flex: 1;
    font-size: 0.875rem;
}

.qr-info {
    font-size: 0.75rem;
    color: #6b7280;
    margin-top: 0.5rem;
}

.order-card {
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 1rem;
    margin-bottom: 1rem;
}

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.75rem;
    padding-bottom: 0.75rem;
    border-bottom: 1px solid #e5e7eb;
}

.order-id {
    font-weight: 700;
    color: #1f2937;
}

.order-status {
    display: inline-block;
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    font-size: 0.75rem;
    font-weight: 600;
}

.order-status.pending {
    background: #fef3c7;
    color: #92400e;
}

.order-status.confirmed {
    background: #dbeafe;
    color: #1e40af;
}

.order-status.cooking {
    background: #fed7aa;
    color: #9a3412;
}

.order-status.served {
    background: #d1fae5;
    color: #065f46;
}

.order-item {
    display: flex;
    justify-content: space-between;
    padding: 0.5rem 0;
    border-bottom: 1px solid #f3f4f6;
}

.order-item:last-child {
    border-bottom: none;
}

.order-total {
    display: flex;
    justify-content: space-between;
    padding-top: 0.75rem;
    margin-top: 0.75rem;
    border-top: 2px solid #e5e7eb;
    font-weight: 700;
    font-size: 1.125rem;
    color: #059669;
}

.empty-orders {
    text-align: center;
    padding: 3rem 1rem;
    color: #6b7280;
}

.empty-orders i {
    font-size: 3rem;
    margin-bottom: 1rem;
    display: block;
}
</style>

<!-- QR Code Library -->
<script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js"></script>

<script>
let tableModal, qrModal, deleteModal, ordersModal;
let deleteId = null;
let currentQrData = null;

document.addEventListener('DOMContentLoaded', function() {
    tableModal = new bootstrap.Modal(document.getElementById('tableModal'));
    qrModal = new bootstrap.Modal(document.getElementById('qrModal'));
    deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    ordersModal = new bootstrap.Modal(document.getElementById('ordersModal'));
    
    loadTables();
});

// Load tables
async function loadTables() {
    const grid = document.getElementById('tablesGrid');
    grid.innerHTML = '<div class="col-12 text-center py-5"><div class="spinner-border text-primary"></div></div>';
    
    try {
        const response = await fetch(`${BASE_URL}/admin/table/getData`);
        const result = await response.json();
        
        if (result.success) {
            renderTables(result.data);
        } else {
            grid.innerHTML = `<div class="col-12 text-center text-danger">${result.message}</div>`;
        }
    } catch (error) {
        console.error('Error loading tables:', error);
        grid.innerHTML = '<div class="col-12 text-center text-danger">Có lỗi xảy ra</div>';
    }
}

// Render tables
function renderTables(tables) {
    const grid = document.getElementById('tablesGrid');
    
    if (tables.length === 0) {
        grid.innerHTML = '<div class="col-12 text-center text-muted py-5">Chưa có bàn nào</div>';
        return;
    }
    
    grid.innerHTML = tables.map(table => `
        <div class="col-md-6 col-lg-4">
            <div class="table-card status-${table.status}">
                <div class="table-number">Bàn ${table.table_number}</div>
                <div class="table-capacity">
                    <i class="bi bi-people-fill"></i> ${table.capacity} chỗ
                </div>
                <div class="mb-3">
                    <span class="table-status ${table.status}">
                        ${table.status === 'free' ? 'Trống' : 'Đã đặt'}
                    </span>
                </div>
                
                <div class="table-actions">
                    <button class="btn btn-sm btn-info text-white" onclick="viewTableOrders(${table.id}, '${table.table_number}')" title="Xem đơn hàng">
                        <i class="bi bi-receipt"></i> Đơn hàng
                    </button>
                    <button class="btn btn-sm btn-primary" onclick="showQr(${table.id})" title="Xem QR Code">
                        <i class="bi bi-qr-code"></i> QR
                    </button>
                    <button class="btn btn-sm btn-outline-primary" onclick="editTable(${table.id})" title="Sửa">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-danger" onclick="deleteTable(${table.id}, '${table.table_number}')" title="Xóa">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
                
                ${table.qr_token ? `
                    <div class="qr-info mt-2">
                        <i class="bi bi-shield-check"></i> QR: ${table.qr_regenerate_count || 0} lần regenerate
                    </div>
                ` : ''}
            </div>
        </div>
    `).join('');
}

// Open add dialog
function openAddDialog() {
    document.getElementById('modalTitle').textContent = 'Thêm bàn mới';
    document.getElementById('tableForm').reset();
    document.getElementById('tableId').value = '';
    document.getElementById('regenerateQrBtn').style.display = 'none';
    tableModal.show();
}

// Edit table
async function editTable(id) {
    try {
        const response = await fetch(`${BASE_URL}/admin/table/show/${id}`);
        const result = await response.json();
        
        if (result.success) {
            const table = result.data;
            document.getElementById('modalTitle').textContent = 'Sửa bàn';
            document.getElementById('tableId').value = table.id;
            document.getElementById('table_number').value = table.table_number;
            document.getElementById('capacity').value = table.capacity;
            
            // Show regenerate button if table has QR code
            const regenerateBtn = document.getElementById('regenerateQrBtn');
            if (table.qr_token) {
                regenerateBtn.style.display = 'inline-block';
            } else {
                regenerateBtn.style.display = 'none';
            }
            
            tableModal.show();
        }
    } catch (error) {
        console.error('Error loading table:', error);
        showToast('Có lỗi xảy ra', 'danger');
    }
}

// Submit form
async function submitForm(event) {
    event.preventDefault();
    
    const form = event.target;
    const formData = new FormData(form);
    const id = document.getElementById('tableId').value;
    const url = id 
        ? `${BASE_URL}/admin/table/update/${id}`
        : `${BASE_URL}/admin/table/store`;
    
    try {
        const response = await fetch(url, {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            showToast(result.message, 'success');
            tableModal.hide();
            loadTables();
        } else {
            showToast(result.message, 'danger');
        }
    } catch (error) {
        console.error('Error submitting form:', error);
        showToast('Có lỗi xảy ra', 'danger');
    }
    
    return false;
}

// Show QR Code
async function showQr(id) {
    try {
        const response = await fetch(`${BASE_URL}/admin/table/show/${id}`);
        const result = await response.json();
        
        if (result.success) {
            const table = result.data;
            currentQrData = table;
            
            document.getElementById('qrTableNumber').textContent = table.table_number;
            
            const qrUrl = `${BASE_URL}/customer-order/scan/${table.qr_token}`;
            document.getElementById('qrUrl').value = qrUrl;
            document.getElementById('qrToken').textContent = table.qr_token;
            document.getElementById('qrGeneratedAt').textContent = table.qr_generated_at || 'N/A';
            document.getElementById('qrRegenerateCount').textContent = table.qr_regenerate_count || 0;
            
            // Generate QR Code
            const qrContainer = document.getElementById('qrCanvas');
            qrContainer.innerHTML = '';
            
            const qr = qrcode(0, 'M');
            qr.addData(qrUrl);
            qr.make();
            
            // Create image
            const size = 300;
            const img = document.createElement('img');
            img.src = qr.createDataURL(8, 0);
            img.style.width = size + 'px';
            img.style.height = size + 'px';
            qrContainer.appendChild(img);
            
            qrModal.show();
        }
    } catch (error) {
        console.error('Error showing QR:', error);
        showToast('Có lỗi xảy ra', 'danger');
    }
}

// Regenerate QR Code
async function regenerateQr() {
    if (!currentQrData) return;
    
    if (!confirm('Bạn có chắc muốn tạo lại mã QR? Mã cũ sẽ không còn sử dụng được.')) {
        return;
    }
    
    try {
        const response = await fetch(`${BASE_URL}/admin/table/regenerateQr/${currentQrData.id}`, {
            method: 'POST'
        });
        
        const result = await response.json();
        
        if (result.success) {
            showToast(result.message, 'success');
            
            // Update display
            currentQrData = result.table;
            const qrUrl = result.qr_url;
            document.getElementById('qrUrl').value = qrUrl;
            document.getElementById('qrToken').textContent = result.qr_token;
            document.getElementById('qrGeneratedAt').textContent = result.table.qr_generated_at;
            document.getElementById('qrRegenerateCount').textContent = result.table.qr_regenerate_count;
            
            // Regenerate QR code
            const qrContainer = document.getElementById('qrCanvas');
            qrContainer.innerHTML = '';
            
            const qr = qrcode(0, 'M');
            qr.addData(qrUrl);
            qr.make();
            
            const size = 300;
            const img = document.createElement('img');
            img.src = qr.createDataURL(8, 0);
            img.style.width = size + 'px';
            img.style.height = size + 'px';
            qrContainer.appendChild(img);
            
            loadTables(); // Reload list
        } else {
            showToast(result.message, 'danger');
        }
    } catch (error) {
        console.error('Error regenerating QR:', error);
        showToast('Có lỗi xảy ra', 'danger');
    }
}

// Regenerate QR from Edit Modal
async function regenerateQrInEdit() {
    const tableId = document.getElementById('tableId').value;
    if (!tableId) return;
    
    if (!confirm('Bạn có chắc muốn tạo lại mã QR cho bàn này? Mã QR cũ sẽ không còn hoạt động.')) {
        return;
    }
    
    try {
        const response = await fetch(`${BASE_URL}/admin/table/regenerateQr/${tableId}`, {
            method: 'POST'
        });
        
        const result = await response.json();
        
        if (result.success) {
            showToast(result.message, 'success');
            tableModal.hide();
            loadTables();
        } else {
            showToast(result.message, 'danger');
        }
    } catch (error) {
        console.error('Error regenerating QR:', error);
        showToast('Có lỗi xảy ra', 'danger');
    }
}

// Copy QR URL
function copyQrUrl() {
    const input = document.getElementById('qrUrl');
    input.select();
    document.execCommand('copy');
    showToast('Đã copy link', 'success');
}

// Download QR Code
function downloadQr() {
    const qrContainer = document.getElementById('qrCanvas');
    const img = qrContainer.querySelector('img');
    
    if (img && img.src) {
        const a = document.createElement('a');
        a.href = img.src;
        a.download = `QR_Ban_${currentQrData.table_number}.png`;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        showToast('Đã tải xuống mã QR', 'success');
    } else {
        showToast('Không tìm thấy mã QR', 'danger');
    }
}

// Delete table
function deleteTable(id, name) {
    deleteId = id;
    document.getElementById('deleteItemName').textContent = name;
    deleteModal.show();
}

// Confirm delete
async function confirmDelete() {
    if (!deleteId) return;
    
    try {
        const response = await fetch(`${BASE_URL}/admin/table/delete/${deleteId}`, {
            method: 'POST'
        });
        
        const result = await response.json();
        
        if (result.success) {
            showToast(result.message, 'success');
            deleteModal.hide();
            loadTables();
        } else {
            showToast(result.message, 'danger');
        }
    } catch (error) {
        console.error('Error deleting table:', error);
        showToast('Có lỗi xảy ra', 'danger');
    }
}

// View Table Orders
async function viewTableOrders(tableId, tableNumber) {
    document.getElementById('ordersTableNumber').textContent = tableNumber;
    document.getElementById('ordersContent').innerHTML = `
        <div class="text-center py-5">
            <div class="spinner-border text-primary"></div>
            <div class="mt-2">Đang tải...</div>
        </div>
    `;
    
    ordersModal.show();
    
    try {
        const response = await fetch(`${BASE_URL}/admin/table/getOrders/${tableId}`);
        const result = await response.json();
        
        if (result.success) {
            renderTableOrders(result);
        } else {
            document.getElementById('ordersContent').innerHTML = `
                <div class="alert alert-danger">${result.message}</div>
            `;
        }
    } catch (error) {
        console.error('Error loading orders:', error);
        document.getElementById('ordersContent').innerHTML = `
            <div class="alert alert-danger">Có lỗi xảy ra khi tải đơn hàng</div>
        `;
    }
}

// Render Table Orders
function renderTableOrders(data) {
    const content = document.getElementById('ordersContent');
    
    if (!data.orders || data.orders.length === 0) {
        content.innerHTML = `
            <div class="empty-orders">
                <i class="bi bi-inbox"></i>
                <h5>Chưa có đơn hàng</h5>
                <p class="text-muted">Bàn này chưa có đơn hàng nào</p>
            </div>
        `;
        return;
    }
    
    const statusNames = {
        'pending': 'Chờ xác nhận',
        'confirmed': 'Đã xác nhận',
        'cooking': 'Đang nấu',
        'served': 'Đã phục vụ',
        'completed': 'Hoàn thành',
        'cancelled': 'Đã hủy'
    };
    
    let html = `
        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i>
            Tổng số đơn hàng đang hoạt động: <strong>${data.total_orders}</strong>
        </div>
    `;
    
    data.orders.forEach(order => {
        html += `
            <div class="order-card">
                <div class="order-header">
                    <div>
                        <div class="order-id">Đơn hàng #${order.id}</div>
                        <div class="text-muted small">
                            <i class="bi bi-person"></i> ${order.customer_name} | 
                            <i class="bi bi-clock"></i> ${new Date(order.created_at).toLocaleString('vi-VN')}
                        </div>
                    </div>
                    <span class="order-status ${order.status}">${statusNames[order.status] || order.status}</span>
                </div>
                
                <div class="order-items">
                    ${order.items.map(item => `
                        <div class="order-item">
                            <div>
                                <strong>${item.menu_name}</strong>
                                <span class="text-muted small"> x${item.quantity}</span>
                            </div>
                            <div>${(item.price * item.quantity).toLocaleString('vi-VN')}đ</div>
                        </div>
                    `).join('')}
                </div>
                
                ${order.note ? `
                    <div class="mt-2 small text-muted">
                        <i class="bi bi-chat-left-text"></i> Ghi chú: ${order.note}
                    </div>
                ` : ''}
                
                ${order.payment_time ? `
                    <div class="mt-2">
                        <span class="badge bg-success">
                            <i class="bi bi-check-circle"></i> Đã thanh toán
                        </span>
                        <span class="text-muted small ms-2">${new Date(order.payment_time).toLocaleString('vi-VN')}</span>
                    </div>
                ` : `
                    <div class="mt-2">
                        <span class="badge bg-warning text-dark">
                            <i class="bi bi-clock"></i> Chưa thanh toán
                        </span>
                    </div>
                `}
                
                <div class="order-total">
                    <span>Tổng cộng:</span>
                    <span>${Number(order.total_amount).toLocaleString('vi-VN')}đ</span>
                </div>
            </div>
        `;
    });
    
    content.innerHTML = html;
}

// Toast notification
function showToast(message, type = 'success') {
    // Reuse existing toast or create simple alert
    alert(message);
}
</script>
