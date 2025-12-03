<!-- Menu Item Management View -->
<div class="page-header">
    <div>
        <h1 class="page-title">Quản lý Món ăn</h1>
        <p class="page-description">Danh sách món ăn trong thực đơn</p>
    </div>
    <div class="page-actions">
        <button class="btn btn-primary" onclick="openAddDialog()">
            <i class="bi bi-plus-lg"></i>
            Thêm món mới
        </button>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <input type="text" class="form-control" id="searchInput" placeholder="Tìm kiếm món ăn...">
            </div>
            <div class="col-md-3">
                <select class="form-select" id="categoryFilter">
                    <option value="">Tất cả danh mục</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100" onclick="loadMenuItems()">
                    <i class="bi bi-search"></i> Tìm kiếm
                </button>
            </div>
            <div class="col-md-3">
                <button class="btn btn-secondary w-100" onclick="resetFilters()">
                    <i class="bi bi-arrow-clockwise"></i> Reset
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Menu Items Grid -->
<div class="row g-4" id="menuItemsGrid">
    <div class="col-12 text-center py-5">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Đang tải...</span>
        </div>
    </div>
</div>

<!-- Pagination -->
<nav aria-label="Page navigation" class="mt-4">
    <ul class="pagination justify-content-center" id="pagination"></ul>
</nav>

<!-- Add/Edit Modal -->
<div class="modal fade" id="menuItemModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Thêm món mới</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            
            <form id="menuItemForm" onsubmit="return submitForm(event)">
                <div class="modal-body">
                    <input type="hidden" id="itemId" name="id">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="mb-3">Thông tin món ăn</h6>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">Mã món</label>
                                    <input type="text" class="form-control" id="code" name="code" required>
                                    <div class="invalid-feedback" id="codeError"></div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">Tên món</label>
                                    <input type="text" class="form-control" id="name" name="name" required>
                                    <div class="invalid-feedback" id="nameError"></div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Danh mục</label>
                                    <select class="form-select" id="category" name="category">
                                        <option value="">-- Chọn danh mục --</option>
                                    </select>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">Giá bán</label>
                                    <input type="number" class="form-control" id="price" name="price" step="1000" min="0" required>
                                    <div class="invalid-feedback" id="priceError"></div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Mô tả</label>
                                <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Trạng thái</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="available">Còn món</option>
                                    <option value="unavailable">Hết món</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <h6 class="mb-3">Nguyên liệu <span class="text-muted small">(Tùy chọn)</span></h6>
                            
                            <div class="alert alert-info alert-sm">
                                <i class="bi bi-info-circle"></i> Bạn có thể thêm nguyên liệu ngay hoặc sau khi tạo món
                            </div>
                            
                            <div class="mb-3">
                                <input type="text" class="form-control form-control-sm" id="modalIngredientSearch" placeholder="Tìm nguyên liệu...">
                            </div>
                            
                            <div id="modalIngredientsList" style="max-height: 250px; overflow-y: auto; border: 1px solid #dee2e6; border-radius: 6px; padding: 0.5rem;">
                                <div class="text-center text-muted py-3">
                                    <small>Đang tải nguyên liệu...</small>
                                </div>
                            </div>
                            
                            <div id="modalSelectedIngredients" class="mt-3">
                                <!-- Selected ingredients will appear here -->
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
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

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Xác nhận xóa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Bạn có chắc chắn muốn xóa món ăn <strong id="deleteItemName"></strong>?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="button" class="btn btn-danger" onclick="confirmDelete()">Xóa</button>
            </div>
        </div>
    </div>
</div>

