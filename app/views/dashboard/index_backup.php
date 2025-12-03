<style>
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.stat-card {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    border: 1px solid hsl(var(--border));
    transition: all 0.3s;
}

.stat-card:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transform: translateY(-2px);
}

.stat-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 1rem;
}

.stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.stat-icon.revenue {
    background: hsl(142.1 76.2% 36.3% / 0.1);
    color: hsl(142.1 76.2% 36.3%);
}

.stat-icon.today {
    background: hsl(221.2 83.2% 53.3% / 0.1);
    color: hsl(221.2 83.2% 53.3%);
}

.stat-icon.menu {
    background: hsl(38 92% 50% / 0.1);
    color: hsl(38 92% 50%);
}

.stat-icon.ingredient {
    background: hsl(280 100% 70% / 0.1);
    color: hsl(280 65% 60%);
}

.stat-icon.table {
    background: hsl(199 89% 48% / 0.1);
    color: hsl(199 89% 48%);
}

.stat-icon.order {
    background: hsl(346 77% 50% / 0.1);
    color: hsl(346 77% 50%);
}

.stat-icon.warning {
    background: hsl(25 95% 53% / 0.1);
    color: hsl(25 95% 53%);
}

.stat-label {
    font-size: 0.875rem;
    color: hsl(var(--muted-foreground));
    font-weight: 500;
}

.stat-value {
    font-size: 2rem;
    font-weight: 700;
    color: hsl(var(--foreground));
    margin-top: 0.5rem;
}

.stat-change {
    font-size: 0.875rem;
    margin-top: 0.5rem;
}

.stat-change.positive {
    color: hsl(142.1 76.2% 36.3%);
}

.stat-change.negative {
    color: hsl(0 84.2% 60.2%);
}

.dashboard-section {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    border: 1px solid hsl(var(--border));
    margin-bottom: 1.5rem;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
}

.section-title {
    font-size: 1.25rem;
    font-weight: 600;
}

.quick-actions {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
}

.quick-action-btn {
    padding: 1rem;
    border: 2px solid hsl(var(--border));
    border-radius: 8px;
    background: white;
    cursor: pointer;
    transition: all 0.2s;
    text-align: center;
    text-decoration: none;
    color: inherit;
    display: block;
}

.quick-action-btn:hover {
    border-color: hsl(var(--primary));
    background: hsl(var(--primary) / 0.05);
}

.quick-action-icon {
    font-size: 2rem;
    margin-bottom: 0.5rem;
}

.quick-action-label {
    font-weight: 500;
}
</style>

<!-- Welcome -->
<div class="content-header">
    <h1 class="content-title">Chào mừng, <?= $user['fullname'] ?>! 👋</h1>
    <p class="content-description">Tổng quan hệ thống quản lý nhà hàng</p>
</div>

