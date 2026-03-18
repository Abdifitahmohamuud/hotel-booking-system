<?php
session_start();

// 1. Hubi haddii Admin-ku uu Login yahay (Authentication Check)
// Haddii uusan Session jirin, wuxuu u tuurayaa bogga login-ka
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// 2. Soo qaado xogta session-ka ee login-ka lagu keydiyay
$admin_user = $_SESSION['admin_user'];
$is_super = $_SESSION['is_super']; // 1 waa Super Admin, 0 waa Admin caadi ah

// 3. Maamul bogga la rabo in la muujiyo
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Grand Horizon</title>
</head>
<body style="margin: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; display: flex; height: 100vh; background-color: #f1f2f6;">

    <aside style="width: 260px; background-color: #2d3436; color: white; display: flex; flex-direction: column; position: fixed; height: 100%; box-shadow: 2px 0 10px rgba(0,0,0,0.2);">
        <div style="padding: 30px 20px; text-align: center; border-bottom: 1px solid #636e72;">
            <h2 style="color: #d4af37; margin: 0; letter-spacing: 2px;">GH ADMIN</h2>
            <p style="font-size: 0.7rem; opacity: 0.6;">Hotel Management System</p>
        </div>

        <nav style="flex: 1; padding: 20px 0;">
            <a href="home.php?page=dashboard" style="display: block; padding: 15px 25px; color: <?php echo $page == 'dashboard' ? '#d4af37' : 'white'; ?>; text-decoration: none; border-left: 4px solid <?php echo $page == 'dashboard' ? '#d4af37' : 'transparent'; ?>; background: <?php echo $page == 'dashboard' ? '#3d4648' : 'none'; ?>;">
                📊 Dashboard
            </a>
            <a href="home.php?page=create_room" style="display: block; padding: 15px 25px; color: <?php echo $page == 'create_room' ? '#d4af37' : 'white'; ?>; text-decoration: none; border-left: 4px solid <?php echo $page == 'create_room' ? '#d4af37' : 'transparent'; ?>;">
                🏨 Create Room
            </a>
            <a href="home.php?page=make_book" style="display: block; padding: 15px 25px; color: <?php echo $page == 'make_book' ? '#d4af37' : 'white'; ?>; text-decoration: none; border-left: 4px solid <?php echo $page == 'make_book' ? '#d4af37' : 'transparent'; ?>;">
                📅 Make Book
            </a>
            <a href="home.php?page=create_admin" style="display: block; padding: 15px 25px; color: <?php echo $page == 'create_admin' ? '#d4af37' : 'white'; ?>; text-decoration: none; border-left: 4px solid <?php echo $page == 'create_admin' ? '#d4af37' : 'transparent'; ?>;">
                👤 Create Admin
            </a>
           
             <a href="home.php?page=check_out" style="display: block; padding: 15px 25px; color: <?php echo $page == 'check_out' ? '#d4af37' : 'white'; ?>; text-decoration: none; border-left: 4px solid <?php echo $page == 'check_out' ? '#d4af37' : 'transparent'; ?>;">
                🧾 Check Out
            </a>
            
             <a href="home.php?page=create_user" style="display: block; padding: 15px 25px; color: <?php echo $page == 'create_user' ? '#d4af37' : 'white'; ?>; text-decoration: none; border-left: 4px solid <?php echo $page == 'create_user' ? '#d4af37' : 'transparent'; ?>;">
                🧾 Create User
            </a>
              <a href="home.php?page=manage_rooms" style="display: block; padding: 15px 25px; color: <?php echo $page == 'manage_rooms' ? '#d4af37' : 'white'; ?>; text-decoration: none; border-left: 4px solid <?php echo $page == 'manage_rooms' ? '#d4af37' : 'transparent'; ?>;">
                🏨 Manage Rooms
            </a>
                <a href="home.php?page=booking_requests" style="display: block; padding: 15px 25px; color: <?php echo $page == 'booking_requests' ? '#d4af37' : 'white'; ?>; text-decoration: none; border-left: 4px solid <?php echo $page == 'booking_requests' ? '#d4af37' : 'transparent'; ?>;">
                    📅 Manage Bookings
             </a>
              <a href="home.php?page=earnings" style="display: block; padding: 15px 25px; color: <?php echo $page == 'earnings' ? '#d4af37' : 'white'; ?>; text-decoration: none; border-left: 4px solid <?php echo $page == 'earnings' ? '#d4af37' : 'transparent'; ?>;">
                💰 Financial Reports
            </a>
              <a href="home.php?page=settings" style="display: block; padding: 15px 25px; color: <?php echo $page == 'settings' ? '#d4af37' : 'white'; ?>; text-decoration: none; border-left: 4px solid <?php echo $page == 'settings' ? '#d4af37' : 'transparent'; ?>;">
                ⚙️ Settings
            </a>
        </nav>

        <div style="padding: 20px; border-top: 1px solid #636e72;">
            <a href="../login.php" style="color: #ff7675; text-decoration: none; font-weight: bold;">🚪 Logout</a>
        </div>
    </aside>

    <main style="flex: 1; margin-left: 260px; padding: 40px; overflow-y: auto;">
        
        <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <h1 style="text-transform: capitalize; color: #2d3436;"><?php echo str_replace('_', ' ', $page); ?></h1>
            <div style="background: white; padding: 10px 20px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
                Welcome, <strong>Admin</strong>
            </div>
        </header>

        <section style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); min-height: 60vh;">
            <?php 
                // Waxay soo kaxaynaysaa faylka uu admin-ku riixay
                $file = $page . ".php";
                if (file_exists($file)) {
                    include($file);
                } else {
                    echo "<h2 style='color:red;'>Faylka $file lama helin!</h2>";
                }
            ?>
        </section>

    </main>

</body>
</html>