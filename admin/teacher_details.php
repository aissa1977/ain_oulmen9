<?php
session_start();
require_once '../config.php';
require_once '../includes/auth.php';

// التحقق من تسجيل الدخول
if (!is_admin_logged_in()) {
    header('Location: login.php');
    exit();
}

// التحقق من وجود ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: dashboard.php');
    exit();
}

$teacher_id = intval($_GET['id']);

// جلب بيانات الأستاذ
$sql = "SELECT * FROM teachers WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();
$teacher = $result->fetch_assoc();

if (!$teacher) {
    header('Location: dashboard.php?message=لم+يتم+العثور+على+الأستاذ&type=error');
    exit();
}

// دالة لتنسيق التاريخ
function format_date($date) {
    if (empty($date) || $date == '0000-00-00') {
        return 'غير محدد';
    }
    return date('Y/m/d', strtotime($date));
}

// دالة لعرض القيمة إذا كانت موجودة
function display_value($value, $default = 'غير محدد') {
    return !empty($value) ? htmlspecialchars($value) : $default;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تفاصيل الأستاذ - <?php echo display_value($teacher['last_name'] . ' ' . $teacher['first_name']); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #667eea;
            --primary-dark: #5a6fd8;
            --secondary: #764ba2;
            --accent: #f093fb;
            --success: #4facfe;
            --warning: #ffeaa7;
            --danger: #fd79a8;
            --light: #ffffff;
            --dark: #2d3748;
            --gray-100: #f7fafc;
            --gray-200: #edf2f7;
            --gray-300: #e2e8f0;
            --gray-400: #cbd5e0;
            --gray-500: #a0aec0;
            --gray-600: #718096;
            --gray-700: #4a5568;
            --text-primary: #2d3748;
            --text-secondary: #4a5568;
            --border-radius: 12px;
            --border-radius-lg: 20px;
            --shadow-sm: 0 2px 4px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 8px 25px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 20px 40px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Cairo', 'Tajawal', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: var(--text-primary);
            line-height: 1.6;
            padding: 20px;
            min-height: 100vh;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-lg);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 2rem;
            text-align: center;
        }
        
        .header h1 {
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
            font-weight: 700;
        }
        
        .teacher-id {
            background: rgba(255, 255, 255, 0.2);
            padding: 0.5rem 1rem;
            border-radius: var(--border-radius);
            display: inline-block;
            font-size: 0.9rem;
        }
        
        .content {
            padding: 2rem;
        }
        
        .section {
            margin-bottom: 2.5rem;
        }
        
        .section-title {
            font-size: 1.5rem;
            color: var(--primary);
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--gray-300);
            font-weight: 700;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }
        
        .info-card {
            background: var(--gray-100);
            padding: 1.5rem;
            border-radius: var(--border-radius);
            border-left: 4px solid var(--primary);
        }
        
        .info-group {
            margin-bottom: 1rem;
        }
        
        .info-label {
            font-weight: 700;
            color: var(--text-secondary);
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }
        
        .info-value {
            font-size: 1.1rem;
            color: var(--text-primary);
            font-weight: 600;
        }
        
        .empty-value {
            color: var(--gray-500);
            font-style: italic;
        }
        
        .actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
            padding: 2rem;
            border-top: 1px solid var(--gray-300);
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: var(--border-radius);
            cursor: pointer;
            font-weight: 600;
            font-size: 1rem;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, var(--gray-500), var(--gray-600));
            color: white;
        }
        
        .btn-danger {
            background: linear-gradient(135deg, var(--danger), #e84393);
            color: white;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }
        
        .print-only {
            display: none;
        }
        
        @media print {
            body {
                background: white;
                padding: 0;
            }
            
            .container {
                box-shadow: none;
                border-radius: 0;
            }
            
            .actions {
                display: none;
            }
            
            .print-only {
                display: block;
                text-align: center;
                margin-bottom: 2rem;
                color: var(--gray-600);
            }
        }
        
        @media (max-width: 768px) {
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .header h1 {
                font-size: 1.8rem;
            }
            
            .actions {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
        }
        
        .badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .badge-success {
            background: var(--success);
            color: white;
        }
        
        .badge-warning {
            background: var(--warning);
            color: var(--dark);
        }
        
        .badge-info {
            background: var(--primary);
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- الطباعة فقط -->
        <div class="print-only">
            <h2>تفاصيل الأستاذ - <?php echo display_value($teacher['last_name'] . ' ' . $teacher['first_name']); ?></h2>
            <p>تاريخ الطباعة: <?php echo date('Y/m/d H:i'); ?></p>
        </div>
        
        <!-- Header -->
        <div class="header">
            <h1><i class="fas fa-chalkboard-teacher"></i> تفاصيل الأستاذ</h1>
            <div class="teacher-id">
                <i class="fas fa-id-card"></i> الرقم التسلسلي: #<?php echo $teacher['id']; ?>
            </div>
        </div>
        
        <!-- Content -->
        <div class="content">
            <!-- المعلومات الشخصية -->
            <div class="section">
                <h2 class="section-title"><i class="fas fa-user"></i> المعلومات الشخصية</h2>
                <div class="info-grid">
                    <div class="info-card">
                        <div class="info-group">
                            <div class="info-label">الاسم الكامل</div>
                            <div class="info-value"><?php echo display_value($teacher['last_name'] . ' ' . $teacher['first_name']); ?></div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">رقم الهاتف</div>
                            <div class="info-value"><?php echo display_value($teacher['phone_number']); ?></div>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-group">
                            <div class="info-label">تاريخ الميلاد</div>
                            <div class="info-value"><?php echo format_date($teacher['birth_date']); ?></div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">مكان الميلاد</div>
                            <div class="info-value"><?php echo display_value($teacher['birth_place']); ?></div>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-group">
                            <div class="info-label">الحالة العائلية</div>
                            <div class="info-value"><?php echo display_value($teacher['marital_status']); ?></div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">عدد الأولاد</div>
                            <div class="info-value"><?php echo display_value($teacher['children_count'], '0'); ?></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- المعلومات المهنية -->
            <div class="section">
                <h2 class="section-title"><i class="fas fa-briefcase"></i> المعلومات المهنية</h2>
                <div class="info-grid">
                    <div class="info-card">
                        <div class="info-group">
                            <div class="info-label">المؤهل العلمي</div>
                            <div class="info-value"><?php echo display_value($teacher['qualification']); ?></div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">الصفة</div>
                            <div class="info-value"><?php echo display_value($teacher['position']); ?></div>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-group">
                            <div class="info-label">تاريخ الانخراط</div>
                            <div class="info-value"><?php echo format_date($teacher['employment_date']); ?></div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">آخر تفتيش</div>
                            <div class="info-value"><?php echo format_date($teacher['last_inspection']); ?></div>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-group">
                            <div class="info-label">النقطة</div>
                            <div class="info-value">
                                <?php if (!empty($teacher['score'])): ?>
                                    <span class="badge <?php echo $teacher['score'] >= 15 ? 'badge-success' : ($teacher['score'] >= 10 ? 'badge-warning' : 'badge-info'); ?>">
                                        <?php echo number_format($teacher['score'], 2); ?> / 20
                                    </span>
                                <?php else: ?>
                                    <span class="empty-value">غير محدد</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">الدرجة</div>
                            <div class="info-value"><?php echo display_value($teacher['grade']); ?></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- المعلومات الإضافية -->
            <div class="section">
                <h2 class="section-title"><i class="fas fa-info-circle"></i> معلومات إضافية</h2>
                <div class="info-grid">
                    <div class="info-card">
                        <div class="info-group">
                            <div class="info-label">الفوج المسند</div>
                            <div class="info-value"><?php echo display_value($teacher['assigned_group']); ?></div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">تاريخ الدرجة</div>
                            <div class="info-value"><?php echo format_date($teacher['grade_date']); ?></div>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-group">
                            <div class="info-label">المدرسة الحالية</div>
                            <div class="info-value"><?php echo display_value($teacher['current_school']); ?></div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">المدرسة السابقة</div>
                            <div class="info-value"><?php echo display_value($teacher['previous_school']); ?></div>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-group">
                            <div class="info-label">المقاطعة السابقة</div>
                            <div class="info-value"><?php echo display_value($teacher['previous_district']); ?></div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">تاريخ التسجيل</div>
                            <div class="info-value"><?php echo date('Y/m/d H:i', strtotime($teacher['submission_date'])); ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Actions -->
        <div class="actions">
            <button class="btn btn-primary" onclick="window.print()">
                <i class="fas fa-print"></i> طباعة
            </button>
            
            <a href="dashboard.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> العودة للوحة التحكم
            </a>
            
            <form method="POST" action="dashboard.php" style="display: inline;">
                <input type="hidden" name="action" value="delete_teacher">
                <input type="hidden" name="id" value="<?php echo $teacher['id']; ?>">
                <button type="submit" class="btn btn-danger" onclick="return confirm('هل أنت متأكد من حذف هذا الأستاذ؟ لا يمكن التراجع عن هذا الإجراء!')">
                    <i class="fas fa-trash"></i> حذف
                </button>
            </form>
        </div>
    </div>

    <script>
    // إضافة تأثيرات عند التحميل
    document.addEventListener('DOMContentLoaded', function() {
        // تأثير ظهور المحتوى
        const elements = document.querySelectorAll('.info-card');
        elements.forEach((element, index) => {
            element.style.animation = `fadeInUp 0.5s ease-out ${index * 0.1}s both`;
        });
    });
    
    // إضافة أنيميشن fadeInUp
    const style = document.createElement('style');
    style.textContent = `
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    `;
    document.head.appendChild(style);
    </script>
</body>
</html>