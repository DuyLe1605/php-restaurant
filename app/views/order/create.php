<!-- Admin Create Order View -->
<div class="page-header">
    <div>
        <h1 class="page-title">Tạo Đơn hàng</h1>
        <p class="page-description">Tạo đơn hàng thủ công cho khách hàng</p>
    </div>
    <div class="page-actions">
        <a href="<?= BASE_URL ?>/admin/order" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i>
            Quay lại
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form id="orderForm">
                    <!-- Chọn bàn -->
                    <div class="mb-4">
                        <label class="form-label required">Chọn bàn</label>
                        <select class="form-select" id="table_id" name="table_id" required>
                            <option value="">-- Chọn bàn --</option>
                        </select>
                        <small class="text-muted">Chỉ hiển thị bàn trống</small>
                    </div>
                    
                    <!-- Tên khách hàng -->
                    <div class="mb-4">
                        <label class="form-label required">Tên khách hàng</label>
                        <input type="text" class="form-control" id="customer_name" name="customer_name" placeholder="Nhập tên khách hàng" required>
                    </div>
                    
                    <!-- Chọn món -->
                    <div class="mb-4">
                        <label class="form-label required">Chọn món ăn</label>
                        <div class="menu-items-grid" id="menuItemsGrid">
                            <div class="text-center py-4">
                                <div class="spinner-border text-primary"></div>
                                <div>Đang tải menu...</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tóm tắt đơn hàng -->
                    <div class="order-summary" id="orderSummary" style="display:none;">
                        <h5>Tóm tắt đơn hàng</h5>
                        <div id="orderItems"></div>
                        <div class="total-price mt-3">
                            <strong>Tổng cộng: <span id="totalPrice">0</span> VNĐ</strong>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary btn-lg" id="submitBtn">
                            <i class="bi bi-check-lg"></i>
                            Tạo đơn hàng
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Hướng dẫn</h5>
                <ol class="small text-muted">
                    <li>Chọn bàn trống từ danh sách</li>
                    <li>Nhập tên khách hàng</li>
                    <li>Chọn món ăn và số lượng</li>
                    <li>Kiểm tra tóm tắt đơn hàng</li>
                    <li>Nhấn "Tạo đơn hàng" để hoàn tất</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<style>
.menu-items-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 1rem;
    max-height: 500px;
    overflow-y: auto;
    padding: 1rem;
    background: #f8f9fa;
    border-radius: 8px;
}

.menu-item-card {
    background: white;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    padding: 1rem;
    cursor: pointer;
    transition: all 0.2s;
}

.menu-item-card:hover {
    border-color: #3b82f6;
    box-shadow: 0 2px 8px rgba(59, 130, 246, 0.1);
}

.menu-item-card.selected {
    border-color: #3b82f6;
    background: #eff6ff;
}

