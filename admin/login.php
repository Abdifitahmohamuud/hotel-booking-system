<?php
session_start();
require_once '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Toos u qaado xogta (Looma baahna real_escape_string haddii la isticmaalayo prepared statements)
    $username = $_POST['username'];
    $password = $_POST['password'];

    // 2. Diyaarinta SQL-ka adoo isticmaalaya "Placeholder" oo ah ?
    // Tani waxay ka hortagtaa in hacker-ku dhex geliyo code SQL ah
    $stmt = $conn->prepare("SELECT id, username, password, is_super FROM admins WHERE username = ?");
    
    // 3. Isku xir xogta (s = string)
    $stmt->bind_param("s", $username);
    
    // 4. Fuli query-ga
    $stmt->execute();
    
    // 5. Hel natiijada
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();

        if (password_verify($password, $admin['password'])) {
            // Success: Keydi xogta session-ka
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_user'] = $admin['username'];
            $_SESSION['is_super'] = $admin['is_super'];

            header("Location: home.php");
            exit();
        } else {
            echo "<script>alert('Password-ku waa khaldan yahay!'); window.location='login.php';</script>";
            exit();
        }
    } else {
        echo "<script>alert('Username-kaas ma jiro!'); window.location='login.php';</script>";
        exit();
    }
    
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Grand Horizon Login</title>
</head>
<body style="margin: 0; padding: 0; font-family: 'Poppins', sans-serif; background: url('https://images.unsplash.com/photo-1551882547-ff43c63e1c2d?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat; height: 100vh; display: flex; align-items: center; justify-content: center;">

    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.6); z-index: 1;"></div>

    <div style="position: relative; z-index: 2; width: 400px; background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(15px); border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 20px; padding: 40px; box-shadow: 0 15px 35px rgba(0,0,0,0.5); text-align: center; color: white;">
        
        <div style="width: 80px; height: 80px; background: #d4af37; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; box-shadow: 0 0 20px rgba(212, 175, 55, 0.5);">
            <span style="font-size: 2rem; font-weight: bold; color: #1e272e;">GH</span>
        </div>

        <h2 style="margin: 0; letter-spacing: 2px; text-transform: uppercase; font-size: 1.5rem;">Admin Access</h2>
        <p style="font-size: 0.8rem; opacity: 0.7; margin-top: 5px;">Grand Horizon Management Portal</p>

        <form action="login.php" method="POST" style="margin-top: 30px;">
            
            <div style="margin-bottom: 20px; text-align: left;">
                <label style="font-size: 0.75rem; color: #d4af37; font-weight: bold; margin-left: 5px;">ADMIN USERNAME</label>
                <input type="text" name="username" placeholder="Enter username" required 
                    style="width: 100%; padding: 15px; margin-top: 5px; background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.3); border-radius: 10px; color: white; outline: none; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 30px; text-align: left;">
                <label style="font-size: 0.75rem; color: #d4af37; font-weight: bold; margin-left: 5px;">SECURITY PASSWORD</label>
                <input type="password" name="password" placeholder="••••••••" required 
                    style="width: 100%; padding: 15px; margin-top: 5px; background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.3); border-radius: 10px; color: white; outline: none; box-sizing: border-box;">
            </div>

            <button type="submit" style="width: 100%; padding: 15px; background: #d4af37; border: none; border-radius: 10px; color: #1e272e; font-weight: bold; font-size: 1rem; cursor: pointer; transition: 0.3s; text-transform: uppercase; letter-spacing: 1px;">
                ENTER DASHBOARD
            </button>
        </form>

        <div style="margin-top: 25px;">
            <a href="../home.php" style="color: rgba(255,255,255,0.5); text-decoration: none; font-size: 0.8rem;">&larr; Return to Guest Website</a>
        </div>
    </div>

</body>
</html>