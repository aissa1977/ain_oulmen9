<?php
session_start();
require_once 'config.php';
require_once 'includes/functions.php';

// معالجة إرسال النماذج
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'process.php';
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة مقاطعة عين ولمان9 التربوية</title>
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
            overflow-x: hidden;
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Animated Background */
        .bg-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .bg-animation::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.03)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
            animation: float 20s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(1deg); }
        }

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

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }

        /* Header Styles */
        header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            color: var(--text-primary);
            padding: 1rem 0;
            box-shadow: var(--shadow-md);
            position: sticky;
            top: 0;
            z-index: 100;
            animation: slideInLeft 0.8s ease-out;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .logo {
            display: flex;
            align-items: center;
            animation: fadeInUp 1s ease-out;
        }
        
        .logo-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: var(--border-radius);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: 15px;
            box-shadow: var(--shadow-md);
            animation: pulse 3s ease-in-out infinite;
        }

        .logo-icon i {
            font-size: 1.8rem;
            color: white;
        }
        
        .logo h1 {
            font-size: clamp(1.2rem, 3vw, 2rem);
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .admin-info {
            display: flex;
            align-items: center;
            background: var(--gray-100);
            padding: 10px 15px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-sm);
            animation: fadeInUp 1.2s ease-out;
        }
        
        .admin-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            margin-left: 12px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
            box-shadow: var(--shadow-sm);
        }

        .user-details h3 {
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 2px;
        }

        .user-details p {
            font-size: 0.8rem;
            color: var(--gray-600);
        }

        /* Navigation */
        nav {
            background: rgba(45, 55, 72, 0.95);
            backdrop-filter: blur(20px);
            padding: 0.8rem 0;
            box-shadow: var(--shadow-sm);
        }
        
        .nav-links {
            display: flex;
            list-style: none;
            justify-content: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .nav-links li {
            margin: 0 5px;
        }
        
        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: var(--border-radius);
            transition: var(--transition);
            font-weight: 500;
            position: relative;
            overflow: hidden;
        }

        .nav-links a::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .nav-links a:hover::before {
            left: 100%;
        }
        
        .nav-links a:hover, .nav-links a.active {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        /* Main Content Container */
        .main-container {
            min-height: calc(100vh - 140px);
            padding: 2rem 0;
        }
        
        /* Welcome Section */
        .welcome-section {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-lg);
            padding: 3rem 2rem;
            text-align: center;
            margin-bottom: 3rem;
            animation: fadeInUp 1s ease-out;
            position: relative;
            overflow: hidden;
        }

        .welcome-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(102, 126, 234, 0.05) 0%, transparent 50%);
            animation: float 15s ease-in-out infinite;
        }

        .welcome-section h2 {
            font-size: clamp(1.8rem, 4vw, 3rem);
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1.5rem;
            font-weight: 800;
            position: relative;
            z-index: 1;
        }
        
        .welcome-section p {
            color: var(--text-secondary);
            margin-bottom: 2rem;
            font-size: 1.2rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            position: relative;
            z-index: 1;
        }

        /* Action Cards */
        .actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }
        
        .action-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-lg);
            padding: 2.5rem 2rem;
            text-align: center;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            animation: fadeInUp 1s ease-out;
        }

        .action-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
        }
        
        .action-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: var(--shadow-lg);
        }
        
        .action-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
            box-shadow: var(--shadow-md);
            animation: pulse 3s ease-in-out infinite;
        }
        
        .action-card h3 {
            color: var(--text-primary);
            margin-bottom: 1rem;
            font-size: 1.5rem;
            font-weight: 700;
        }
        
        .action-card p {
            color: var(--text-secondary);
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        /* Enhanced Buttons */
        .btn {
            padding: 14px 28px;
            border: none;
            border-radius: var(--border-radius);
            cursor: pointer;
            font-weight: 600;
            font-size: 1rem;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            box-shadow: var(--shadow-md);
        }
        
        .btn-success {
            background: linear-gradient(135deg, var(--success), #00b4db);
            color: white;
            box-shadow: var(--shadow-md);
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--danger), #e84393);
            color: white;
            box-shadow: var(--shadow-md);
        }

        .btn-secondary {
            background: linear-gradient(135deg, var(--gray-500), var(--gray-600));
            color: white;
            box-shadow: var(--shadow-md);
        }
        
        .btn-large {
            padding: 18px 36px;
            font-size: 1.1rem;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .btn:active {
            transform: translateY(0);
        }

        /* Form Styles */
        .form-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-lg);
            padding: 3rem 2rem;
            margin: 2rem 0;
            animation: fadeInUp 0.8s ease-out;
        }
        
        .form-header {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .form-header h2 {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1rem;
            font-size: 2.2rem;
            font-weight: 700;
        }

        .form-header p {
            color: var(--text-secondary);
            font-size: 1.1rem;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }

        @media (min-width: 768px) {
            .form-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (min-width: 1024px) {
            .form-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--text-primary);
            font-size: 0.95rem;
        }
        
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid var(--gray-300);
            border-radius: var(--border-radius);
            font-size: 1rem;
            transition: var(--transition);
            background: white;
            font-family: inherit;
        }
        
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
            outline: none;
            transform: translateY(-1px);
        }

        .form-group .required {
            color: var(--danger);
            font-weight: bold;
        }
        
        .form-actions {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 3rem;
            flex-wrap: wrap;
        }

        /* Enhanced Dashboard */
        .admin-dashboard {
            display: none;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-lg);
            padding: 3rem 2rem;
            margin: 2rem 0;
            animation: fadeInUp 0.8s ease-out;
        }
        
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 3rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid var(--gray-200);
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .dashboard-title {
            font-size: 2rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 700;
        }

        /* Enhanced Stats Cards */
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.9);
            border-radius: var(--border-radius);
            padding: 2rem 1.5rem;
            box-shadow: var(--shadow-md);
            display: flex;
            align-items: center;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }
        
        .stat-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-left: 1.5rem;
            color: white;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            box-shadow: var(--shadow-md);
        }
        
        .stat-content {
            flex: 1;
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
        
        .stat-title {
            color: var(--text-secondary);
            font-size: 1rem;
            font-weight: 600;
        }

        /* Enhanced Filters */
        .filters {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
            padding: 2rem;
            background: rgba(247, 250, 252, 0.8);
            backdrop-filter: blur(10px);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-sm);
        }
        
        .filter-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--text-primary);
        }
        
        .filter-group select, .filter-group input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid var(--gray-300);
            border-radius: var(--border-radius);
            background: white;
            transition: var(--transition;
        }

        .filter-group select:focus, .filter-group input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
            outline: none;
        }
        
        .dashboard-actions {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        /* Enhanced Table */
        .table-responsive {
            overflow-x: auto;
            margin-bottom: 2rem;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-md);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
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
            font-size: 0.95rem;
        }
        
        tr:nth-child(even) {
            background-color: var(--gray-100);
        }
        
        tr:hover {
            background-color: rgba(102, 126, 234, 0.1);
            transform: scale(1.01);
            transition: var(--transition);
        }
        
        .action-cell {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
        }

        /* Enhanced Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(10px);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            animation: fadeInUp 0.3s ease-out;
        }
        
        .modal-content {
            background: white;
            width: 90%;
            max-width: 500px;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-lg);
            padding: 3rem 2rem;
            text-align: center;
            animation: fadeInUp 0.5s ease-out;
        }
        
        .modal-icon {
            font-size: 4rem;
            color: var(--success);
            margin-bottom: 1.5rem;
            animation: pulse 2s ease-in-out infinite;
        }
        
        .modal h3 {
            margin-bottom: 1rem;
            color: var(--text-primary);
            font-size: 1.5rem;
            font-weight: 700;
        }
        
        .modal p {
            margin-bottom: 2rem;
            color: var(--text-secondary);
            line-height: 1.6;
        }

        /* Contact Info Enhancement */
        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }

        .contact-card {
            background: rgba(255, 255, 255, 0.9);
            border-radius: var(--border-radius);
            padding: 2rem;
            text-align: center;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
        }

        .contact-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .contact-icon {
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

        /* Footer Enhancement */
        footer {
            background: rgba(45, 55, 72, 0.95);
            backdrop-filter: blur(20px);
            color: white;
            padding: 3rem 0 1rem;
            margin-top: 3rem;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .footer-section h3 {
            margin-bottom: 1rem;
            color: var(--accent);
            font-weight: 700;
        }

        .footer-section p, .footer-section a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: var(--transition);
        }

        .footer-section a:hover {
            color: var(--accent);
        }
        
        .contact-info {
            display: flex;
            align-items: center;
            margin-bottom: 0.8rem;
        }
        
        .contact-info i {
            margin-left: 10px;
            color: var(--accent);
        }
        
        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.7);
        }

        
        .btn-info {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
            box-shadow: var(--shadow-md);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                padding: 0 15px;
            }

            .header-content {
                text-align: center;
            }

            .nav-links {
                justify-content: center;
            }

            .nav-links a {
                padding: 10px 15px;
                font-size: 0.9rem;
            }

            .welcome-section {
                padding: 2rem 1.5rem;
            }

            .action-card {
                padding: 2rem 1.5rem;
            }

            .form-container {
                padding: 2rem 1.5rem;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }

            .dashboard-header {
                flex-direction: column;
                text-align: center;
            }

            .dashboard-actions {
                justify-content: center;
            }

            .stats-cards {
                grid-template-columns: 1fr;
            }

            .filters {
                grid-template-columns: 1fr;
            }

            table {
                font-size: 0.9rem;
            }

            th, td {
                padding: 0.8rem 0.5rem;
            }
        }

        @media (max-width: 480px) {
            .logo h1 {
                font-size: 1.2rem;
            }

            .welcome-section h2 {
                font-size: 1.8rem;
            }

            .welcome-section p {
                font-size: 1rem;
            }

            .action-icon {
                width: 60px;
                height: 60px;
                font-size: 1.5rem;
            }

            .btn-large {
                padding: 14px 24px;
                font-size: 1rem;
            }
        }

        /* Loading Animation */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Tooltip */
        .tooltip {
            position: relative;
            cursor: help;
        }

        .tooltip::before {
            content: attr(data-tooltip);
            position: absolute;
            bottom: 125%;
            left: 50%;
            transform: translateX(-50%);
            background: var(--dark);
            color: white;
            padding: 8px 12px;
            border-radius: var(--border-radius);
            font-size: 0.8rem;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: var(--transition);
            z-index: 1000;
        }

        .tooltip:hover::before {
            opacity: 1;
            visibility: visible;
        }

        /* Tabs for Admin Dashboard */
        .tabs {
            display: flex;
            margin-bottom: 2rem;
            border-bottom: 2px solid var(--gray-300);
        }

        .tab {
            padding: 1rem 2rem;
            cursor: pointer;
            font-weight: 600;
            transition: var(--transition);
            border-bottom: 3px solid transparent;
        }

        .tab.active {
            color: var(--primary);
            border-bottom: 3px solid var(--primary);
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
            animation: fadeInUp 0.5s ease-out;
        }
    </style>
