<!-- Ingredient Management View -->
<div class="page-header">
    <div>
        <h1 class="page-title">Quản lý Nguyên liệu</h1>
        <p class="page-description">Danh sách nguyên liệu và tồn kho</p>
    </div>
    <div class="page-actions">
        <button class="btn btn-primary" onclick="openAddDialog()">
            <i class="bi bi-plus-lg"></i>
            Thêm nguyên liệu
        </button>
    </div>
</div>

<!-- Filters & Search -->
<div class="card mb-4">
    <div class="card-body">
        <div class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label text-muted small mb-1">Tìm kiếm</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" id="searchInput" placeholder="Tìm theo tên, mã nguyên liệu...">
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label text-muted small mb-1">Danh mục</label>
                <select class="form-select" id="categoryFilter">
                    <option value="">Tất cả danh mục</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label text-muted small mb-1">Trạng thái</label>
                <select class="form-select" id="stockFilter">
                    <option value="">Tất cả</option>
                    <option value="low">Tồn kho thấp</option>
                    <option value="normal">Bình thường</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-outline-secondary w-100" onclick="resetFilters()" title="Làm mới bộ lọc">
                    <i class="bi bi-arrow-clockwise"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Low Stock Alert -->
<div id="lowStockAlert" class="alert alert-warning alert-dismissible fade show" style="display: none;">
    <i class="bi bi-exclamation-triangle-fill"></i>
    <strong>Cảnh báo:</strong> <span id="lowStockCount">0</span> nguyên liệu có tồn kho thấp hơn mức tối thiểu.
    <button type="button" class="btn-close" onclick="this.parentElement.style.display='none'"></button>
</div>

<!-- Data Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="ingredientTable">
                <thead>
                    <tr>
                        <th>Mã</th>
                        <th>Tên nguyên liệu</th>
                        <th>Danh mục</th>
                        <th>Đơn vị</th>
                        <th>Giá mua</th>
                        <th>Tồn kho</th>
                        <th>Tồn tối thiểu</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <tr>
                        <td colspan="9" class="text-center py-4">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Đang tải...</span>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="text-muted">
                Hiển thị <span id="showingFrom">0</span> - <span id="showingTo">0</span> / <span id="totalRecords">0</span>
            </div>
            <nav>
                <ul class="pagination mb-0" id="pagination"></ul>
            </nav>
        </div>
    </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="ingredientModal" tabindex="-1" aria-labelledby="modalTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Thêm nguyên liệu mới</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form id="ingredientForm" onsubmit="return submitForm(event)">
                <div class="modal-body">
                    <input type="hidden" id="ingredientId" name="id">
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label required">Mã nguyên liệu</label>
                            <input type="text" class="form-control" id="code" name="code" required>
                            <div class="invalid-feedback" id="codeError"></div>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label required">Tên nguyên liệu</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                            <div class="invalid-feedback" id="nameError"></div>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Danh mục</label>
                            <input type="text" class="form-control" id="category" name="category" list="categoryList">
                            <datalist id="categoryList"></datalist>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Đơn vị</label>
                            <input type="text" class="form-control" id="unit" name="unit" placeholder="kg, lít, gói...">
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Giá mua</label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="purchase_price" name="purchase_price" min="0" step="0.01" value="0">
                                <span class="input-group-text">đ</span>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Tồn kho tối thiểu</label>
                            <input type="number" class="form-control" id="min_stock" name="min_stock" min="0" value="0">
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label">Nhà cung cấp chính</label>
                            <input type="text" class="form-control" id="main_supplier" name="main_supplier">
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label">Mô tả</label>
                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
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

<!-- Delete Confirm Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="deleteModalLabel">Xác nhận xóa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body text-center">
                <div class="mb-3">
                    <i class="bi bi-exclamation-triangle-fill text-danger" style="font-size: 3rem;"></i>
                </div>
                <p>Bạn có chắc chắn muốn xóa nguyên liệu <strong id="deleteItemName"></strong>?</p>
                <p class="text-muted small">Hành động này không thể hoàn tác.</p>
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

<!-- Toast Notification -->
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;">
    <div id="toast" class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body" id="toastBody"></div>
            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<script>
// BASE_URL already defined in layout
let currentPage = 1;
let currentSearch = '';
let currentCategory = '';
let currentStockFilter = '';
let deleteId = null;
let ingredientModal;
let deleteModal;

// Load data on page load
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Bootstrap Modals
    ingredientModal = new bootstrap.Modal(document.getElementById('ingredientModal'));
    deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    
    loadIngredients();
    loadCategories();
    checkLowStock();
    
    // Search with debounce
    let searchTimeout;
    document.getElementById('searchInput').addEventListener('input', function(e) {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            currentSearch = e.target.value;
            currentPage = 1;
            loadIngredients();
        }, 500);
    });
    
    // Filter changes
    document.getElementById('categoryFilter').addEventListener('change', function(e) {
        currentCategory = e.target.value;
        currentPage = 1;
        loadIngredients();
    });
    
    document.getElementById('stockFilter').addEventListener('change', function(e) {
        currentStockFilter = e.target.value;
        currentPage = 1;
        loadIngredients();
    });
});

