<?php
session_start();
require_once '../config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

// التحقق من تسجيل الدخول
if (!is_admin_logged_in()) {
    header('Location: login.php');
    exit();
}

// معالجة طلبات الإدارة
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'delete_teacher':
                if (delete_teacher($_POST['id'])) {
                    $message = "تم حذف بيانات الأستاذ بنجاح";
                    $message_type = "success";
                } else {
                    $message = "حدث خطأ أثناء الحذف";
                    $message_type = "error";
                }
                break;
                
            case 'delete_school':
                if (delete_school($_POST['id'])) {
                    $message = "تم حذف بيانات المدرسة بنجاح";
                    $message_type = "success";
                } else {
                    $message = "حدث خطأ أثناء الحذف";
                    $message_type = "error";
                }
                break;
                
            case 'export_teachers':
                export_teachers_to_excel();
                exit;
                
            case 'export_schools':
                export_schools_to_excel();
                exit;
        }
    }
}

// استرداد البيانات للعرض
$teachers = get_all_teachers();
$schools = get_all_schools();
$stats = get_system_stats();

// البحث والفرز
$search = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';
$sort_by = isset($_GET['sort_by']) ? sanitize_input($_GET['sort_by']) : 'submission_date';
$sort_order = isset($_GET['sort_order']) ? sanitize_input($_GET['sort_order']) : 'desc';

// تصفية البيانات إذا كان هناك بحث
if (!empty($search)) {
    $teachers = array_filter($teachers, function($teacher) use ($search) {
        $search = strtolower($search);
        return strpos(strtolower($teacher['last_name'] . ' ' . $teacher['first_name']), $search) !== false ||
               strpos(strtolower($teacher['phone_number']), $search) !== false ||
               strpos(strtolower($teacher['current_school']), $search) !== false;
    });
}

