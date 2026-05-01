<?php
session_start();

require_once '../../config/db.php';
$check_admins = $conn->query("SELECT COUNT(*) as c FROM admins");
$admin_exists = ($check_admins->fetch_assoc()['c'] > 0);

// 1. Hubi haddii Admin-ku uu Login yahay (ama haddii system-ku uu maran yahay)
if ($admin_exists) {
    if (!isset($_SESSION['admin_id'])) {
        header("Location: ../login.php");
        exit();
    }
    
    // 2. Soo qaado xogta session-ka
    $admin_user = $_SESSION['admin_user'];
    $is_super = $_SESSION['is_super']; 

    // 3. Hubi inuu yahay Super Admin
    if ($is_super != 1) {
        header("Location: ../home.php");
        exit();
    }
} else {
    // SETUP MODE: No admins exist, allow access to create the first one
    $admin_user = "System Setup";
    $_SESSION['is_super'] = 1;
}

// 4. Maamul bogga la rabo in la muujiyo
$page = isset($_GET['page']) ? $_GET['page'] : 'super_dashboard';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin | Grand Horizon System</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #d4af37;
            --primary-dark: #b8962d;
            --secondary: #1a1a2e; /* Darker for Super Admin */
            --bg-light: #f4f7f6;
            --text-dark: #2d3436;
            --text-muted: #636e72;
            --white: #ffffff;
            --sidebar-width: 280px;
            --transition: all 0.3s ease;
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            display: flex;
            height: 100vh;
            background-color: var(--bg-light);
            color: var(--text-dark);
        }

        /* Sidebar Styling */
        aside {
            width: var(--sidebar-width);
            background-color: var(--secondary);
            color: var(--white);
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100%;
            box-shadow: 4px 0 15px rgba(0,0,0,0.1);
            z-index: 100;
        }

        .sidebar-header {
            padding: 40px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-header h2 {
            color: var(--primary);
            margin: 0;
            letter-spacing: 3px;
            font-weight: 700;
            font-size: 1.5rem;
        }

        .sidebar-header p {
            font-size: 0.75rem;
            opacity: 0.6;
            margin-top: 5px;
            text-transform: uppercase;
        }

        nav {
            flex: 1;
            padding: 20px 0;
            overflow-y: auto;
        }

        nav a {
            display: flex;
            align-items: center;
            padding: 14px 25px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
            border-left: 4px solid transparent;
            transition: var(--transition);
        }

        nav a:hover {
            color: var(--primary);
            background: rgba(255,255,255,0.05);
        }

        nav a.active {
            color: var(--primary);
            background: rgba(255,255,255,0.08);
            border-left: 4px solid var(--primary);
        }

        nav a span {
            margin-right: 12px;
            font-size: 1.2rem;
        }

        .sidebar-footer {
            padding: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .logout-btn {
            display: flex;
            align-items: center;
            color: #ff7675;
            text-decoration: none;
            font-weight: 600;
            padding: 10px;
            border-radius: 8px;
            transition: var(--transition);
        }

        .logout-btn:hover {
            background: rgba(255, 118, 117, 0.1);
        }

        /* Main Content */
        main {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 40px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        header h1 {
            text-transform: capitalize;
            color: var(--secondary);
            margin: 0;
            font-weight: 700;
            font-size: 2rem;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            background: var(--white);
            padding: 10px 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        .admin-profile img {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            margin-right: 12px;
            background: #eee;
        }

        .content-section {
            background: var(--white);
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
            min-height: 70vh;
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        ::-webkit-scrollbar-thumb {
            background: #ccc;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #bbb;
        }
    </style>
</head>
<body>

    <aside>
        <div class="sidebar-header">
            <h2>SYSTEM ADMIN</h2>
            <p>Main Portal Overview</p>
        </div>

        <nav>
            <a href="home.php?page=super_dashboard" class="<?= $page == 'super_dashboard' ? 'active' : '' ?>">
                <span>📊</span> System Dashboard
            </a>
            <a href="home.php?page=manage_hotels" class="<?= $page == 'manage_hotels' ? 'active' : '' ?>">
                <span>🏢</span> Manage Hotels
            </a>
            <a href="home.php?page=manage_admins" class="<?= $page == 'manage_admins' ? 'active' : '' ?>">
                <span>🧑‍💼</span> Hotel Admins
            </a>
            <a href="home.php?page=system_finance" class="<?= $page == 'system_finance' ? 'active' : '' ?>">
                <span>💰</span> System Finance
            </a>
            <a href="home.php?page=create_admin" class="<?= $page == 'create_admin' ? 'active' : '' ?>">
                <span>👤</span> Manage Admins
            </a>
            <a href="home.php?page=settings" class="<?= $page == 'settings' ? 'active' : '' ?>">
                <span>⚙️</span> System Settings
            </a>
        </nav>

        <div class="sidebar-footer">
            <a href="../../logout.php" class="logout-btn">
                <span style="margin-right: 10px;">🚪</span> Logout
            </a>
        </div>
    </aside>

    <main>
        <header>
            <h1><?php echo str_replace('_', ' ', $page); ?></h1>
            <div class="admin-profile">
                <img src="https://ui-avatars.com/api/?name=Super+Admin&background=1a1a2e&color=fff" alt="Super Admin">
                <span>Welcome, <strong>System Admin</strong></span>
            </div>
        </header>

        <section class="content-section">
            <?php 
                $file = $page . ".php";
                if (file_exists($file)) {
                    include($file);
                } else {
                    echo "<div style='text-align:center; padding: 50px;'>
                            <h2 style='color:#ff7675;'>404 - Page Not Found</h2>
                            <p>Faylka <strong>$file</strong> lama helin!</p>
                            <a href='home.php?page=super_dashboard' style='color:var(--primary); font-weight:bold;'>Back to Dashboard</a>
                          </div>";
                }
            ?>
        </section>
    </main>

</body>
</html>
