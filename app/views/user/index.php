<!-- User Management View -->
<div class="page-header">
    <div>
        <h1 class="page-title">Quản lý Người dùng</h1>
        <p class="page-description">Danh sách nhân viên và tài khoản hệ thống</p>
    </div>
    <div class="page-actions">
        <button class="btn btn-primary" onclick="openAddDialog()">
            <i class="bi bi-plus-lg"></i>
            Thêm người dùng
        </button>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <input type="text" class="form-control" id="searchInput" placeholder="Tìm kiếm người dùng...">
            </div>
            <div class="col-md-3">
                <select class="form-select" id="roleFilter">
                    <option value="">Tất cả vai trò</option>
                    <option value="admin">Admin</option>
                    <option value="manager">Manager</option>
                    <option value="staff">Staff</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100" onclick="loadUsers()">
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

<!-- Users Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên đăng nhập</th>
                        <th>Họ tên</th>
                       
                        <th>Vai trò</th>
                        <th>Ngày tạo</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody id="usersTableBody">
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Đang tải...</span>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <nav aria-label="Page navigation" class="mt-4">
            <ul class="pagination justify-content-center" id="pagination"></ul>
        </nav>
    </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Thêm người dùng</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            
            <form id="userForm" onsubmit="return submitForm(event)">
                <div class="modal-body">
                    <input type="hidden" id="userId" name="id">
                    
                    <div class="mb-3">
                        <label class="form-label required">Tên đăng nhập</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                        <small class="text-muted">Chỉ được nhập khi tạo mới</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label required">Họ tên</label>
                        <input type="text" class="form-control" id="fullname" name="fullname" required>
                    </div>
                    
                
                    
                    <div class="mb-3">
                        <label class="form-label">Mật khẩu</label>
                        <input type="password" class="form-control" id="password" name="password">
                        <small class="text-muted" id="passwordHint">Tối thiểu 6 ký tự</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label required">Vai trò</label>
                        <select class="form-select" id="role" name="role" required>
                            <option value="staff">Nhân viên (Staff)</option>
                            <option value="manager">Quản lý (Manager)</option>
                            <option value="admin">Quản trị viên (Admin)</option>
                        </select>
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
                <p>Bạn có chắc chắn muốn xóa người dùng <strong id="deleteUserName"></strong>?</p>
                <p class="text-danger"><small>⚠️ Thao tác này không thể hoàn tác!</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="button" class="btn btn-danger" onclick="confirmDelete()">Xóa</button>
            </div>
        </div>
    </div>
</div>

<style>
.role-badge {
    padding: 0.25rem 0.75rem;
    border-radius: 12px;
    font-size: 0.875rem;
    font-weight: 500;
}

.role-badge.admin {
    background: hsl(0 84.2% 60.2% / 0.1);
    color: hsl(0 84.2% 60.2%);
}

.role-badge.manager {
    background: hsl(221.2 83.2% 53.3% / 0.1);
    color: hsl(221.2 83.2% 53.3%);
}

.role-badge.staff {
    background: hsl(142.1 76.2% 36.3% / 0.1);
    color: hsl(142.1 76.2% 36.3%);
}

.required::after {
    content: " *";
    color: hsl(0 84.2% 60.2%);
}
</style>

<script>
let currentPage = 1;
let currentSearch = '';
let currentRole = '';
let userModal = null;
let deleteModal = null;
let deleteUserId = null;

document.addEventListener('DOMContentLoaded', function() {
    userModal = new bootstrap.Modal(document.getElementById('userModal'));
    deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    
    loadUsers();
    
    // Search on enter
    document.getElementById('searchInput').addEventListener('keyup', function(e) {
        if (e.key === 'Enter') {
            loadUsers();
        }
    });
});