// فرز البيانات
usort($teachers, function($a, $b) use ($sort_by, $sort_order) {
    $valueA = $a[$sort_by] ?? '';
    $valueB = $b[$sort_by] ?? '';
    
    if ($sort_order === 'asc') {
        return $valueA <=> $valueB;
    } else {
        return $valueB <=> $valueA;
    }
});
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - منصة مقاطعة عين ولمان9</title>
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
            min-height: 100vh;
        }
        
        .admin-container {
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Dashboard Header */
        .dashboard-header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: var(--border-radius-lg);
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow-lg);
            display: flex;
            justify-content: between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .dashboard-title {
            font-size: 2.2rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 800;
        }
        
        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: var(--border-radius);
            padding: 1.5rem;
            text-align: center;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 1rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .stat-label {
            color: var(--text-secondary);
            font-size: 1rem;
            font-weight: 600;
        }

        /* Tabs */
        .tabs {
            display: flex;
            background: rgba(255, 255, 255, 0.95);
            border-radius: var(--border-radius);
            margin-bottom: 2rem;
            overflow-x: auto;
        }
        
        .tab {
            padding: 1rem 2rem;
            cursor: pointer;
            font-weight: 600;
            transition: var(--transition);
            border-bottom: 3px solid transparent;
            white-space: nowrap;
        }
        
        .tab.active {
            color: var(--primary);
            border-bottom: 3px solid var(--primary);
            background: rgba(102, 126, 234, 0.1);
        }
        
        .tab-content {
            display: none;
            background: rgba(255, 255, 255, 0.95);
            border-radius: var(--border-radius-lg);
            padding: 2rem;
            box-shadow: var(--shadow-lg);
        }
        
        .tab-content.active {
            display: block;
            animation: fadeInUp 0.5s ease-out;
        }

        /* Filters */
        .filters {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: rgba(247, 250, 252, 0.9);
            border-radius: var(--border-radius);
        }
        
        .filter-group {
            margin-bottom: 1rem;
        }
        
        .filter-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--text-primary);
        }
        
        .filter-group input,
        .filter-group select {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid var(--gray-300);
            border-radius: var(--border-radius);
            background: white;
            transition: var(--transition);
        }
        
        .filter-group input:focus,
        .filter-group select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
            outline: none;
        }

        /* Actions */
        .actions-bar {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: var(--border-radius);
            cursor: pointer;
            font-weight: 600;
            font-size: 0.9rem;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
        }
        
        .btn-success {
            background: linear-gradient(135deg, var(--success), #00b4db);
            color: white;
        }
        
        .btn-danger {
            background: linear-gradient(135deg, var(--danger), #e84393);
            color: white;
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, var(--gray-500), var(--gray-600));
            color: white;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        /* Tables */
        .table-container {
            overflow-x: auto;
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-md);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }
        
        th, td {
            padding: 1rem;
            text-align: right;
            border-bottom: 1px solid var(--gray-200);
        }
        
        th {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            font-weight: 600;
            position: sticky;
            top: 0;
        }
        
        tr:nth-child(even) {
            background-color: var(--gray-100);
        }
        
        tr:hover {
            background-color: rgba(102, 126, 234, 0.05);
        }
        
        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }
        
        .btn-sm {
            padding: 0.5rem 0.75rem;
            font-size: 0.8rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .admin-container {
                padding: 10px;
            }
            
            .dashboard-header {
                padding: 1.5rem;
                text-align: center;
                flex-direction: column;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .tabs {
                flex-direction: column;
            }
            
            .tab {
                padding: 1rem;
                text-align: center;
            }
            
            .filters {
                grid-template-columns: 1fr;
            }
            
            .actions-bar {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
        }

        /* Animations */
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
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Dashboard Header -->
        <div class="dashboard-header">
            <h1 class="dashboard-title">📊 لوحة تحكم المسؤول</h1>
            <div class="header-actions">
                <a href="../index.php" class="btn btn-secondary">
                    <i class="fas fa-home"></i> الرئيسية
                </a>
                <form action="logout.php" method="POST" style="display: inline;">
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-sign-out-alt"></i> تسجيل الخروج
                    </button>
                </form>
            </div>
        </div>

        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <div class="stat-number"><?php echo $stats['total_teachers']; ?></div>
                <div class="stat-label">إجمالي الأساتذة</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-school"></i>
                </div>
                <div class="stat-number"><?php echo $stats['total_schools']; ?></div>
                <div class="stat-label">إجمالي المدارس</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="stat-number"><?php echo $stats['recent_submissions']; ?></div>
                <div class="stat-label">التسجيلات الحديثة</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-database"></i>
                </div>
                <div class="stat-number"><?php echo $stats['total_teachers'] + $stats['total_schools']; ?></div>
                <div class="stat-label">إجمالي السجلات</div>
            </div>
        </div>

        <!-- Tabs -->
        <div class="tabs">
            <div class="tab active" onclick="switchTab('teachers')">بيانات الأساتذة</div>
            <div class="tab" onclick="switchTab('schools')">بيانات المدارس</div>
            <div class="tab" onclick="switchTab('reports')">التقارير والإحصائيات</div>
        </div>

        <!-- Teachers Tab -->
        <div id="teachers-tab" class="tab-content active">
            <!-- Filters -->
            <div class="filters">
                <div class="filter-group">
                    <label for="search-teachers">🔍 البحث:</label>
                    <input type="text" id="search-teachers" placeholder="ابحث بالاسم أو الهاتف أو المدرسة..." 
                           value="<?php echo $search; ?>" oninput="filterTeachers()">
                </div>
                
                <div class="filter-group">
                    <label for="sort-teachers">📋 الفرز حسب:</label>
                    <select id="sort-teachers" onchange="sortTeachers()">
                        <option value="submission_date" <?php echo $sort_by === 'submission_date' ? 'selected' : ''; ?>>تاريخ التسجيل</option>
                        <option value="last_name" <?php echo $sort_by === 'last_name' ? 'selected' : ''; ?>>الاسم</option>
                        <option value="score" <?php echo $sort_by === 'score' ? 'selected' : ''; ?>>النقطة</option>
                        <option value="employment_date" <?php echo $sort_by === 'employment_date' ? 'selected' : ''; ?>>تاريخ التعيين</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="sort-order">🔄 اتجاه الفرز:</label>
                    <select id="sort-order" onchange="sortTeachers()">
                        <option value="desc" <?php echo $sort_order === 'desc' ? 'selected' : ''; ?>>تنازلي</option>
                        <option value="asc" <?php echo $sort_order === 'asc' ? 'selected' : ''; ?>>تصاعدي</option>
                    </select>
                </div>
            </div>

            <!-- Actions -->
            <div class="actions-bar">
                <form method="POST" action="">
                    <input type="hidden" name="action" value="export_teachers">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-file-excel"></i> تصدير Excel
                    </button>
                </form>
                
                <button class="btn btn-primary" onclick="window.print()">
                    <i class="fas fa-print"></i> طباعة
                </button>
                
                <a href="../index.php?form=teacher" class="btn btn-secondary">
                    <i class="fas fa-plus"></i> إضافة أستاذ جديد
                </a>
            </div>

            <!-- Teachers Table -->
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>الاسم الكامل</th>
                            <th>الهاتف</th>
                            <th>المدرسة</th>
                            <th>الصفة</th>
                            <th>النقطة</th>
                            <th>تاريخ التسجيل</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($teachers)): ?>
                            <tr>
                                <td colspan="8" style="text-align: center; padding: 2rem; color: var(--gray-500);">
                                    <i class="fas fa-inbox" style="font-size: 3rem; margin-bottom: 1rem; display: block;"></i>
                                    لا توجد بيانات أساتذة
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($teachers as $index => $teacher): ?>
                                <tr>
                                    <td><?php echo $index + 1; ?></td>
                                    <td><?php echo htmlspecialchars($teacher['last_name'] . ' ' . $teacher['first_name']); ?></td>
                                    <td><?php echo htmlspecialchars($teacher['phone_number']); ?></td>
                                    <td><?php echo htmlspecialchars($teacher['current_school'] ?? 'غير محدد'); ?></td>
                                    <td><?php echo htmlspecialchars($teacher['position']); ?></td>
                                    <td><?php echo $teacher['score'] ? number_format($teacher['score'], 2) : 'غير محدد'; ?></td>
                                    <td><?php echo date('Y/m/d', strtotime($teacher['submission_date'])); ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn btn-primary btn-sm" onclick="viewTeacher(<?php echo $teacher['id']; ?>)">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <form method="POST" action="" style="display: inline;">
                                                <input type="hidden" name="action" value="delete_teacher">
                                                <input type="hidden" name="id" value="<?php echo $teacher['id']; ?>">
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد من الحذف؟')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Schools Tab -->
        <div id="schools-tab" class="tab-content">
            <!-- Schools Content Similar to Teachers -->
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>اسم المدرسة</th>
                            <th>المدير</th>
                            <th>عدد التلاميذ</th>
                            <th>عدد الأساتذة</th>
                            <th>نظام الدوام</th>
                            <th>تاريخ التسجيل</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($schools)): ?>
                            <tr>
                                <td colspan="8" style="text-align: center; padding: 2rem; color: var(--gray-500);">
                                    <i class="fas fa-inbox" style="font-size: 3rem; margin-bottom: 1rem; display: block;"></i>
                                    لا توجد بيانات مدارس
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($schools as $index => $school): ?>
                                <tr>
                                    <td><?php echo $index + 1; ?></td>
                                    <td><?php echo htmlspecialchars($school['school_name']); ?></td>
                                    <td><?php echo htmlspecialchars($school['director_name']); ?></td>
                                    <td><?php echo number_format($school['total_students_count']); ?></td>
                                    <td><?php echo number_format($school['arabic_teachers_count'] + $school['french_teachers_count'] + $school['english_teachers_count']); ?></td>
                                    <td><?php echo htmlspecialchars($school['shift_system']); ?></td>
                                    <td><?php echo date('Y/m/d', strtotime($school['submission_date'])); ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn btn-primary btn-sm" onclick="viewSchool(<?php echo $school['id']; ?>)">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <form method="POST" action="" style="display: inline;">
                                                <input type="hidden" name="action" value="delete_school">
                                                <input type="hidden" name="id" value="<?php echo $school['id']; ?>">
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد من الحذف؟')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Reports Tab -->
        <div id="reports-tab" class="tab-content">
            <div style="text-align: center; padding: 3rem; color: var(--gray-600);">
                <i class="fas fa-chart-line" style="font-size: 4rem; margin-bottom: 1rem;"></i>
                <h2>التقارير والإحصائيات المتقدمة</h2>
                <p>سيتم تطوير هذه الصفحة في الإصدارات القادمة</p>
            </div>
        </div>
    </div>

    <script>
        // تبديل علامات التبويب
        function switchTab(tabName) {
            // إخفاء جميع المحتويات
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // إلغاء تنشيط جميع علامات التبويب
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // إظهار المحتوى المحدد وتنشيط علامة التبويب
            document.getElementById(tabName + '-tab').classList.add('active');
            event.target.classList.add('active');
            
            // حفظ التبويب النشط في URL
            const url = new URL(window.location);
            url.searchParams.set('tab', tabName);
            window.history.replaceState({}, '', url);
        }

        // تصفية وفرز البيانات
        function filterTeachers() {
            const search = document.getElementById('search-teachers').value;
            const url = new URL(window.location);
            url.searchParams.set('search', search);
            window.location.href = url.toString();
        }

        function sortTeachers() {
            const sortBy = document.getElementById('sort-teachers').value;
            const sortOrder = document.getElementById('sort-order').value;
            const url = new URL(window.location);
            url.searchParams.set('sort_by', sortBy);
            url.searchParams.set('sort_order', sortOrder);
            window.location.href = url.toString();
        }

        // عرض التفاصيل
        function viewTeacher(id) {
            window.open(`teacher_details.php?id=${id}`, '_blank');
        }

        function viewSchool(id) {
            window.open(`school_details.php?id=${id}`, '_blank');
        }

        // تهيئة التبويب النشط من URL
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const activeTab = urlParams.get('tab');
            
            if (activeTab) {
                switchTab(activeTab);
            }
        });
    </script>
</body>
</html>