</head>
<body>
    <div class="bg-animation"></div>

    <!-- Header -->
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <div class="logo-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h1>منصة مقاطعة عين ولمان9 التربوية</h1>
                </div>
                <div class="admin-info">
                    <div class="user-details">
                        <h3 id="userGreeting">مرحباً بك</h3>
                        <p id="userRole">زائر</p>
                    </div>
                    <div class="admin-avatar" id="userAvatar">
                        <i class="fas fa-user"></i>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Navigation -->
    <nav>
        <div class="container">
            <ul class="nav-links">
                <li><a href="index.php" class="<?php echo (!isset($_GET['form']) || $_GET['form'] === 'main') ? 'active' : ''; ?>"><i class="fas fa-home"></i> الرئيسية</a></li>
                <li><a href="index.php?form=teacher" class="<?php echo (isset($_GET['form']) && $_GET['form'] === 'teacher') ? 'active' : ''; ?>"><i class="fas fa-user-edit"></i> بيانات الأساتذة</a></li>
                <li><a href="index.php?form=school" class="<?php echo (isset($_GET['form']) && $_GET['form'] === 'school') ? 'active' : ''; ?>"><i class="fas fa-school"></i> بيانات المدارس</a></li>
                <li><a href="admin/login.php"><i class="fas fa-user-shield"></i> الدخول كمسؤول</a></li>
                <li><a href="index.php?form=contact" class="<?php echo (isset($_GET['form']) && $_GET['form'] === 'contact') ? 'active' : ''; ?>"><i class="fas fa-phone"></i> اتصل بنا</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container">
        <div class="main-container">
            <?php
            // تحديد المحتوى المعروض بناءً على المعامل
            $form = isset($_GET['form']) ? $_GET['form'] : 'main';
            
            switch ($form) {
                case 'teacher':
                    include 'includes/teacher-form.php';
                    break;
                case 'school':
                    include 'includes/school-form.php';
                    break;
                case 'contact':
                    include 'includes/contact-info.php';
                    break;
                default:
                    include 'includes/main-page.php';
                    break;
            }
            ?>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>عن المنصة</h3>
                    <p>منصة مقاطعة عين ولمان9 التربوية تهدف إلى تحديث وتطوير عملية جمع وإدارة بيانات الأساتذة باستخدام أحدث التقنيات.</p>
                </div>
                <div class="footer-section">
                    <h3>تواصل معنا</h3>
                    <div class="contact-info">
                        <i class="fas fa-phone"></i>
                        <p> الهاتف: 0771885953</p>
                    </div>
                    <div class="contact-info">
                        <i class="fas fa-envelope"></i>
                        <p> البريد: ainazel8@yahoo.com</p>
                    </div>
                    <div class="contact-info">
                        <i class="fas fa-map-marker-alt"></i>
                        <p> مقاطعة عين ولمان9</p>
                    </div>
                </div>
                <div class="footer-section">
                    <h3>روابط سريعة</h3>
                    <p><a href="index.php?form=teacher">بيانات الأساتذة</a></p>
                    <p><a href="index.php?form=school">بيانات المدارس</a></p>
                    <p><a href="admin/login.php">دخول المسؤول</a></p>
                    <p><a href="index.php?form=contact">اتصل بنا</a></p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>© 2024 منصة مقاطعة عين ولمان9 التربوية. جميع الحقوق محفوظة. تم التطوير بأحدث التقنيات.</p>
            </div>
        </div>
    </footer>

    <!-- Enhanced Success Modal -->
    <div class="modal" id="successModal">
        <div class="modal-content">
            <div class="modal-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h3>✨ تم حفظ البيانات بنجاح!</h3>
            <p>شكراً لك على تعبئة بياناتك. تم حفظ المعلومات بنجاح وبشكل آمن في نظامنا.</p>
            <div class="modal-actions">
                <button class="btn btn-primary btn-large" onclick="closeModal()">
                    <i class="fas fa-thumbs-up"></i> ممتاز
                </button>
            </div>
        </div>
    </div>

    <script>
        // دوال JavaScript الأساسية
        function showMainPage() {
            window.location.href = 'index.php';
        }

        function showTeacherForm() {
            window.location.href = 'index.php?form=teacher';
        }

        function showSchoolForm() {
            window.location.href = 'index.php?form=school';
        }

        function showContactInfo() {
            window.location.href = 'index.php?form=contact';
        }

        function closeModal() {
            document.getElementById('successModal').style.display = 'none';
            showMainPage();
        }

        // إغلاق النافذة المنبثقة عند النقر خارجها
        window.addEventListener('click', (e) => {
            const modal = document.getElementById('successModal');
            if (modal && e.target === modal) {
                closeModal();
            }
        });

        // دوال متقدمة للاتصال مع الخادم
        async function submitForm(formData, endpoint) {
            try {
                const response = await fetch(endpoint, {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    document.getElementById('successModal').style.display = 'flex';
                } else {
                    alert(result.message);
                }
                
                return result;
            } catch (error) {
                console.error('Error:', error);
                alert('حدث خطأ أثناء الإرسال');
            }
        }

        // إظهار الإشعارات
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `notification notification-${type}`;
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: ${type === 'success' ? '#4facfe' : type === 'error' ? '#fd79a8' : '#667eea'};
                color: white;
                padding: 15px 20px;
                border-radius: 12px;
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
                z-index: 1001;
                animation: slideInLeft 0.5s ease-out;
                max-width: 300px;
                font-weight: 500;
            `;
            notification.textContent = message;
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.animation = 'fadeInUp 0.5s ease-out reverse';
                setTimeout(() => notification.remove(), 500);
            }, 3000);
        }

        // معالجة نماذج HTML
        document.addEventListener('DOMContentLoaded', function() {
            // معالجة نموذج الأساتذة
            const teacherForm = document.getElementById('dataForm');
            if (teacherForm) {
                teacherForm.addEventListener('submit', async (e) => {
                    e.preventDefault();
                    
                    const formData = new FormData(teacherForm);
                    formData.append('form_type', 'teacher');
                    
                    const submitBtn = teacherForm.querySelector('button[type="submit"]');
                    const originalText = submitBtn.innerHTML;
                    
                    submitBtn.innerHTML = '<div class="loading"></div> جاري الحفظ...';
                    submitBtn.disabled = true;
                    
                    await submitForm(formData, 'process.php');
                    
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                });
            }

            // معالجة نموذج المدارس
            const schoolForm = document.getElementById('schoolDataForm');
            if (schoolForm) {
                schoolForm.addEventListener('submit', async (e) => {
                    e.preventDefault();
                    
                    const formData = new FormData(schoolForm);
                    formData.append('form_type', 'school');
                    
                    const submitBtn = schoolForm.querySelector('button[type="submit"]');
                    const originalText = submitBtn.innerHTML;
                    
                    submitBtn.innerHTML = '<div class="loading"></div> جاري الحفظ...';
                    submitBtn.disabled = true;
                    
                    await submitForm(formData, 'process.php');
                    
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                });
            }
        });

        // دوال الطباعة
        function printForm() {
            window.print();
        }

        function printSchoolForm() {
            window.print();
        }

        // دوال التصدير
        function exportSchoolFormToPDF() {
            alert('سيتم تطوير خاصية التصدير إلى PDF في الإصدارات القادمة');
        }

        function exportToExcel() {
            alert('سيتم تطوير خاصية التصدير إلى Excel في الإصدارات القادمة');
        }
    </script>
</body>
</html>