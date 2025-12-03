<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt món - Bàn <?= htmlspecialchars($table['table_number']) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/shadcn.css">
    <style>
        body {
            background: #f5f5f5;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.5rem;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .header-content {
            max-width: 800px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .table-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .customer-name {
            font-size: 1.1rem;
            font-weight: 600;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 1.5rem;
        }
        
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 100px;
        }
        
        .menu-item {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .menu-item:hover {
            box-shadow: 0 4px 16px rgba(0,0,0,0.15);
            transform: translateY(-2px);
        }
        
        .menu-item.selected {
            border: 2px solid #667eea;
            box-shadow: 0 4px 16px rgba(102, 126, 234, 0.3);
        }
        
        .menu-item-name {
            font-size: 1.25rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 0.5rem;
        }
        
        .menu-item-desc {
            color: #6b7280;
            font-size: 0.875rem;
            margin-bottom: 1rem;
        }
        
        .menu-item-price {
            color: #059669;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .quantity-control {
            display: none;
            align-items: center;
            gap: 0.75rem;
            margin-top: 1rem;
        }
        
        .quantity-control.active {
            display: flex;
        }
        
        .qty-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid #667eea;
            background: white;
            color: #667eea;
            font-size: 1.25rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }
        
        .qty-btn:hover {
            background: #667eea;
            color: white;
        }
        
        .qty-input {
            width: 60px;
            text-align: center;
            font-size: 1.25rem;
            font-weight: 700;
            border: none;
            background: #f3f4f6;
            border-radius: 8px;
            padding: 0.5rem;
        }
        
        .cart-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: white;
            padding: 1.5rem;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
            z-index: 99;
        }
        
        .cart-content {
            max-width: 800px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
        }
        
        .cart-summary {
            flex: 1;
        }
        
        .cart-total {
            font-size: 1.5rem;
            font-weight: 700;
            color: #059669;
        }
        
        .cart-count {
            color: #6b7280;
            font-size: 0.875rem;
        }
        
        .btn-order {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 1rem 2rem;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-order:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
        }
        
        .btn-order:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem 1.5rem;
            color: #6b7280;
        }
        
        .empty-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <div class="table-info">
                <div>
                    <div class="customer-name">👋 <?= htmlspecialchars($customerName) ?></div>
                    <div style="font-size: 0.875rem; opacity: 0.9;">Bàn <?= htmlspecialchars($table['table_number']) ?></div>
                </div>
            </div>
            <div style="display: flex; align-items: center; gap: 1rem;">
                <button onclick="viewMyOrders()" style="background: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.5); color: white; padding: 0.5rem 1rem; border-radius: 8px; cursor: pointer;" title="Xem đơn hàng của bạn">
                    <i class="bi bi-receipt"></i>
                    <span style="font-size: 0.75rem; margin-left: 0.25rem;" id="orderBadge"></span>
                </button>
                <div>
                    <i class="bi bi-clock"></i> 
                    <span id="sessionTimer">2:00:00</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="container">
        <h2 style="margin-bottom: 1.5rem; color: #1f2937;">🍽️ Thực đơn</h2>
        
        <?php if (empty($menuItems)): ?>
            <div class="empty-state">
                <div class="empty-icon">📋</div>
                <h3>Chưa có món ăn</h3>
                <p>Vui lòng quay lại sau</p>
            </div>
        <?php else: ?>
            <div class="menu-grid" id="menuGrid">
                <?php foreach ($menuItems as $item): ?>
                    <div class="menu-item" data-id="<?= $item['id'] ?>" data-name="<?= htmlspecialchars($item['name']) ?>" data-price="<?= $item['price'] ?>">
                        <div class="menu-item-name"><?= htmlspecialchars($item['name']) ?></div>
                        <?php if (!empty($item['description'])): ?>
                            <div class="menu-item-desc"><?= htmlspecialchars($item['description']) ?></div>
                        <?php endif; ?>
                        <div class="menu-item-price"><?= number_format($item['price'], 0, ',', '.') ?> đ</div>
                        <div class="quantity-control" data-id="<?= $item['id'] ?>">
                            <button class="qty-btn" onclick="decreaseQty(<?= $item['id'] ?>)">−</button>
                            <input type="text" class="qty-input" id="qty_<?= $item['id'] ?>" value="1" readonly>
                            <button class="qty-btn" onclick="increaseQty(<?= $item['id'] ?>)">+</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="cart-footer" id="cartFooter" style="display: none;">
        <div class="cart-content">
            <div class="cart-summary">
                <div class="cart-total" id="cartTotal">0đ</div>
                <div class="cart-count" id="cartCount">0 món</div>
            </div>
            <button class="btn-order" id="btnOrder" onclick="submitOrder()">
                Đặt món
            </button>
        </div>
    </div>
    
    <!-- Order History Modal -->
    <div id="orderHistoryModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.7); z-index: 1000; overflow-y: auto;">
        <div style="max-width: 600px; margin: 2rem auto; background: white; border-radius: 20px; padding: 2rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                <h3 style="margin: 0; color: #1f2937;">📋 Đơn hàng của bạn</h3>
                <button onclick="closeOrderHistory()" style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: #6b7280;">×</button>
            </div>
            <div id="orderHistoryContent">
                <div style="text-align: center; padding: 2rem;">
                    <div class="spinner-border text-primary"></div>
                    <div style="margin-top: 1rem; color: #6b7280;">Đang tải...</div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
    const BASE_URL = '<?= BASE_URL ?>';
    let selectedItems = {};
    let sessionStartTime = Date.now();
    
    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        // Setup menu item click handlers
        document.querySelectorAll('.menu-item').forEach(item => {
            item.addEventListener('click', function(e) {
                if (e.target.classList.contains('qty-btn') || e.target.classList.contains('qty-input')) {
                    return;
                }
                toggleItem(this);
            });
        });
        
        // Start session timer
        updateTimer();
        setInterval(updateTimer, 1000);
        
        // Load order count
        loadOrderCount();
    });
    
    async function loadOrderCount() {
        try {
            const response = await fetch(`${BASE_URL}/customer-order/myOrders`);
            const result = await response.json();
            
            if (result.success && result.orders.length > 0) {
                document.getElementById('orderBadge').textContent = result.orders.length;
            }
        } catch (error) {
            console.error('Error loading order count:', error);
        }
    }
    
    async function viewMyOrders() {
        const modal = document.getElementById('orderHistoryModal');
        const content = document.getElementById('orderHistoryContent');
        
        modal.style.display = 'block';
        content.innerHTML = `
            <div style="text-align: center; padding: 2rem;">
                <div class="spinner-border text-primary"></div>
                <div style="margin-top: 1rem; color: #6b7280;">Đang tải...</div>
            </div>
        `;
        
        try {
            const response = await fetch(`${BASE_URL}/customer-order/myOrders`);
            const result = await response.json();
            
            if (result.success) {
                if (result.orders.length === 0) {
                    content.innerHTML = `
                        <div style="text-align: center; padding: 3rem; color: #6b7280;">
                            <div style="font-size: 3rem; margin-bottom: 1rem;">📋</div>
                            <p>Bạn chưa có đơn hàng nào</p>
                        </div>
                    `;
                } else {
                    renderOrderHistory(result.orders);
                }
            } else {
                content.innerHTML = `
                    <div class="alert alert-danger">${result.message}</div>
                `;
            }
        } catch (error) {
            console.error('Error:', error);
            content.innerHTML = `
                <div class="alert alert-danger">Không thể tải đơn hàng</div>
            `;
        }
    }
    
    function renderOrderHistory(orders) {
        const content = document.getElementById('orderHistoryContent');
        
        const statusColors = {
            'pending': { bg: '#fef3c7', text: '#92400e', label: 'Chờ xác nhận' },
            'confirmed': { bg: '#dbeafe', text: '#1e40af', label: 'Đã xác nhận' },
            'cooking': { bg: '#fecaca', text: '#991b1b', label: 'Đang nấu' },
            'served': { bg: '#d1fae5', text: '#065f46', label: 'Đã phục vụ' },
            'completed': { bg: '#e5e7eb', text: '#374151', label: 'Hoàn thành' },
            'cancelled': { bg: '#fee2e2', text: '#991b1b', label: 'Đã hủy' }
        };
        
        content.innerHTML = orders.map(order => {
            const status = statusColors[order.status] || statusColors['pending'];
            
            return `
                <div style="background: #f9fafb; border-radius: 12px; padding: 1.5rem; margin-bottom: 1rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                        <div>
                            <div style="font-weight: 600; color: #1f2937;">Đơn #${order.id}</div>
                            <div style="font-size: 0.875rem; color: #6b7280;">${new Date(order.created_at).toLocaleString('vi-VN')}</div>
                        </div>
                        <div style="background: ${status.bg}; color: ${status.text}; padding: 0.5rem 1rem; border-radius: 8px; font-size: 0.875rem; font-weight: 600;">
                            ${status.label}
                        </div>
                    </div>
                    
                    <div style="border-top: 1px solid #e5e7eb; padding-top: 1rem;">
                        ${order.items.map(item => `
                            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                <div style="color: #374151;">
                                    <span style="font-weight: 600;">${item.menu_name}</span>
                                    <span style="color: #6b7280;"> x${item.quantity}</span>
                                </div>
                                <div style="font-weight: 600; color: #059669;">
                                    ${(item.price * item.quantity).toLocaleString('vi-VN')}đ
                                </div>
                            </div>
                        `).join('')}
                    </div>
                    
                    <div style="border-top: 2px solid #e5e7eb; margin-top: 1rem; padding-top: 1rem; display: flex; justify-content: space-between; font-weight: 700;">
                        <span style="color: #1f2937;">Tổng cộng:</span>
                        <span style="color: #059669; font-size: 1.125rem;">${parseInt(order.total_amount).toLocaleString('vi-VN')}đ</span>
                    </div>
                </div>
            `;
        }).join('');
    }
    
    function closeOrderHistory() {
        document.getElementById('orderHistoryModal').style.display = 'none';
    }
    
    function toggleItem(element) {
        const id = parseInt(element.dataset.id);
        const qtyControl = element.querySelector('.quantity-control');
        
        if (selectedItems[id]) {
            // Deselect
            delete selectedItems[id];
            element.classList.remove('selected');
            qtyControl.classList.remove('active');
        } else {
            // Select
            selectedItems[id] = {
                name: element.dataset.name,
                price: parseFloat(element.dataset.price),
                quantity: 1
            };
            element.classList.add('selected');
            qtyControl.classList.add('active');
            document.getElementById(`qty_${id}`).value = 1;
        }
        
        updateCart();
    }
    
    function increaseQty(id) {
        if (selectedItems[id]) {
            selectedItems[id].quantity++;
            document.getElementById(`qty_${id}`).value = selectedItems[id].quantity;
            updateCart();
        }
    }
    
    function decreaseQty(id) {
        if (selectedItems[id]) {
            if (selectedItems[id].quantity > 1) {
                selectedItems[id].quantity--;
                document.getElementById(`qty_${id}`).value = selectedItems[id].quantity;
                updateCart();
            } else {
                // Remove item if quantity becomes 0
                const element = document.querySelector(`.menu-item[data-id="${id}"]`);
                toggleItem(element);
            }
        }
    }
    
    function updateCart() {
        const items = Object.keys(selectedItems);
        const cartFooter = document.getElementById('cartFooter');
        
        if (items.length === 0) {
            cartFooter.style.display = 'none';
            return;
        }
        
        cartFooter.style.display = 'block';
        
        let total = 0;
        let totalQty = 0;
        
        items.forEach(id => {
            const item = selectedItems[id];
            total += item.price * item.quantity;
            totalQty += item.quantity;
        });
        
        document.getElementById('cartTotal').textContent = total.toLocaleString('vi-VN') + 'đ';
        document.getElementById('cartCount').textContent = `${totalQty} món`;
    }
    
    async function submitOrder() {
        const items = Object.keys(selectedItems);
        
        if (items.length === 0) {
            alert('Vui lòng chọn ít nhất một món');
            return;
        }
        
        const btnOrder = document.getElementById('btnOrder');
        btnOrder.disabled = true;
        btnOrder.textContent = 'Đang xử lý...';
        
        const orderItems = items.map(id => ({
            menu_item_id: parseInt(id),
            quantity: selectedItems[id].quantity,
            price: selectedItems[id].price
        }));
        
        try {
            const response = await fetch(`${BASE_URL}/customer-order/place`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    items: orderItems
                })
            });
            
            const result = await response.json();
            
            if (result.success) {
                alert('✅ ' + result.message);
                // Reset cart
                selectedItems = {};
                document.querySelectorAll('.menu-item').forEach(el => {
                    el.classList.remove('selected');
                    el.querySelector('.quantity-control').classList.remove('active');
                });
                updateCart();
                loadOrderCount(); // Reload order count
            } else {
                alert('❌ ' + result.message);
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Có lỗi xảy ra. Vui lòng thử lại.');
        } finally {
            btnOrder.disabled = false;
            btnOrder.textContent = 'Đặt món';
        }
    }
    
    function updateTimer() {
        const elapsed = Date.now() - sessionStartTime;
        const remaining = (2 * 60 * 60 * 1000) - elapsed; // 2 hours
        
        if (remaining <= 0) {
            alert('Phiên đặt món đã hết hạn. Vui lòng quét QR lại.');
            window.location.href = BASE_URL;
            return;
        }
        
        const hours = Math.floor(remaining / (60 * 60 * 1000));
        const minutes = Math.floor((remaining % (60 * 60 * 1000)) / (60 * 1000));
        const seconds = Math.floor((remaining % (60 * 1000)) / 1000);
        
        const timerEl = document.getElementById('sessionTimer');
        timerEl.textContent = `${hours}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        
        // Warning when 5 minutes left
        if (remaining < 5 * 60 * 1000) {
            timerEl.style.color = '#ef4444';
        }
    }
    </script>
</body>
</html>