<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-label">Tổng doanh thu</div>
                <div class="stat-value" id="totalRevenue">0 ₫</div>
            </div>
            <div class="stat-icon revenue">
                <i class="bi bi-currency-dollar"></i>
            </div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-label">Doanh thu hôm nay</div>
                <div class="stat-value" id="todayRevenue">0 ₫</div>
            </div>
            <div class="stat-icon today">
                <i class="bi bi-cash-coin"></i>
            </div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-label">Món ăn</div>
                <div class="stat-value" id="menuItems">0</div>
            </div>
            <div class="stat-icon menu">
                <i class="bi bi-egg-fried"></i>
            </div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-label">Nguyên liệu</div>
                <div class="stat-value" id="ingredients">0</div>
            </div>
            <div class="stat-icon ingredient">
                <i class="bi bi-box-seam"></i>
            </div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-label">Số bàn</div>
                <div class="stat-value" id="tables">0</div>
            </div>
            <div class="stat-icon table">
                <i class="bi bi-table"></i>
            </div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-label">Đơn hàng hôm nay</div>
                <div class="stat-value" id="todayOrders">0</div>
            </div>
            <div class="stat-icon order">
                <i class="bi bi-receipt"></i>
            </div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-label">Đơn đang xử lý</div>
                <div class="stat-value" id="activeOrders">0</div>
            </div>
            <div class="stat-icon order">
                <i class="bi bi-hourglass-split"></i>
            </div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-label">Nguyên liệu sắp hết</div>
                <div class="stat-value" id="lowStock">0</div>
            </div>
            <div class="stat-icon warning">
                <i class="bi bi-exclamation-triangle"></i>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="dashboard-section">
    <div class="section-header">
        <h3 class="section-title">
            <i class="bi bi-lightning"></i> Thao tác nhanh
        </h3>
    </div>
    <div class="quick-actions">
        <a href="<?= BASE_URL ?>/admin/order/create" class="quick-action-btn">
            <div class="quick-action-icon">📝</div>
            <div class="quick-action-label">Tạo đơn hàng</div>
        </a>
        <a href="<?= BASE_URL ?>/admin/menuitem" class="quick-action-btn">
            <div class="quick-action-icon">🍽️</div>
            <div class="quick-action-label">Quản lý món ăn</div>
        </a>
        <a href="<?= BASE_URL ?>/admin/ingredient" class="quick-action-btn">
            <div class="quick-action-icon">📦</div>
            <div class="quick-action-label">Nhập nguyên liệu</div>
        </a>
        <a href="<?= BASE_URL ?>/admin/table" class="quick-action-btn">
            <div class="quick-action-icon">🪑</div>
            <div class="quick-action-label">Quản lý bàn</div>
        </a>
        <a href="<?= BASE_URL ?>/admin/order" class="quick-action-btn">
            <div class="quick-action-icon">📋</div>
            <div class="quick-action-label">Xem đơn hàng</div>
        </a>
        <a href="<?= BASE_URL ?>/admin/user" class="quick-action-btn">
            <div class="quick-action-icon">👥</div>
            <div class="quick-action-label">Quản lý nhân viên</div>
        </a>
    </div>
</div>

<script>
// Format tiền VND
function formatMoney(amount) {
    return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(amount);
}

// Load dashboard stats
async function loadDashboardStats() {
    try {
        const response = await fetch('<?= BASE_URL ?>/dashboard/getStats');
        const data = await response.json();
        
        if (data.success) {
            const stats = data.stats;
            
            document.getElementById('totalRevenue').textContent = formatMoney(stats.total_revenue);
            document.getElementById('todayRevenue').textContent = formatMoney(stats.today_revenue);
            document.getElementById('menuItems').textContent = stats.menu_items;
            document.getElementById('ingredients').textContent = stats.ingredients;
            document.getElementById('tables').textContent = stats.tables;
            document.getElementById('todayOrders').textContent = stats.today_orders;
            document.getElementById('activeOrders').textContent = stats.active_orders;
            document.getElementById('lowStock').textContent = stats.low_stock;
            
            // Highlight warning if low stock
            if (stats.low_stock > 0) {
                document.getElementById('lowStock').parentElement.parentElement.style.borderColor = 'hsl(25 95% 53%)';
            }
        }
    } catch (error) {
        console.error('Error loading stats:', error);
    }
}

// Load stats on page load
document.addEventListener('DOMContentLoaded', loadDashboardStats);

// Auto refresh every 30 seconds
setInterval(loadDashboardStats, 30000);
</script>

.order-panel {
    background: white;
    border-radius: 8px;
    border: 1px solid hsl(var(--border));
    padding: 1.5rem;
    overflow-y: auto;
    position: sticky;
    top: 0;
    height: fit-content;
    max-height: calc(100vh - 180px);
}

.tables-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 1rem;
}

.table-card {
    background: white;
    border: 2px solid hsl(var(--border));
    border-radius: 8px;
    padding: 1.5rem;
    cursor: pointer;
    transition: all 0.2s;
    text-align: center;
}