async function loadUsers() {
    const tbody = document.getElementById('usersTableBody');
    tbody.innerHTML = `<tr><td colspan="7" class="text-center py-5">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Đang tải...</span>
        </div>
    </td></tr>`;
    
    currentSearch = document.getElementById('searchInput').value;
    currentRole = document.getElementById('roleFilter').value;
    
    const params = new URLSearchParams({
        page: currentPage,
        search: currentSearch,
        role: currentRole
    });
    
    try {
        const response = await fetch(`${BASE_URL}/admin/user/getData?${params}`);
        const result = await response.json();
        
        if (result.success) {
            renderUsers(result.data);
            renderPagination(result.pagination);
        } else {
            tbody.innerHTML = `<tr><td colspan="7" class="text-center text-danger">
                Có lỗi xảy ra: ${result.message}
            </td></tr>`;
        }
    } catch (error) {
        console.error('Error:', error);
        tbody.innerHTML = `<tr><td colspan="7" class="text-center text-danger">
            Không thể tải danh sách người dùng
        </td></tr>`;
    }
}

function renderUsers(users) {
    const tbody = document.getElementById('usersTableBody');
    
    if (users.length === 0) {
        tbody.innerHTML = `<tr><td colspan="7" class="text-center">Không có người dùng nào</td></tr>`;
        return;
    }
    
    tbody.innerHTML = users.map(user => {
        const roleBadge = getRoleBadge(user.role);
        
        return `<tr>
            <td>${user.id}</td>
            <td><strong>${user.username}</strong></td>
            <td>${user.fullname}</td>
        
            <td><span class="role-badge ${user.role}">${roleBadge}</span></td>
            <td>${formatDate(user.created_at)}</td>
            <td>
                <button class="btn btn-sm btn-primary" onclick="editUser(${user.id})" title="Sửa">
                    <i class="bi bi-pencil"></i>
                </button>
                <button class="btn btn-sm btn-danger" onclick="deleteUser(${user.id}, '${user.fullname}')" title="Xóa">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        </tr>`;
    }).join('');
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
    loadUsers();
}

function getRoleBadge(role) {
    const badges = {
        'admin': 'Admin',
        'manager': 'Manager',
        'staff': 'Nhân viên'
    };
    return badges[role] || role;
}

function formatDate(datetime) {
    if (!datetime) return '';
    const date = new Date(datetime);
    return date.toLocaleDateString('vi-VN');
}

function openAddDialog() {
    document.getElementById('modalTitle').textContent = 'Thêm người dùng';
    document.getElementById('userForm').reset();
    document.getElementById('userId').value = '';
    document.getElementById('username').disabled = false;
    document.getElementById('password').required = true;
    document.getElementById('passwordHint').textContent = 'Tối thiểu 6 ký tự (Bắt buộc)';
    userModal.show();
}

async function editUser(id) {
    try {
        const response = await fetch(`${BASE_URL}/admin/user/show/${id}`);
        const result = await response.json();
        
        if (result.success) {
            const user = result.data;
            
            document.getElementById('modalTitle').textContent = 'Sửa người dùng';
            document.getElementById('userId').value = user.id;
            document.getElementById('username').value = user.username;
            document.getElementById('username').disabled = true;
            document.getElementById('fullname').value = user.fullname;
          
            document.getElementById('role').value = user.role;
            document.getElementById('password').value = '';
            document.getElementById('password').required = false;
            document.getElementById('passwordHint').textContent = 'Để trống nếu không đổi mật khẩu';
            
            userModal.show();
        }
    } catch (error) {
        console.error('Error loading user:', error);
        alert('Không thể tải thông tin người dùng');
    }
}

async function submitForm(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const id = document.getElementById('userId').value;
    const url = id 
        ? `${BASE_URL}/admin/user/update/${id}`
        : `${BASE_URL}/admin/user/store`;
    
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
            alert(result.message);
            userModal.hide();
            loadUsers();
        } else {
            alert(result.message);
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

function deleteUser(id, name) {
    deleteUserId = id;
    document.getElementById('deleteUserName').textContent = name;
    deleteModal.show();
}

async function confirmDelete() {
    try {
        const response = await fetch(`${BASE_URL}/admin/user/delete/${deleteUserId}`, {
            method: 'POST'
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert(result.message);
            deleteModal.hide();
            loadUsers();
        } else {
            alert(result.message);
        }
    } catch (error) {
        console.error('Error deleting user:', error);
        alert('Có lỗi xảy ra');
    }
}

function resetFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('roleFilter').value = '';
    currentSearch = '';
    currentRole = '';
    currentPage = 1;
    loadUsers();
}
</script>