<!-- Recipe Management Modal -->
<div class="modal fade" id="recipeModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="recipeModalTitle">Quản lý công thức - <span id="recipeMenuName"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="recipeMenuId">
                
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="mb-3">Danh sách nguyên liệu</h6>
                        <div class="mb-3">
                            <input type="text" class="form-control" id="ingredientSearch" placeholder="Tìm kiếm nguyên liệu...">
                        </div>
                        <div id="ingredientsList" style="max-height: 400px; overflow-y: auto;">
                            <div class="text-center py-4">
                                <div class="spinner-border text-primary"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <h6 class="mb-3">Công thức món ăn</h6>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> Chọn nguyên liệu bên trái và nhập số lượng cần thiết
                        </div>
                        <div id="selectedIngredients" style="max-height: 400px; overflow-y: auto;">
                            <div class="text-center text-muted py-5">
                                <i class="bi bi-basket" style="font-size: 3rem; opacity: 0.3;"></i>
                                <p class="mt-2">Chưa có nguyên liệu nào</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Check availability -->
                <div class="mt-3">
                    <h6>Kiểm tra tồn kho</h6>
                    <div class="row g-2">
                        <div class="col-md-3">
                            <input type="number" class="form-control" id="checkQuantity" value="1" min="1" placeholder="Số phần">
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-primary" onclick="checkAvailability()">
                                <i class="bi bi-search"></i> Kiểm tra
                            </button>
                        </div>
                    </div>
                    <div id="availabilityResult" class="mt-2"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                <button type="button" class="btn btn-primary" onclick="saveRecipe()">
                    <i class="bi bi-save"></i> Lưu công thức
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.menu-item-card {
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 1.5rem;
    transition: all 0.3s;
    height: 100%;
}

.menu-item-card:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transform: translateY(-2px);
}

.menu-item-image {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 8px;
    margin-bottom: 1rem;
    background: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 4rem;
}

