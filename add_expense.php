<?php
include 'db.php';

if (isset($_POST['submit'])) {
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $amount = mysqli_real_escape_string($conn, $_POST['amount']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);

    $sql = "INSERT INTO expenses (description, amount, expense_date) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sds", $description, $amount, $date);
    
    if ($stmt->execute()) {
        header("Location: index.php?success=1");
        exit();
    } else {
        $error = "حدث خطأ في حفظ المصروف";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة مصروف جديد</title>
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
            padding: 20px 0;
            line-height: 1.6;
        }

        /* الشريط العلوي */
        .header {
            background: linear-gradient(135deg, #0077ff, #00c6ff);
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 20px;
            font-weight: 600;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            backdrop-filter: blur(10px);
        }

        .header .title {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .header .title i {
            color: #ffeb3b;
            font-size: 24px;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        .header .back-btn {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 8px 15px;
            border-radius: 12px;
            text-decoration: none;
            font-size: 16px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .header .back-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .container {
            max-width: 500px;
            margin: 40px auto;
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
        }

        .container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #0077ff, #00c6ff, #ff6b6b);
        }

        .page-title {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-size: 24px;
            font-weight: 700;
            position: relative;
        }

        .page-title::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #0077ff, #00c6ff);
            border-radius: 2px;
        }

        /* رسائل التنبيه */
        .alert {
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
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

        .input-group {
            position: relative;
            margin-bottom: 25px;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }

        .input-group i {
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            font-size: 18px;
            transition: all 0.3s ease;
        }

        .icon-orange { color: #ff9800; }
        .icon-green { color: #4caf50; }
        .icon-blue { color: #2196f3; }

        input[type="text"],
        input[type="number"],
        input[type="date"] {
            width: 100%;
            padding: 15px 50px 15px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            outline: none;
            transition: all 0.3s ease;
            font-size: 16px;
            font-family: "Cairo", sans-serif;
            background: #fafafa;
        }

        input:focus {
            border-color: #0077ff;
            box-shadow: 0 0 0 3px rgba(0, 119, 255, 0.1);
            background: white;
            transform: translateY(-2px);
        }

        input:focus + i {
            color: #0077ff;
            transform: translateY(-50%) scale(1.1);
        }

        .submit-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #0077ff, #00c6ff);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            position: relative;
            overflow: hidden;
            font-family: "Cairo", sans-serif;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 119, 255, 0.3);
        }

        .submit-btn:active {
            transform: translateY(-1px);
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .submit-btn:hover::before {
            left: 100%;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            color: rgba(255, 255, 255, 0.8);
            font-size: 14px;
            font-weight: 500;
        }

        /* تحسينات الاستجابة */
        @media (max-width: 768px) {
            .container {
                margin: 20px auto;
                padding: 25px 20px;
            }
            
            .header {
                padding: 12px 15px;
                font-size: 18px;
            }
            
            .page-title {
                font-size: 20px;
            }
        }

        /* تأثيرات إضافية */
        .input-group {
            position: relative;
        }

        .input-group::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 50%;
            transform: translateX(-50%) scaleX(0);
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, #0077ff, #00c6ff);
            transition: transform 0.3s ease;
        }

        .input-group:focus-within::after {
            transform: translateX(-50%) scaleX(1);
        }

        /* تحسين التاريخ */
        input[type="date"] {
            color: #666;
        }

        input[type="date"]:focus {
            color: #333;
        }

        input[type="date"]::-webkit-calendar-picker-indicator {
            color: rgba(0, 0, 0, 0);
            opacity: 1;
            display: block;
            background: url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHZpZXdCb3g9IjAgMCAyMCAyMCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTYgMlY2TTEzIDJWNk0zIDEwSDE3TTUgNEgxNUMxNi4xIDQgMTcgNC45IDE3IDZWMTZDMTcgMTcuMSAxNi4xIDE4IDE1IDE4SDVDNC45IDE4IDQgMTcuMSA0IDE2VjZDNCA0LjkgNC45IDQgNSA0WiIgc3Ryb2tlPSIjMjE5NmYzIiBzdHJva2Utd2lkdGg9IjIiIHN0cm9rZS1saW5lY2FwPSJyb3VuZCIgc3Ryb2tlLWxpbmVqb2luPSJyb3VuZCIvPgo8L3N2Zz4K) no-repeat;
            background-size: 100%;
            width: 20px;
            height: 20px;
            border-width: thin;
        }
    </style>
</head>
<body>
    <!-- الشريط العلوي -->
    <div class="header">
        <div class="title">
            <i class="fa-solid fa-wallet"></i>
            <span>نظام تتبع المصاريف</span>
        </div>
        <a href="index.php" class="back-btn">
            <i class="fa-solid fa-arrow-right"></i>
            رجوع
        </a>
    </div>

    <div class="container">
        <h1 class="page-title">
            💰 إضافة مصروف جديد
        </h1>

        <?php if (isset($error)): ?>
            <div class="alert error">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="input-group">
                <label for="description">وصف المصروف</label>
                <input type="text" id="description" name="description" placeholder="مثال: طعام، مواصلات، فواتير..." required>
                <i class="fa-solid fa-receipt icon-orange"></i>
            </div>

            <div class="input-group">
                <label for="amount">المبلغ</label>
                <input type="number" id="amount" name="amount" step="0.01" min="0" placeholder="0.00" required>
                <i class="fa-solid fa-money-bill-wave icon-green"></i>
            </div>

            <div class="input-group">
                <label for="date">تاريخ المصروف</label>
                <input type="date" id="date" name="date" value="<?php echo date('Y-m-d'); ?>" required>
                <i class="fa-solid fa-calendar-days icon-blue"></i>
            </div>

            <button type="submit" name="submit" class="submit-btn">
                <i class="fa-solid fa-floppy-disk"></i>
                حفظ المصروف
            </button>
        </form>
    </div>

    <div class="footer">
        <p>
            <i class="fa-solid fa-heart" style="color: #ff6b6b;"></i>
            جميع الحقوق محفوظة © 2025
        </p>
    </div>

    <script src="app.js"></script>
    
    <script>
        // تحسين تجربة المستخدم
        document.addEventListener('DOMContentLoaded', function() {
            // إضافة تأثيرات التفاعل
            const inputs = document.querySelectorAll('input[type="text"], input[type="number"], input[type="date"]');
            
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'translateY(-2px)';
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'translateY(0)';
                });
            });

            // التحقق من صحة النموذج
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                const amount = document.getElementById('amount').value;
                if (parseFloat(amount) <= 0) {
                    e.preventDefault();
                    alert('يرجى إدخال مبلغ صحيح أكبر من الصفر');
                    return false;
                }
            });

            // تعيين التاريخ الحالي تلقائياً
            const dateInput = document.getElementById('date');
            if (!dateInput.value) {
                const today = new Date().toISOString().split('T')[0];
                dateInput.value = today;
            }
        });
    </script>
</body>
</html>