.menu-item-name {
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.menu-item-price {
    color: #059669;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.menu-item-quantity {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-top: 0.5rem;
}

.menu-item-quantity input {
    width: 60px;
    text-align: center;
}

.order-summary {
    background: #f8f9fa;
    padding: 1.5rem;
    border-radius: 8px;
    margin-top: 2rem;
}

.order-item {
    display: flex;
    justify-content: space-between;
    padding: 0.5rem 0;
    border-bottom: 1px solid #e5e7eb;
}

.total-price {
    font-size: 1.25rem;
    color: #059669;
    padding-top: 1rem;
    border-top: 2px solid #059669;
}
</style>

<script>
let selectedItems = {};
let menuItems = [];

document.addEventListener('DOMContentLoaded', function() {
    loadFreeTables();
    loadMenuItems();
    
    document.getElementById('orderForm').addEventListener('submit', submitOrder);
});

// Load bàn trống
async function loadFreeTables() {
    try {
        const response = await fetch(`${BASE_URL}/admin/order/getFreeTables`);
        const result = await response.json();
        
        if (result.success) {
            const select = document.getElementById('table_id');
            select.innerHTML = '<option value="">-- Chọn bàn --</option>';
            
            result.data.forEach(table => {
                const option = document.createElement('option');
                option.value = table.id;
                option.textContent = `Bàn ${table.table_number} (${table.capacity} chỗ)`;
                select.appendChild(option);
            });
        }
    } catch (error) {
        console.error('Error loading tables:', error);
    }
}

// Load menu items
async function loadMenuItems() {
    try {
        const response = await fetch(`${BASE_URL}/admin/order/getMenuItems`);
        const result = await response.json();
        
        if (result.success) {
            menuItems = result.data;
            renderMenuItems();
        }
    } catch (error) {
        console.error('Error loading menu:', error);
    }
}

// Render menu items
function renderMenuItems() {
    const grid = document.getElementById('menuItemsGrid');
    
    if (menuItems.length === 0) {
        grid.innerHTML = '<div class="text-center text-muted">Chưa có món ăn</div>';
        return;
    }
    
    grid.innerHTML = menuItems.map(item => `
        <div class="menu-item-card" data-id="${item.id}">
            <div class="menu-item-name">${item.name}</div>
            <div class="menu-item-price">${parseInt(item.price).toLocaleString()} VNĐ</div>
            <div class="menu-item-quantity" style="display:none;">
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="decreaseQty(${item.id})">-</button>
                <input type="number" class="form-control form-control-sm" id="qty_${item.id}" value="1" min="1" readonly>
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="increaseQty(${item.id})">+</button>
            </div>
        </div>
    `).join('');
    
    // Add click handlers
    document.querySelectorAll('.menu-item-card').forEach(card => {
        card.addEventListener('click', function(e) {
            if (e.target.tagName === 'BUTTON' || e.target.tagName === 'INPUT') return;
            
            const id = parseInt(this.dataset.id);
            toggleItem(id);
        });
    });
}

// Toggle item selection
function toggleItem(id) {
    const card = document.querySelector(`.menu-item-card[data-id="${id}"]`);
    const qtyDiv = card.querySelector('.menu-item-quantity');
    
    if (selectedItems[id]) {
        // Deselect
        delete selectedItems[id];
        card.classList.remove('selected');
        qtyDiv.style.display = 'none';
    } else {
        // Select
        selectedItems[id] = { quantity: 1 };
        card.classList.add('selected');
        qtyDiv.style.display = 'flex';
    }
    
    updateOrderSummary();
}

function increaseQty(id) {
    const input = document.getElementById(`qty_${id}`);
    const qty = parseInt(input.value) + 1;
    input.value = qty;
    selectedItems[id].quantity = qty;
    updateOrderSummary();
}

function decreaseQty(id) {
    const input = document.getElementById(`qty_${id}`);
    const qty = Math.max(1, parseInt(input.value) - 1);
    input.value = qty;
    selectedItems[id].quantity = qty;
    updateOrderSummary();
}

// Update order summary
function updateOrderSummary() {
    const summary = document.getElementById('orderSummary');
    const itemsDiv = document.getElementById('orderItems');
    const totalDiv = document.getElementById('totalPrice');
    
    const items = Object.keys(selectedItems);
    
    if (items.length === 0) {
        summary.style.display = 'none';
        return;
    }
    
    summary.style.display = 'block';
    
    let total = 0;
    let html = '';
    
    items.forEach(id => {
        const item = menuItems.find(m => m.id == id);
        const qty = selectedItems[id].quantity;
        const subtotal = item.price * qty;
        total += subtotal;
        
        html += `
            <div class="order-item">
                <div>${item.name} x ${qty}</div>
                <div>${subtotal.toLocaleString()} VNĐ</div>
            </div>
        `;
    });
    
    itemsDiv.innerHTML = html;
    totalDiv.textContent = total.toLocaleString();
}

// Submit order
async function submitOrder(e) {
    e.preventDefault();
    
    const tableId = document.getElementById('table_id').value;
    const customerName = document.getElementById('customer_name').value.trim();
    
    if (!tableId || !customerName) {
        alert('Vui lòng chọn bàn và nhập tên khách hàng');
        return;
    }
    
    if (Object.keys(selectedItems).length === 0) {
        alert('Vui lòng chọn ít nhất một món');
        return;
    }
    
    // Format items data
    const items = Object.keys(selectedItems).map(id => ({
        menu_item_id: parseInt(id),
        quantity: selectedItems[id].quantity
    }));
    
    const formData = new FormData();
    formData.append('table_id', tableId);
    formData.append('customer_name', customerName);
    formData.append('items', JSON.stringify(items));
    
    const submitBtn = document.getElementById('submitBtn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Đang xử lý...';
    
    try {
        const response = await fetch(`${BASE_URL}/admin/order/store`, {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert(result.message);
            window.location.href = `${BASE_URL}/admin/order`;
        } else {
            alert(result.message);
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Có lỗi xảy ra');
    } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="bi bi-check-lg"></i> Tạo đơn hàng';
    }
}
</script>