.menu-item-name {
    font-size: 1.25rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.menu-item-price {
    color: #198754;
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.menu-item-code {
    color: #6c757d;
    font-size: 0.875rem;
    margin-bottom: 0.5rem;
}

.menu-item-description {
    color: #6c757d;
    font-size: 0.875rem;
    margin-bottom: 1rem;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.menu-item-status {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.875rem;
    font-weight: 500;
}

.status-available {
    background: #d1e7dd;
    color: #0f5132;
}

.status-unavailable {
    background: #f8d7da;
    color: #842029;
}

.menu-item-actions {
    margin-top: 1rem;
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.ingredient-item {
    padding: 0.75rem;
    border: 1px solid #dee2e6;
    border-radius: 6px;
    margin-bottom: 0.5rem;
    cursor: pointer;
    transition: all 0.2s;
}

.ingredient-item:hover {
    border-color: #0d6efd;
    background: #f8f9fa;
}

.ingredient-item.selected {
    border-color: #0d6efd;
    background: #e7f3ff;
}

.ingredient-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.ingredient-name {
    font-weight: 500;
}

.ingredient-stock {
    font-size: 0.875rem;
    color: #6c757d;
}

.ingredient-stock.low {
    color: #dc3545;
    font-weight: 600;
}

.recipe-ingredient {
    padding: 0.75rem;
    border: 1px solid #dee2e6;
    border-radius: 6px;
    margin-bottom: 0.5rem;
    background: white;
}

.recipe-ingredient-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.5rem;
}

.qty-control {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.qty-control input {
    width: 80px;
    text-align: center;
}

.modal-ingredient-item {
    padding: 0.5rem;
    border: 1px solid #dee2e6;
    border-radius: 4px;
    margin-bottom: 0.25rem;
    cursor: pointer;
    transition: all 0.2s;
    font-size: 0.875rem;
}

.modal-ingredient-item:hover {
    border-color: #0d6efd;
    background: #f8f9fa;
}

.modal-ingredient-item.selected {
    border-color: #0d6efd;
    background: #e7f3ff;
}

.modal-selected-ingredient {
    padding: 0.5rem;
    border: 1px solid #dee2e6;
    border-radius: 4px;
    margin-bottom: 0.5rem;
    background: white;
    font-size: 0.875rem;
}

.modal-ingredient-qty {
    display: flex;
    align-items: center;
    gap: 0.25rem;
    margin-top: 0.25rem;
}

.modal-ingredient-qty input {
    width: 60px;
    text-align: center;
    font-size: 0.875rem;
}

.alert-sm {
    padding: 0.5rem;
    font-size: 0.875rem;
}
</style>

<script>
let currentPage = 1;
let currentSearch = '';
let currentCategory = '';
let menuItemModal = null;
let deleteModal = null;
let recipeModal = null;
let deleteItemId = null;
let allIngredients = [];
let selectedRecipe = {};
let modalIngredients = [];
let modalSelectedIngredients = {};

document.addEventListener('DOMContentLoaded', function() {
    menuItemModal = new bootstrap.Modal(document.getElementById('menuItemModal'));
    deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    recipeModal = new bootstrap.Modal(document.getElementById('recipeModal'));
    
    loadMenuItems();
    loadCategories();
    
    // Search on enter
    document.getElementById('searchInput').addEventListener('keyup', function(e) {
        if (e.key === 'Enter') {
            loadMenuItems();
        }
    });
    
    // Ingredient search
    document.getElementById('ingredientSearch')?.addEventListener('keyup', function(e) {
        filterIngredients(e.target.value);
    });
    
    // Modal ingredient search
    document.getElementById('modalIngredientSearch')?.addEventListener('keyup', function(e) {
        filterModalIngredients(e.target.value);
    });
});

async function loadMenuItems() {
    const grid = document.getElementById('menuItemsGrid');
    grid.innerHTML = '<div class="col-12 text-center py-5"><div class="spinner-border text-primary"></div></div>';
    
    currentSearch = document.getElementById('searchInput').value;
    currentCategory = document.getElementById('categoryFilter').value;
    
    const params = new URLSearchParams({
        page: currentPage,
        search: currentSearch,
        category: currentCategory
    });
    
    try {
        const response = await fetch(`${BASE_URL}/admin/menuitem/getData?${params}`);
        const result = await response.json();
        
        if (result.success) {
            renderMenuItems(result.data);
            renderPagination(result.pagination);
        } else {
            grid.innerHTML = '<div class="col-12 text-center text-danger">Có lỗi xảy ra</div>';
        }
    } catch (error) {
        console.error('Error loading menu items:', error);
        grid.innerHTML = '<div class="col-12 text-center text-danger">Không thể tải dữ liệu</div>';
    }
}

function renderMenuItems(items) {
    const grid = document.getElementById('menuItemsGrid');
    
    if (items.length === 0) {
        grid.innerHTML = '<div class="col-12 text-center text-muted py-5">Không có món ăn nào</div>';
        return;
    }
    
    grid.innerHTML = items.map(item => `
        <div class="col-md-6 col-lg-4">
            <div class="menu-item-card">
                <div class="menu-item-image">🍽️</div>
                <div class="menu-item-name">${item.name}</div>
                <div class="menu-item-code">Mã: ${item.code}</div>
                <div class="menu-item-price">${parseInt(item.price).toLocaleString()} đ</div>
                ${item.description ? `<div class="menu-item-description">${item.description}</div>` : ''}
                <div class="menu-item-status ${item.status === 'available' ? 'status-available' : 'status-unavailable'}">
                    ${item.status === 'available' ? 'Còn món' : 'Hết món'}
                </div>
                <div class="menu-item-actions">
                    <button class="btn btn-sm btn-info" onclick="manageRecipe(${item.id}, '${item.name}')" title="Quản lý công thức">
                        <i class="bi bi-list-check"></i> Công thức
                    </button>
                    <button class="btn btn-sm btn-primary" onclick="editItem(${item.id})">
                        <i class="bi bi-pencil"></i> Sửa
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="deleteItem(${item.id}, '${item.name}')">
                        <i class="bi bi-trash"></i> Xóa
                    </button>
                </div>
            </div>
        </div>
    `).join('');
}

function renderPagination(pagination) {
    const paginationEl = document.getElementById('pagination');
    
    if (pagination.total_pages <= 1) {
        paginationEl.innerHTML = '';
        return;
    }
    
    let html = '';
    
    // Previous
    html += `<li class="page-item ${pagination.current_page === 1 ? 'disabled' : ''}">
        <a class="page-link" href="#" onclick="changePage(${pagination.current_page - 1}); return false;">Trước</a>
    </li>`;
    
    // Pages
    for (let i = 1; i <= pagination.total_pages; i++) {
        if (i === 1 || i === pagination.total_pages || (i >= pagination.current_page - 2 && i <= pagination.current_page + 2)) {
            html += `<li class="page-item ${i === pagination.current_page ? 'active' : ''}">
                <a class="page-link" href="#" onclick="changePage(${i}); return false;">${i}</a>
            </li>`;
        } else if (i === pagination.current_page - 3 || i === pagination.current_page + 3) {
            html += `<li class="page-item disabled"><a class="page-link">...</a></li>`;
        }
    }
    
    // Next
    html += `<li class="page-item ${pagination.current_page === pagination.total_pages ? 'disabled' : ''}">
        <a class="page-link" href="#" onclick="changePage(${pagination.current_page + 1}); return false;">Sau</a>
    </li>`;
    
    paginationEl.innerHTML = html;
}

function changePage(page) {
    currentPage = page;
    loadMenuItems();
}

async function loadCategories() {
    try {
        const response = await fetch(`${BASE_URL}/admin/menuitem/getCategories`);
        const result = await response.json();
        
        if (result.success) {
            const selects = ['categoryFilter', 'category'];
            selects.forEach(selectId => {
                const select = document.getElementById(selectId);
                const currentValue = select.value;
                const options = selectId === 'categoryFilter' 
                    ? '<option value="">Tất cả danh mục</option>'
                    : '<option value="">-- Chọn danh mục --</option>';
                
                select.innerHTML = options + result.data.map(cat => 
                    `<option value="${cat}">${cat}</option>`
                ).join('');
                
                select.value = currentValue;
            });
        }
    } catch (error) {
        console.error('Error loading categories:', error);
    }
}

function openAddDialog() {
    document.getElementById('modalTitle').textContent = 'Thêm món mới';
    document.getElementById('menuItemForm').reset();
    document.getElementById('itemId').value = '';
    modalSelectedIngredients = {};
    document.getElementById('modalIngredientSearch').value = '';
    clearErrors();
    
    // Load ingredients for the modal
    loadModalIngredients();
    
    menuItemModal.show();
}

async function editItem(id) {
    try {
        const response = await fetch(`${BASE_URL}/admin/menuitem/show/${id}`);
        const result = await response.json();
        
        if (result.success) {
            const item = result.data;
            
            document.getElementById('modalTitle').textContent = 'Sửa món ăn';
            document.getElementById('itemId').value = item.id;
            document.getElementById('code').value = item.code;
            document.getElementById('name').value = item.name;
            document.getElementById('category').value = item.category || '';
            document.getElementById('price').value = item.price;
            document.getElementById('description').value = item.description || '';
            document.getElementById('status').value = item.status || 'available';
            
            modalSelectedIngredients = {};
            document.getElementById('modalIngredientSearch').value = '';
            
            clearErrors();
            
            // Load ingredients and existing recipe
            await loadModalIngredients();
            await loadModalRecipe(id);
            
            menuItemModal.show();
        }
    } catch (error) {
        console.error('Error loading item:', error);
        alert('Không thể tải thông tin món ăn');
    }
}

async function submitForm(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const id = document.getElementById('itemId').value;
    const url = id 
        ? `${BASE_URL}/admin/menuitem/update/${id}`
        : `${BASE_URL}/admin/menuitem/store`;
    
    const submitBtn = document.getElementById('submitBtn');
    const btnText = submitBtn.querySelector('.btn-text');
    const btnSpinner = document.getElementById('btnSpinner');
    
    submitBtn.disabled = true;
    btnText.classList.add('d-none');
    btnSpinner.classList.remove('d-none');
    
    try {
        const response = await fetch(url, {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            // Nếu có nguyên liệu được chọn, lưu công thức
            const menuId = id || result.menu_id; // result.menu_id từ store response
            if (menuId && Object.keys(modalSelectedIngredients).length > 0) {
                await saveModalRecipe(menuId);
            }
            
            alert(result.message);
            menuItemModal.hide();
            loadMenuItems();
        } else {
            if (result.errors) {
                showErrors(result.errors);
            } else {
                alert(result.message);
            }
        }
    } catch (error) {
        console.error('Error submitting form:', error);
        alert('Có lỗi xảy ra');
    } finally {
        submitBtn.disabled = false;
        btnText.classList.remove('d-none');
        btnSpinner.classList.add('d-none');
    }
    
    return false;
}

function deleteItem(id, name) {
    deleteItemId = id;
    document.getElementById('deleteItemName').textContent = name;
    deleteModal.show();
}

async function confirmDelete() {
    try {
        const response = await fetch(`${BASE_URL}/admin/menuitem/delete/${deleteItemId}`, {
            method: 'POST'
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert(result.message);
            deleteModal.hide();
            loadMenuItems();
        } else {
            alert(result.message);
        }
    } catch (error) {
        console.error('Error deleting item:', error);
        alert('Có lỗi xảy ra');
    }
}

function resetFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('categoryFilter').value = '';
    currentSearch = '';
    currentCategory = '';
    currentPage = 1;
    loadMenuItems();
}

function showErrors(errors) {
    clearErrors();
    for (const [field, message] of Object.entries(errors)) {
        const input = document.getElementById(field);
        const errorEl = document.getElementById(field + 'Error');
        if (input && errorEl) {
            input.classList.add('is-invalid');
            errorEl.textContent = message;
        }
    }
}

function clearErrors() {
    document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    document.querySelectorAll('.invalid-feedback').forEach(el => el.textContent = '');
}

// ============ Recipe Management Functions ============

async function loadModalIngredients() {
    try {
        const response = await fetch(`${BASE_URL}/admin/menuitem/getIngredients`);
        const result = await response.json();
        
        if (result.success) {
            modalIngredients = result.data;
            renderModalIngredientsList();
        }
    } catch (error) {
        console.error('Error loading ingredients:', error);
    }
}

function renderModalIngredientsList(searchTerm = '') {
    const container = document.getElementById('modalIngredientsList');
    
    const filtered = searchTerm
        ? modalIngredients.filter(ing => 
            ing.name.toLowerCase().includes(searchTerm.toLowerCase()) ||
            ing.code.toLowerCase().includes(searchTerm.toLowerCase())
          )
        : modalIngredients;
    
    if (filtered.length === 0) {
        container.innerHTML = '<div class="text-center text-muted py-2"><small>Không tìm thấy nguyên liệu</small></div>';
        return;
    }
    
    container.innerHTML = filtered.map(ing => {
        const isSelected = modalSelectedIngredients[ing.id] !== undefined;
        const stockClass = ing.stock_quantity <= ing.min_stock ? 'text-danger' : 'text-muted';
        
        return `
            <div class="modal-ingredient-item ${isSelected ? 'selected' : ''}" onclick="toggleModalIngredient(${ing.id})">
                <div class="d-flex justify-content-between">
                    <div><strong>${ing.name}</strong> <small class="text-muted">${ing.code}</small></div>
                    <small class="${stockClass}">Tồn: ${parseFloat(ing.stock_quantity).toFixed(2)} ${ing.unit || ''}</small>
                </div>
            </div>
        `;
    }).join('');
}

function filterModalIngredients(searchTerm) {
    renderModalIngredientsList(searchTerm);
}

function toggleModalIngredient(ingredientId) {
    if (modalSelectedIngredients[ingredientId]) {
        delete modalSelectedIngredients[ingredientId];
    } else {
        const ing = modalIngredients.find(i => i.id == ingredientId);
        modalSelectedIngredients[ingredientId] = {
            ingredient_id: ingredientId,
            name: ing.name,
            unit: ing.unit,
            stock_quantity: ing.stock_quantity,
            qty: 1
        };
    }
    
    renderModalIngredientsList(document.getElementById('modalIngredientSearch').value);
    renderModalSelectedIngredients();
}

function renderModalSelectedIngredients() {
    const container = document.getElementById('modalSelectedIngredients');
    const items = Object.values(modalSelectedIngredients);
    
    if (items.length === 0) {
        container.innerHTML = '';
        return;
    }
    
    container.innerHTML = `
        <div class="border-top pt-2 mt-2">
            <strong class="d-block mb-2"><small>Nguyên liệu đã chọn (${items.length}):</small></strong>
            ${items.map(item => `
                <div class="modal-selected-ingredient">
                    <div class="d-flex justify-content-between align-items-start">
                        <strong>${item.name}</strong>
                        <button type="button" class="btn btn-sm btn-danger py-0 px-1" onclick="removeModalIngredient(${item.ingredient_id})">
                            <i class="bi bi-x"></i>
                        </button>
                    </div>
                    <div class="modal-ingredient-qty">
                        <label class="mb-0"><small>Số lượng:</small></label>
                        <input type="number" class="form-control form-control-sm" 
                            value="${item.qty}" 
                            min="0.001" 
                            step="0.001"
                            onchange="updateModalIngredientQty(${item.ingredient_id}, this.value)">
                        <small>${item.unit || ''}</small>
                    </div>
                </div>
            `).join('')}
        </div>
    `;
}

function removeModalIngredient(ingredientId) {
    delete modalSelectedIngredients[ingredientId];
    renderModalIngredientsList(document.getElementById('modalIngredientSearch').value);
    renderModalSelectedIngredients();
}

function updateModalIngredientQty(ingredientId, qty) {
    if (modalSelectedIngredients[ingredientId]) {
        modalSelectedIngredients[ingredientId].qty = parseFloat(qty) || 0;
    }
}

async function loadModalRecipe(menuId) {
    try {
        const response = await fetch(`${BASE_URL}/admin/menuitem/getRecipe/${menuId}`);
        const result = await response.json();
        
        if (result.success && result.data.length > 0) {
            modalSelectedIngredients = {};
            result.data.forEach(item => {
                modalSelectedIngredients[item.ingredient_id] = {
                    ingredient_id: item.ingredient_id,
                    name: item.ingredient_name,
                    unit: item.unit,
                    stock_quantity: item.stock_quantity,
                    qty: parseFloat(item.qty)
                };
            });
            
            renderModalIngredientsList();
            renderModalSelectedIngredients();
        }
    } catch (error) {
        console.error('Error loading recipe:', error);
    }
}

async function saveModalRecipe(menuId) {
    const recipeData = Object.values(modalSelectedIngredients).map(item => ({
        ingredient_id: item.ingredient_id,
        qty: item.qty
    }));
    
    if (recipeData.length === 0) {
        return; // No ingredients to save
    }
    
    try {
        const response = await fetch(`${BASE_URL}/admin/menuitem/updateRecipe/${menuId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(recipeData)
        });
        
        const result = await response.json();
        
        if (!result.success) {
            console.error('Error saving recipe:', result.message);
        }
    } catch (error) {
        console.error('Error saving recipe:', error);
    }
}

async function manageRecipe(menuId, menuName) {
    document.getElementById('recipeMenuId').value = menuId;
    document.getElementById('recipeMenuName').textContent = menuName;
    selectedRecipe = {};
    document.getElementById('ingredientSearch').value = '';
    document.getElementById('availabilityResult').innerHTML = '';
    
    // Load ingredients and existing recipe
    await loadIngredientsForRecipe();
    await loadExistingRecipe(menuId);
    
    recipeModal.show();
}

async function loadIngredientsForRecipe() {
    try {
        const response = await fetch(`${BASE_URL}/admin/menuitem/getIngredients`);
        const result = await response.json();
        
        if (result.success) {
            allIngredients = result.data;
            renderIngredientsList();
        }
    } catch (error) {
        console.error('Error loading ingredients:', error);
    }
}

function renderIngredientsList(searchTerm = '') {
    const container = document.getElementById('ingredientsList');
    
    const filtered = searchTerm
        ? allIngredients.filter(ing => 
            ing.name.toLowerCase().includes(searchTerm.toLowerCase()) ||
            ing.code.toLowerCase().includes(searchTerm.toLowerCase())
          )
        : allIngredients;
    
    if (filtered.length === 0) {
        container.innerHTML = '<div class="text-center text-muted py-3">Không tìm thấy nguyên liệu</div>';
        return;
    }
    
    container.innerHTML = filtered.map(ing => {
        const isSelected = selectedRecipe[ing.id] !== undefined;
        const stockClass = ing.stock_quantity <= ing.min_stock ? 'low' : '';
        
        return `
            <div class="ingredient-item ${isSelected ? 'selected' : ''}" onclick="toggleIngredient(${ing.id})">
                <div class="ingredient-info">
                    <div>
                        <div class="ingredient-name">${ing.name}</div>
                        <small class="text-muted">${ing.code}</small>
                    </div>
                    <div class="text-end">
                        <div class="ingredient-stock ${stockClass}">
                            Tồn: ${parseFloat(ing.stock_quantity).toFixed(2)} ${ing.unit || ''}
                        </div>
                    </div>
                </div>
            </div>
        `;
    }).join('');
}

function filterIngredients(searchTerm) {
    renderIngredientsList(searchTerm);
}

function toggleIngredient(ingredientId) {
    if (selectedRecipe[ingredientId]) {
        delete selectedRecipe[ingredientId];
    } else {
        const ing = allIngredients.find(i => i.id == ingredientId);
        selectedRecipe[ingredientId] = {
            ingredient_id: ingredientId,
            name: ing.name,
            unit: ing.unit,
            stock_quantity: ing.stock_quantity,
            qty: 1
        };
    }
    
    renderIngredientsList(document.getElementById('ingredientSearch').value);
    renderSelectedIngredients();
}

function renderSelectedIngredients() {
    const container = document.getElementById('selectedIngredients');
    const items = Object.values(selectedRecipe);
    
    if (items.length === 0) {
        container.innerHTML = `
            <div class="text-center text-muted py-5">
                <i class="bi bi-basket" style="font-size: 3rem; opacity: 0.3;"></i>
                <p class="mt-2">Chưa có nguyên liệu nào</p>
            </div>
        `;
        return;
    }
    
    container.innerHTML = items.map(item => `
        <div class="recipe-ingredient">
            <div class="recipe-ingredient-header">
                <strong>${item.name}</strong>
                <button class="btn btn-sm btn-danger" onclick="removeIngredient(${item.ingredient_id})">
                    <i class="bi bi-x"></i>
                </button>
            </div>
            <div class="qty-control">
                <label class="form-label mb-0">Số lượng:</label>
                <input type="number" class="form-control form-control-sm" 
                    value="${item.qty}" 
                    min="0.001" 
                    step="0.001"
                    onchange="updateIngredientQty(${item.ingredient_id}, this.value)">
                <span>${item.unit || ''}</span>
            </div>
            <small class="text-muted">Tồn kho: ${parseFloat(item.stock_quantity).toFixed(2)} ${item.unit || ''}</small>
        </div>
    `).join('');
}

function removeIngredient(ingredientId) {
    delete selectedRecipe[ingredientId];
    renderIngredientsList(document.getElementById('ingredientSearch').value);
    renderSelectedIngredients();
}

function updateIngredientQty(ingredientId, qty) {
    if (selectedRecipe[ingredientId]) {
        selectedRecipe[ingredientId].qty = parseFloat(qty) || 0;
    }
}

async function loadExistingRecipe(menuId) {
    try {
        const response = await fetch(`${BASE_URL}/admin/menuitem/getRecipe/${menuId}`);
        const result = await response.json();
        
        if (result.success && result.data.length > 0) {
            selectedRecipe = {};
            result.data.forEach(item => {
                selectedRecipe[item.ingredient_id] = {
                    ingredient_id: item.ingredient_id,
                    name: item.ingredient_name,
                    unit: item.unit,
                    stock_quantity: item.stock_quantity,
                    qty: parseFloat(item.qty)
                };
            });
            
            renderIngredientsList();
            renderSelectedIngredients();
        }
    } catch (error) {
        console.error('Error loading recipe:', error);
    }
}

async function saveRecipe() {
    const menuId = document.getElementById('recipeMenuId').value;
    const recipeData = Object.values(selectedRecipe).map(item => ({
        ingredient_id: item.ingredient_id,
        qty: item.qty
    }));
    
    try {
        const response = await fetch(`${BASE_URL}/admin/menuitem/updateRecipe/${menuId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(recipeData)
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert(result.message);
            recipeModal.hide();
        } else {
            alert(result.message);
        }
    } catch (error) {
        console.error('Error saving recipe:', error);
        alert('Có lỗi xảy ra');
    }
}

async function checkAvailability() {
    const menuId = document.getElementById('recipeMenuId').value;
    const quantity = document.getElementById('checkQuantity').value;
    const resultDiv = document.getElementById('availabilityResult');
    
    resultDiv.innerHTML = '<div class="spinner-border spinner-border-sm"></div> Đang kiểm tra...';
    
    try {
        const response = await fetch(`${BASE_URL}/admin/menuitem/checkIngredientAvailability/${menuId}?quantity=${quantity}`);
        const result = await response.json();
        
        if (result.success) {
            let html = '';
            
            if (result.available) {
                html = `<div class="alert alert-success">
                    <i class="bi bi-check-circle"></i> Đủ nguyên liệu để làm <strong>${quantity}</strong> phần món này
                </div>`;
            } else {
                html = `<div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle"></i> <strong>Không đủ nguyên liệu!</strong>
                </div>`;
            }
            
            // Chi tiết từng nguyên liệu
            if (result.ingredients && result.ingredients.length > 0) {
                html += '<table class="table table-sm table-bordered mt-2">';
                html += '<thead><tr><th>Nguyên liệu</th><th>Cần</th><th>Tồn</th><th>Trạng thái</th></tr></thead><tbody>';
                
                result.ingredients.forEach(ing => {
                    const statusClass = ing.is_available == 1 ? 'success' : 'danger';
                    const statusIcon = ing.is_available == 1 ? 'check' : 'x';
                    
                    html += `<tr class="table-${statusClass}">
                        <td>${ing.ingredient_name}</td>
                        <td>${parseFloat(ing.required_quantity).toFixed(2)} ${ing.unit}</td>
                        <td>${parseFloat(ing.stock_quantity).toFixed(2)} ${ing.unit}</td>
                        <td><i class="bi bi-${statusIcon}-circle"></i></td>
                    </tr>`;
                });
                
                html += '</tbody></table>';
            }
            
            resultDiv.innerHTML = html;
        } else {
            resultDiv.innerHTML = `<div class="alert alert-warning">${result.message}</div>`;
        }
    } catch (error) {
        console.error('Error checking availability:', error);
        resultDiv.innerHTML = '<div class="alert alert-danger">Có lỗi xảy ra khi kiểm tra</div>';
    }
}
</script>
