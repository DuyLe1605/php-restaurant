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
