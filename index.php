<?php
include 'db.php';

// حساب الإحصائيات
$totalResult = $conn->query("SELECT SUM(amount) as total, COUNT(*) as count FROM expenses");
$stats = $totalResult->fetch_assoc();

// حساب إجمالي هذا الشهر
$monthlyResult = $conn->query("SELECT SUM(amount) as monthly_total FROM expenses WHERE MONTH(expense_date) = MONTH(CURDATE()) AND YEAR(expense_date) = YEAR(CURDATE())");
$monthlyStats = $monthlyResult->fetch_assoc();

// جلب المصاريف
$result = $conn->query("SELECT * FROM expenses ORDER BY expense_date DESC");

// رسائل النجاح والخطأ
$message = '';
if (isset($_GET['success'])) {
    if ($_GET['success'] == '1') $message = '<div class="alert success"><i class="fa-solid fa-circle-check"></i> تم إضافة المصروف بنجاح!</div>';
    if ($_GET['success'] == 'updated') $message = '<div class="alert success"><i class="fa-solid fa-circle-check"></i> تم تحديث المصروف بنجاح!</div>';
    if ($_GET['success'] == 'deleted') $message = '<div class="alert success"><i class="fa-solid fa-circle-check"></i> تم حذف المصروف بنجاح!</div>';
}
if (isset($_GET['error'])) {
    $message = '<div class="alert error"><i class="fa-solid fa-triangle-exclamation"></i> حدث خطأ في العملية!</div>';
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام تتبع المصاريف الشخصية</title>
    <link rel="manifest" href="manifest.json">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Cairo", sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            line-height: 1.6;
            color: #333;
        }

        /* الشريط العلوي */
        .header {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            padding: 20px 0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header .title {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 24px;
            font-weight: 700;
        }

        .header .title i {
            color: #f39c12;
            font-size: 28px;
            animation: rotate 3s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .add-btn {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
            padding: 12px 20px;
            border-radius: 25px;
            text-decoration: none;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 15px rgba(231, 76, 60, 0.3);
        }

        .add-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(231, 76, 60, 0.4);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px 20px;
        }

        /* بطاقات الإحصائيات */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            text-align: center;
            position: relative;
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
        }

        .stat-card.total::before {
            background: linear-gradient(90deg, #3498db, #2980b9);
        }

        .stat-card.monthly::before {
            background: linear-gradient(90deg, #e74c3c, #c0392b);
        }

        .stat-card.count::before {
            background: linear-gradient(90deg, #f39c12, #e67e22);
        }

        .stat-icon {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .stat-card.total .stat-icon { color: #3498db; }
        .stat-card.monthly .stat-icon { color: #e74c3c; }
        .stat-card.count .stat-icon { color: #f39c12; }

        .stat-number {
            font-size: 28px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .stat-label {
            color: #7f8c8d;
            font-size: 14px;
            font-weight: 500;
        }

        /* رسائل التنبيه */
        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideDown 0.5s ease;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .alert.error {
            background: #ffebee;
            color: #c62828;
            border-left: 4px solid #c62828;
        }

        .alert.success {
            background: #e8f5e8;
            color: #2e7d32;
            border-left: 4px solid #2e7d32;
        }

        /* قسم الجدول */
        .table-section {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .table-header {
            background: linear-gradient(135deg, #34495e, #2c3e50);
            color: white;
            padding: 20px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-title {
            font-size: 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .table-controls {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .search-box {
            padding: 8px 12px;
            border: none;
            border-radius: 20px;
            outline: none;
            font-size: 14px;
            width: 200px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            backdrop-filter: blur(10px);
        }

        .search-box::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .table-container {
            overflow-x: auto;
            max-height: 600px;
            overflow-y: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th {
            background: #f8f9fa;
            padding: 15px 20px;
            text-align: right;
            font-weight: 600;
            color: #2c3e50;
            border-bottom: 2px solid #ecf0f1;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        td {
            padding: 15px 20px;
            border-bottom: 1px solid #ecf0f1;
            vertical-align: middle;
        }

        tr:hover {
            background: #f8f9fa;
        }

        /* تنسيق المبلغ */
        .amount {
            font-weight: 600;
            color: #e74c3c;
            font-size: 16px;
        }

        .amount::after {
            content: ' ₪';
            color: #7f8c8d;
            font-size: 14px;
        }

        /* تنسيق التاريخ */
        .date {
            color: #7f8c8d;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* أزرار الإجراءات */
        .actions {
            display: flex;
            gap: 8px;
        }

        .btn {
            padding: 8px 12px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-edit {
            background: #3498db;
            color: white;
        }

        .btn-edit:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }

        .btn-delete {
            background: #e74c3c;
            color: white;
        }

        .btn-delete:hover {
            background: #c0392b;
            transform: translateY(-2px);
        }

        /* رسالة فارغة */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #7f8c8d;
        }

        .empty-state i {
            font-size: 80px;
            margin-bottom: 20px;
            opacity: 0.3;
        }

        .empty-state h3 {
            font-size: 24px;
            margin-bottom: 10px;
            color: #2c3e50;
        }

        .empty-state p {
            font-size: 16px;
            margin-bottom: 25px;
        }

        /* التصميم المتجاوب */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 15px;
            }

            .header .title {
                font-size: 20px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .table-header {
                flex-direction: column;
                gap: 15px;
                align-items: stretch;
            }

            .search-box {
                width: 100%;
            }

            .table-container {
                font-size: 14px;
            }

            th, td {
                padding: 10px 12px;
            }

            .actions {
                flex-direction: column;
                gap: 5px;
            }

            .btn {
                font-size: 12px;
                padding: 6px 10px;
            }
        }

        /* تحسينات إضافية */
        .fade-in {
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* سكرول بار مخصص */
        .table-container::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        .table-container::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        .table-container::-webkit-scrollbar-thumb {
            background: #bdc3c7;
            border-radius: 4px;
        }

        .table-container::-webkit-scrollbar-thumb:hover {
            background: #95a5a6;
        }

        /* مؤشر التحميل */
        .loading {
            text-align: center;
            padding: 40px;
            color: #7f8c8d;
        }

        .loading i {
            font-size: 40px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <!-- الشريط العلوي -->
    <div class="header">
        <div class="header-content">
            <div class="title">
                <i class="fa-solid fa-chart-line"></i>
                <span>نظام تتبع المصاريف الشخصية</span>
            </div>
            <a href="add_expense.php" class="add-btn">
                <i class="fa-solid fa-plus"></i>
                إضافة مصروف جديد
            </a>
        </div>
    </div>

    <div class="container">
        <!-- رسائل التنبيه -->
        <?php echo $message; ?>

        <!-- بطاقات الإحصائيات -->
        <div class="stats-grid">
            <div class="stat-card total fade-in">
                <div class="stat-icon">
                    <i class="fa-solid fa-wallet"></i>
                </div>
                <div class="stat-number"><?php echo number_format($stats['total'] ?? 0, 2); ?></div>
                <div class="stat-label">إجمالي المصاريف (₪)</div>
            </div>

            <div class="stat-card monthly fade-in">
                <div class="stat-icon">
                    <i class="fa-solid fa-calendar-month"></i>
                </div>
                <div class="stat-number"><?php echo number_format($monthlyStats['monthly_total'] ?? 0, 2); ?></div>
                <div class="stat-label">مصاريف هذا الشهر (₪)</div>
            </div>

            <div class="stat-card count fade-in">
                <div class="stat-icon">
                    <i class="fa-solid fa-receipt"></i>
                </div>
                <div class="stat-number"><?php echo $stats['count'] ?? 0; ?></div>
                <div class="stat-label">عدد المصاريف المسجلة</div>
            </div>
        </div>

        <!-- قسم الجدول -->
        <div class="table-section fade-in">
            <div class="table-header">
                <div class="table-title">
                    <i class="fa-solid fa-list"></i>
                    سجل المصاريف
                </div>
                <div class="table-controls">
                    <input type="text" class="search-box" id="searchInput" placeholder="ابحث في المصاريف...">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
            </div>

            <div class="table-container">
                <?php if ($result->num_rows > 0): ?>
                    <table id="expensesTable">
                        <thead>
                            <tr>
                                <th>
                                    <i class="fa-solid fa-receipt"></i>
                                    الوصف
                                </th>
                                <th>
                                    <i class="fa-solid fa-money-bill-wave"></i>
                                    المبلغ
                                </th>
                                <th>
                                    <i class="fa-solid fa-calendar-days"></i>
                                    التاريخ
                                </th>
                                <th>
                                    <i class="fa-solid fa-cog"></i>
                                    الإجراءات
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($row['description']); ?></strong>
                                </td>
                                <td>
                                    <span class="amount"><?php echo number_format($row['amount'], 2); ?></span>
                                </td>
                                <td>
                                    <div class="date">
                                        <i class="fa-solid fa-calendar"></i>
                                        <?php echo date('Y/m/d', strtotime($row['expense_date'])); ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="edit_expense.php?id=<?php echo $row['id']; ?>" class="btn btn-edit">
                                            <i class="fa-solid fa-pen"></i>
                                            تعديل
                                        </a>
                                        <a href="delete_expense.php?id=<?php echo $row['id']; ?>" class="btn btn-delete" 
                                           onclick="return confirm('هل أنت متأكد من حذف هذا المصروف؟')">
                                            <i class="fa-solid fa-trash"></i>
                                            حذف
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fa-solid fa-inbox"></i>
                        <h3>لا توجد مصاريف مسجلة بعد</h3>
                        <p>ابدأ بإضافة أول مصروف لك لتتبع إنفاقك الشخصي</p>
                        <a href="add_expense.php" class="add-btn">
                            <i class="fa-solid fa-plus"></i>
                            إضافة مصروف جديد
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="app.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // وظيفة البحث
            const searchInput = document.getElementById('searchInput');
            const table = document.getElementById('expensesTable');
            
            if (searchInput && table) {
                searchInput.addEventListener('keyup', function() {
                    const filter = this.value.toLowerCase();
                    const rows = table.getElementsByTagName('tr');
                    
                    for (let i = 1; i < rows.length; i++) {
                        const row = rows[i];
                        const description = row.cells[0].textContent.toLowerCase();
                        const amount = row.cells[1].textContent.toLowerCase();
                        const date = row.cells[2].textContent.toLowerCase();
                        
                        if (description.includes(filter) || amount.includes(filter) || date.includes(filter)) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    }
                });
            }

            // إخفاء رسائل التنبيه تلقائياً
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.transition = 'opacity 0.5s ease';
                    alert.style.opacity = '0';
                    setTimeout(() => {
                        alert.remove();
                    }, 500);
                }, 5000);
            });

            // تأثيرات التفاعل للجدول
            const tableRows = document.querySelectorAll('tbody tr');
            tableRows.forEach(row => {
                row.addEventListener('mouseenter', function() {
                    this.style.transform = 'scale(1.01)';
                    this.style.boxShadow = '0 5px 15px rgba(0,0,0,0.1)';
                });
                
                row.addEventListener('mouseleave', function() {
                    this.style.transform = 'scale(1)';
                    this.style.boxShadow = 'none';
                });
            });

            // تحديث الوقت الحقيقي للإحصائيات (كل 30 ثانية)
            setInterval(function() {
                // يمكن إضافة AJAX لتحديث الإحصائيات دون إعادة تحميل الصفحة
                console.log('تحديث الإحصائيات...');
            }, 30000);
        });
    </script>
</body>
</html>