// Load ingredients data
async function loadIngredients() {
    const tbody = document.getElementById('tableBody');
    tbody.innerHTML = '<tr><td colspan="9" class="text-center py-4"><div class="spinner-border text-primary"></div></td></tr>';
    
    try {
        const params = new URLSearchParams({
            search: currentSearch,
            page: currentPage,
            limit: 20
        });
        
        console.log('Fetching:', `${BASE_URL}/admin/ingredient/getData?${params}`);
        const response = await fetch(`${BASE_URL}/admin/ingredient/getData?${params}`);
        
        console.log('Response status:', response.status);
        const text = await response.text();
        console.log('Response text:', text);
        
        const result = JSON.parse(text);
        console.log('Result:', result);
        
        if (result.success) {
            renderTable(result.data);
            renderPagination(result.pagination);
            updateStats(result.pagination);
        } else {
            tbody.innerHTML = `<tr><td colspan="9" class="text-center py-4 text-danger">Lỗi: ${result.message || 'Không thể tải dữ liệu'}</td></tr>`;
        }
    } catch (error) {
        console.error('Error loading ingredients:', error);
        tbody.innerHTML = `<tr><td colspan="9" class="text-center py-4 text-danger">Có lỗi xảy ra: ${error.message}</td></tr>`;
        showToast('Có lỗi xảy ra khi tải dữ liệu', 'danger');
    }
}

// Render table
function renderTable(data) {
    const tbody = document.getElementById('tableBody');
    
    if (data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="9" class="text-center py-4">Không có dữ liệu</td></tr>';
        return;
    }
    
    // Apply filters
    let filteredData = data;
    
    if (currentCategory) {
        filteredData = filteredData.filter(item => item.category === currentCategory);
    }
    
    if (currentStockFilter) {
        filteredData = filteredData.filter(item => item.stock_status === currentStockFilter);
    }
    
    tbody.innerHTML = filteredData.map(item => `
        <tr>
            <td><code>${item.code}</code></td>
            <td><strong>${item.name}</strong></td>
            <td>${item.category || '-'}</td>
            <td>${item.unit || '-'}</td>
            <td>${formatCurrency(item.purchase_price)}</td>
            <td>${formatNumber(item.stock_quantity)} ${item.unit || ''}</td>
            <td>${formatNumber(item.min_stock)}</td>
            <td>
                ${item.stock_status === 'low' 
                    ? '<span class="badge bg-danger"><i class="bi bi-exclamation-triangle-fill"></i> Thấp</span>'
                    : '<span class="badge bg-success"><i class="bi bi-check-circle-fill"></i> Bình thường</span>'
                }
            </td>
            <td>
                <div class="btn-group btn-group-sm">
                    <button class="btn btn-outline-primary" onclick="editIngredient(${item.id})" title="Sửa">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-outline-danger" onclick="deleteIngredient(${item.id}, '${item.name}')" title="Xóa">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </td>
        </tr>
    `).join('');
}