.table-card:hover {
    border-color: hsl(var(--primary));
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.table-card.selected {
    border-color: hsl(var(--primary));
    background: hsl(var(--primary) / 0.05);
}

.table-card.occupied {
    border-color: hsl(38 92% 50%);
    background: hsl(38 92% 50% / 0.05);
}

.table-number {
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.table-status {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.25rem 0.75rem;
    border-radius: 12px;
    font-size: 0.875rem;
    font-weight: 500;
}

.table-status.free {
    background: hsl(142.1 76.2% 36.3% / 0.1);
    color: hsl(142.1 76.2% 36.3%);
}

.table-status.occupied {
    background: hsl(38 92% 50% / 0.1);
    color: hsl(38 92% 50%);
}

.table-info {
    margin-top: 0.5rem;
    font-size: 0.875rem;
    color: hsl(var(--muted-foreground));
}

.order-header {
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid hsl(var(--border));
}

.order-header h3 {
    font-size: 1.25rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.menu-section {
    margin-bottom: 1.5rem;
}

.menu-section h4 {
    font-size: 1rem;
    font-weight: 600;
    margin-bottom: 0.75rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.menu-items {
    display: grid;
    gap: 0.5rem;
    max-height: 300px;
    overflow-y: auto;
    padding-right: 0.5rem;
}

.menu-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem;
    border: 1px solid hsl(var(--border));
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.2s;
}

.menu-item:hover {
    border-color: hsl(var(--primary));
    background: hsl(var(--primary) / 0.05);
}

.menu-item-info {
    flex: 1;
}

.menu-item-name {
    font-weight: 500;
    margin-bottom: 0.25rem;
}

.menu-item-price {
    color: hsl(var(--primary));
    font-weight: 600;
}

.order-items {
    margin-bottom: 1.5rem;
}

.order-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem;
    border-bottom: 1px solid hsl(var(--border));
}

.order-item-info {
    flex: 1;
}

.order-item-name {
    font-weight: 500;
    margin-bottom: 0.25rem;
}

.order-item-details {
    font-size: 0.875rem;
    color: hsl(var(--muted-foreground));
}

.order-item-actions {
    display: flex;
    gap: 0.5rem;
}

.btn-icon {
    padding: 0.5rem;
    border-radius: 4px;
    border: 1px solid hsl(var(--border));
    background: white;
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
}

.btn-icon:hover {
    background: hsl(var(--muted));
}

.btn-icon.danger:hover {
    background: hsl(0 84.2% 60.2% / 0.1);
    border-color: hsl(0 84.2% 60.2%);
    color: hsl(0 84.2% 60.2%);
}

.order-summary {
    padding: 1rem;
    background: hsl(var(--muted) / 0.3);
    border-radius: 6px;
    margin-bottom: 1rem;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 0.5rem;
}

.summary-row.total {
    font-size: 1.25rem;
    font-weight: 600;
    padding-top: 0.5rem;
    border-top: 2px solid hsl(var(--border));
}

.btn-pay {
    width: 100%;
    padding: 1rem;
    background: hsl(142.1 76.2% 36.3%);
    color: white;
    border: none;
    border-radius: 6px;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.btn-pay:hover {
    background: hsl(142.1 76.2% 30%);
}

.btn-pay:disabled {
    background: hsl(var(--muted));
    cursor: not-allowed;
}

.empty-state {
    text-align: center;
    padding: 3rem 1rem;
    color: hsl(var(--muted-foreground));
}

.empty-state i {
    font-size: 3rem;
    margin-bottom: 1rem;
    display: block;
    opacity: 0.5;
}
</style>

<!-- Welcome -->
<div class="content-header">
    <h1 class="content-title">Quản lý bàn & đơn hàng</h1>
    <p class="content-description">Chọn bàn để xem đơn hàng hoặc thêm món mới</p>
</div>

<div class="dashboard-container">
    <!-- Danh sách bàn -->
    <div class="tables-section">
        <div class="tables-grid" id="tablesGrid">
            <!-- Tables will be loaded here -->
        </div>
    </div>

    <!-- Panel đơn hàng -->
    <div class="order-panel">
        <div id="orderPanel">
            <div class="empty-state">
                <i class="bi bi-table"></i>
                <p>Chọn một bàn để xem đơn hàng</p>
            </div>
        </div>
    </div>
</div>

<script>
let tables = [];
let menuItems = [];
let selectedTable = null;

// Format tiền VND
function formatMoney(amount) {
    return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(amount);
}

// Load danh sách bàn
async function loadTables() {
    try {
        const response = await fetch('/dashboard/getTables');
        const data = await response.json();
        
        if (data.success) {
            tables = data.tables;
            renderTables();
            
            // Tự động chọn bàn đầu tiên nếu có
            if (selectedTable && tables.length > 0) {
                const table = tables.find(t => t.id === selectedTable.id);
                if (table) {
                    selectTable(table);
                }
            }
        }
    } catch (error) {
        console.error('Error loading tables:', error);
    }
}

// Render danh sách bàn
function renderTables() {
    const grid = document.getElementById('tablesGrid');
    grid.innerHTML = '';
    
    tables.forEach(table => {
        const card = document.createElement('div');
        card.className = `table-card ${table.status}`;
        if (selectedTable && selectedTable.id === table.id) {
            card.classList.add('selected');
        }
        
        const orderInfo = table.current_order 
            ? `<div class="table-info">${table.current_order.total_items || 0} món - ${formatMoney(table.current_order.total_amount || 0)}</div>`
            : '';
        
        card.innerHTML = `
            <div class="table-number">Bàn ${table.table_number}</div>
            <div class="table-status ${table.status}">
                <i class="bi bi-circle-fill" style="font-size: 0.5rem;"></i>
                ${table.status === 'free' ? 'Trống' : 'Đang dùng'}
            </div>
            <div class="table-info">Sức chứa: ${table.capacity} người</div>
            ${orderInfo}
        `;
        
        card.onclick = () => selectTable(table);
        grid.appendChild(card);
    });
}

// Chọn bàn
function selectTable(table) {
    selectedTable = table;
    renderTables();
    renderOrderPanel();
}

// Load menu items
async function loadMenuItems() {
    try {
        const response = await fetch('/dashboard/getMenuItems');
        const data = await response.json();
        
        if (data.success) {
            menuItems = data.items;
        }
    } catch (error) {
        console.error('Error loading menu items:', error);
    }
}

// Render panel đơn hàng
function renderOrderPanel() {
    const panel = document.getElementById('orderPanel');
    
    if (!selectedTable) {
        panel.innerHTML = `
            <div class="empty-state">
                <i class="bi bi-table"></i>
                <p>Chọn một bàn để xem đơn hàng</p>
            </div>
        `;
        return;
    }
    
    const order = selectedTable.current_order;
    const hasOrder = order && order.items && order.items.length > 0;
    
    let html = `
        <div class="order-header">
            <h3><i class="bi bi-table"></i> Bàn ${selectedTable.table_number}</h3>
            <div style="color: hsl(var(--muted-foreground)); font-size: 0.875rem;">
                ${order ? order.customer_name : 'Chưa có khách'}
            </div>
        </div>
    `;
    
    // Danh sách món đã order
    if (hasOrder) {
        html += `
            <div class="order-items">
                <h4 style="font-size: 1rem; font-weight: 600; margin-bottom: 0.75rem;">
                    <i class="bi bi-receipt"></i> Đơn hàng
                </h4>
        `;
        
        order.items.forEach(item => {
            html += `
                <div class="order-item">
                    <div class="order-item-info">
                        <div class="order-item-name">${item.menu_name}</div>
                        <div class="order-item-details">
                            ${item.quantity} x ${formatMoney(item.price)} = ${formatMoney(item.quantity * item.price)}
                        </div>
                    </div>
                    <div class="order-item-actions">
                        <button class="btn-icon danger" onclick="removeItem(${item.id})" title="Xóa món">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            `;
        });
        
        html += `</div>`;
        
        // Tổng tiền
        html += `
            <div class="order-summary">
                <div class="summary-row total">
                    <span>Tổng cộng:</span>
                    <span>${formatMoney(order.total_amount)}</span>
                </div>
            </div>
            
            <button class="btn-pay" onclick="payOrder()">
                <i class="bi bi-cash-coin"></i>
                Thanh toán
            </button>
        `;
    } else {
        html += `
            <div style="padding: 1rem; background: hsl(var(--muted) / 0.3); border-radius: 6px; margin-bottom: 1rem; text-align: center;">
                <i class="bi bi-cart-x" style="font-size: 2rem; opacity: 0.5;"></i>
                <p style="margin-top: 0.5rem; color: hsl(var(--muted-foreground));">Chưa có món nào</p>
            </div>
        `;
    }
    
    // Menu để thêm món
    html += `
        <div class="menu-section">
            <h4><i class="bi bi-plus-circle"></i> Thêm món</h4>
            <div class="menu-items">
    `;
    
    menuItems.forEach(item => {
        html += `
            <div class="menu-item" onclick="addItem(${item.id})">
                <div class="menu-item-info">
                    <div class="menu-item-name">${item.name}</div>
                    <div class="menu-item-price">${formatMoney(item.price)}</div>
                </div>
                <i class="bi bi-plus-lg"></i>
            </div>
        `;
    });
    
    html += `
            </div>
        </div>
    `;
    
    panel.innerHTML = html;
}

// Thêm món vào đơn
async function addItem(menuItemId) {
    if (!selectedTable) {
        alert('Vui lòng chọn bàn trước');
        return;
    }
    
    try {
        const response = await fetch('/dashboard/addItem', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                table_id: selectedTable.id,
                menu_item_id: menuItemId,
                quantity: 1
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            // Reload tables để cập nhật đơn hàng
            await loadTables();
        } else {
            alert(data.message || 'Có lỗi xảy ra');
        }
    } catch (error) {
        console.error('Error adding item:', error);
        alert('Có lỗi xảy ra khi thêm món');
    }
}

// Xóa món khỏi đơn
async function removeItem(itemId) {
    if (!confirm('Bạn có chắc muốn xóa món này?')) return;
    
    try {
        const response = await fetch('/dashboard/removeItem', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ item_id: itemId })
        });
        
        const data = await response.json();
        
        if (data.success) {
            await loadTables();
        } else {
            alert(data.message || 'Có lỗi xảy ra');
        }
    } catch (error) {
        console.error('Error removing item:', error);
        alert('Có lỗi xảy ra khi xóa món');
    }
}

// Thanh toán đơn hàng
async function payOrder() {
    if (!selectedTable || !selectedTable.current_order) {
        alert('Không có đơn hàng để thanh toán');
        return;
    }
    
    const order = selectedTable.current_order;
    const confirmMsg = `Xác nhận thanh toán:\n\nBàn ${selectedTable.table_number}\nTổng tiền: ${formatMoney(order.total_amount)}\n\nBạn có chắc chắn?`;
    
    if (!confirm(confirmMsg)) return;
    
    try {
        const response = await fetch('/dashboard/payOrder', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ order_id: order.id })
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert('✅ Thanh toán thành công!\n\nTổng tiền: ' + formatMoney(order.total_amount));
            selectedTable = null;
            await loadTables();
        } else {
            alert(data.message || 'Có lỗi xảy ra');
        }
    } catch (error) {
        console.error('Error paying order:', error);
        alert('Có lỗi xảy ra khi thanh toán');
    }
}

// Load data khi trang load
document.addEventListener('DOMContentLoaded', async () => {
    await loadMenuItems();
    await loadTables();
    
    // Auto refresh mỗi 30 giây
    setInterval(loadTables, 30000);
});
</script>
