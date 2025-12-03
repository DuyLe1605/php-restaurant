<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chào mừng - Bàn <?= htmlspecialchars($table['table_number']) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/shadcn.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        
        .welcome-card {
            background: white;
            border-radius: 20px;
            padding: 2.5rem;
            max-width: 450px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }
        
        .welcome-icon {
            font-size: 4rem;
            text-align: center;
            margin-bottom: 1.5rem;
        }
        
        .table-info {
            background: #f3f4f6;
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .table-number {
            font-size: 2rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 0.5rem;
        }
        
        .table-capacity {
            color: #6b7280;
            font-size: 0.875rem;
        }
        
        .form-control {
            border-radius: 10px;
            padding: 0.75rem 1rem;
            border: 2px solid #e5e7eb;
        }
        
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            width: 100%;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
    </style>
</head>
<body>
    <div class="welcome-card">
        <div class="welcome-icon">
            🍽️
        </div>
        
        <h2 class="text-center mb-3">Chào mừng!</h2>
        <p class="text-center text-muted mb-4">Vui lòng nhập tên để bắt đầu đặt món</p>
        
        <div class="table-info">
            <div class="table-number">Bàn <?= htmlspecialchars($table['table_number']) ?></div>
            <div class="table-capacity">
                <i class="bi bi-people-fill"></i> Sức chứa: <?= $table['capacity'] ?> người
            </div>
        </div>
        
        <form id="nameForm" onsubmit="return submitName(event)">
            <div class="mb-4">
                <label class="form-label">Tên của bạn</label>
                <input type="text" class="form-control" id="customer_name" placeholder="VD: Nguyễn Văn A" required autofocus>
            </div>
            
            <button type="submit" class="btn btn-primary" id="submitBtn">
                <span id="btnText">Bắt đầu đặt món</span>
                <span class="spinner-border spinner-border-sm d-none" id="btnSpinner"></span>
            </button>
        </form>
        
        <div class="text-center mt-3">
            <small class="text-muted">
                <i class="bi bi-shield-check"></i> Thông tin của bạn được bảo mật
            </small>
        </div>
    </div>
    
    <script>
    const BASE_URL = '<?= BASE_URL ?>';
    const QR_TOKEN = '<?= $qr_token ?>';
    
    async function submitName(event) {
        event.preventDefault();
        
        const customerName = document.getElementById('customer_name').value.trim();
        
        if (!customerName) {
            alert('Vui lòng nhập tên của bạn');
            return false;
        }
        
        // Show loading
        const submitBtn = document.getElementById('submitBtn');
        const btnText = document.getElementById('btnText');
        const btnSpinner = document.getElementById('btnSpinner');
        
        submitBtn.disabled = true;
        btnText.classList.add('d-none');
        btnSpinner.classList.remove('d-none');
        
        try {
            const response = await fetch(`${BASE_URL}/customer-order/startOrder`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    qr_token: QR_TOKEN,
                    customer_name: customerName
                })
            });
            
            const result = await response.json();
            
            if (result.success) {
                // Redirect to menu
                window.location.href = result.redirect;
            } else {
                alert(result.message);
                submitBtn.disabled = false;
                btnText.classList.remove('d-none');
                btnSpinner.classList.add('d-none');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Có lỗi xảy ra. Vui lòng thử lại.');
            submitBtn.disabled = false;
            btnText.classList.remove('d-none');
            btnSpinner.classList.add('d-none');
        }
        
        return false;
    }
    </script>
</body>
</html>