// Render pagination
function renderPagination(pagination) {
    const paginationEl = document.getElementById('pagination');
    const totalPages = pagination.total_pages;
    const current = pagination.current_page;
    
    if (totalPages <= 1) {
        paginationEl.innerHTML = '';
        return;
    }
    
    let html = '';
    
    // Previous
    html += `<li class="page-item ${current === 1 ? 'disabled' : ''}">
        <a class="page-link" href="#" onclick="changePage(${current - 1})">Trước</a>
    </li>`;
    
    // Pages
    for (let i = 1; i <= totalPages; i++) {
        if (i === 1 || i === totalPages || (i >= current - 2 && i <= current + 2)) {
            html += `<li class="page-item ${i === current ? 'active' : ''}">
                <a class="page-link" href="#" onclick="changePage(${i})">${i}</a>
            </li>`;
        } else if (i === current - 3 || i === current + 3) {
            html += '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
    }
    
    // Next
    html += `<li class="page-item ${current === totalPages ? 'disabled' : ''}">
        <a class="page-link" href="#" onclick="changePage(${current + 1})">Sau</a>
    </li>`;
    
    paginationEl.innerHTML = html;
}

// Update stats
function updateStats(pagination) {
    const from = (pagination.current_page - 1) * pagination.per_page + 1;
    const to = Math.min(pagination.current_page * pagination.per_page, pagination.total);
    
    document.getElementById('showingFrom').textContent = from;
    document.getElementById('showingTo').textContent = to;
    document.getElementById('totalRecords').textContent = pagination.total;
}

// Change page
function changePage(page) {
    event.preventDefault();
    currentPage = page;
    loadIngredients();
}

// Load categories for filter
async function loadCategories() {
    try {
        const response = await fetch(`${BASE_URL}/admin/ingredient/getCategories`);
        const result = await response.json();
        
        if (result.success) {
            const categoryFilter = document.getElementById('categoryFilter');
            const categoryList = document.getElementById('categoryList');
            
            result.data.forEach(item => {
                const option = document.createElement('option');
                option.value = item.category;
                option.textContent = item.category;
                categoryFilter.appendChild(option.cloneNode(true));
                categoryList.appendChild(option);
            });
        }
    } catch (error) {
        console.error('Error loading categories:', error);
    }
}

// Check low stock
async function checkLowStock() {
    try {
        const response = await fetch(`${BASE_URL}/admin/ingredient/getLowStock`);
        const result = await response.json();
        
        if (result.success && result.count > 0) {
            document.getElementById('lowStockCount').textContent = result.count;
            document.getElementById('lowStockAlert').style.display = 'block';
        }
    } catch (error) {
        console.error('Error checking low stock:', error);
    }
}

// Open add dialog
function openAddDialog() {
    document.getElementById('modalTitle').textContent = 'Thêm nguyên liệu mới';
    document.getElementById('ingredientForm').reset();
    document.getElementById('ingredientId').value = '';
    document.getElementById('code').readOnly = false;
    clearErrors();
    ingredientModal.show();
}

// Edit ingredient
async function editIngredient(id) {
    try {
        const response = await fetch(`${BASE_URL}/admin/ingredient/show/${id}`);
        const result = await response.json();
        
        if (result.success) {
            const data = result.data;
            document.getElementById('modalTitle').textContent = 'Sửa nguyên liệu';
            document.getElementById('ingredientId').value = data.id;
            document.getElementById('code').value = data.code;
            document.getElementById('code').readOnly = true;
            document.getElementById('name').value = data.name;
            document.getElementById('category').value = data.category || '';
            document.getElementById('unit').value = data.unit || '';
            document.getElementById('purchase_price').value = data.purchase_price || 0;
            document.getElementById('min_stock').value = data.min_stock || 0;
            document.getElementById('main_supplier').value = data.main_supplier || '';
            document.getElementById('description').value = data.description || '';
            clearErrors();
            ingredientModal.show();
        }
    } catch (error) {
        console.error('Error loading ingredient:', error);
        showToast('Có lỗi xảy ra khi tải dữ liệu', 'danger');
    }
}

// Submit form
async function submitForm(event) {
    event.preventDefault();
    
    const form = event.target;
    const formData = new FormData(form);
    const id = document.getElementById('ingredientId').value;
    const url = id 
        ? `${BASE_URL}/admin/ingredient/update/${id}`
        : `${BASE_URL}/admin/ingredient/store`;
    
    // Show loading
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
            showToast(result.message, 'success');
            ingredientModal.hide();
            loadIngredients();
            checkLowStock();
        } else {
            if (result.errors) {
                showErrors(result.errors);
            }
            showToast(result.message, 'danger');
        }
    } catch (error) {
        console.error('Error submitting form:', error);
        showToast('Có lỗi xảy ra', 'danger');
    } finally {
        submitBtn.disabled = false;
        btnText.classList.remove('d-none');
        btnSpinner.classList.add('d-none');
    }
    
    return false;
}

// Delete ingredient
function deleteIngredient(id, name) {
    deleteId = id;
    document.getElementById('deleteItemName').textContent = name;
    deleteModal.show();
}

// Confirm delete
async function confirmDelete() {
    if (!deleteId) return;
    
    try {
        const response = await fetch(`${BASE_URL}/admin/ingredient/delete/${deleteId}`, {
            method: 'POST'
        });
        
        const result = await response.json();
        
        if (result.success) {
            showToast(result.message, 'success');
            deleteModal.hide();
            loadIngredients();
            checkLowStock();
        } else {
            showToast(result.message, 'danger');
        }
    } catch (error) {
        console.error('Error deleting ingredient:', error);
        showToast('Có lỗi xảy ra', 'danger');
    }
}

// Reset filters
function resetFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('categoryFilter').value = '';
    document.getElementById('stockFilter').value = '';
    currentSearch = '';
    currentCategory = '';
    currentStockFilter = '';
    currentPage = 1;
    loadIngredients();
}

// Show errors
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

// Clear errors
function clearErrors() {
    document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    document.querySelectorAll('.invalid-feedback').forEach(el => el.textContent = '');
}

// Toast notification
function showToast(message, type = 'success') {
    const toast = document.getElementById('toast');
    const toastBody = document.getElementById('toastBody');
    
    toast.className = `toast align-items-center border-0 bg-${type} text-white`;
    toastBody.textContent = message;
    
    const bsToast = new bootstrap.Toast(toast);
    bsToast.show();
}

// Format helpers
function formatCurrency(amount) {
    return new Intl.NumberFormat('vi-VN', {
        style: 'currency',
        currency: 'VND'
    }).format(amount);
}

function formatNumber(num) {
    return new Intl.NumberFormat('vi-VN').format(num);
}
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
