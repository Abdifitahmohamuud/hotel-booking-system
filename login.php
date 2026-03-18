
<?php

require_once 'config/db.php';
//session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    // Ka raadi qofka database-ka
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Hubi password-ka (Password Verify wuxuu barbar dhigayaa midka qarsoon ee db ku jira)
        if (password_verify($password, $user['password'])) {
            // Success: Sameey Session
         //   $_SESSION['user_id'] = $user['id'];
          //  $_SESSION['user_name'] = $user['fullname'];

            // U dir bogga Dashboard-ka ama Home-ka
           // header("Location: dashboard.php");
            exit();
        } else {
            echo "<script>alert('Password-ka waa khalad!'); window.location='login.php';</script>";
        }
    } else {
        echo "<script>alert('Email-kan ma diiwaangashna!'); window.location='login.php';</script>";
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Grand Horizon Portal</title>
</head>
<body style="margin: 0; font-family: 'Segoe UI', sans-serif; height: 100vh; display: flex; align-items: center; justify-content: center; background-color: #f4f7f6;">

    <div style="display: flex; width: 900px; height: 550px; background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.15);">
        
        <div style="flex: 1; background: url('https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&q=80') center/cover no-repeat; position: relative; color: white; padding: 40px; display: flex; flex-direction: column; justify-content: flex-end;">
            <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to bottom, transparent, rgba(0,0,0,0.7));"></div>
            <div style="position: relative; z-index: 1;">
                <h2 style="margin: 0; font-size: 2rem; letter-spacing: 2px;">Welcome Back</h2>
                <p style="opacity: 0.8; font-weight: 300;">Manage your bookings and experience world-class service.</p>
            </div>
        </div>

        <div style="flex: 1; padding: 50px; display: flex; flex-direction: column; justify-content: center;">
            <div style="text-align: center; margin-bottom: 30px;">
                <h3 style="margin: 0; color: #2d3436; font-size: 1.5rem;">Member Login</h3>
                <p style="color: #636e72; font-size: 0.9rem;">Please enter your credentials</p>
            </div>

            <form action="" method="POST">
                <div style="margin-bottom: 20px;">
                    <input type="email" name="email" placeholder="Email Address" required 
                        style="width: 100%; padding: 12px; border: 1px solid #dfe6e9; border-radius: 5px; box-sizing: border-box; outline: none; background: #f9f9f9;">
                </div>

                <div style="margin-bottom: 10px;">
                    <input type="password" name="password" placeholder="Password" required 
                        style="width: 100%; padding: 12px; border: 1px solid #dfe6e9; border-radius: 5px; box-sizing: border-box; outline: none; background: #f9f9f9;">
                </div>

                <div style="text-align: right; margin-bottom: 25px;">
                    <a href="#" style="color: #d4af37; text-decoration: none; font-size: 0.85rem;">Forgot Password?</a>
                </div>

                <button type="submit" style="width: 100%; padding: 14px; background: #2d3436; color: white; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; transition: 0.3s; letter-spacing: 1px;">
                    SIGN IN
                </button>
            </form>

            <div style="margin-top: 30px; text-align: center; font-size: 0.9rem; color: #636e72;">
                Don't have an account? <a href="signup.php" style="color: #d4af37; font-weight: bold; text-decoration: none;">Create one</a>
            </div>
            
            <div style="margin-top: 20px; text-align: center;">
                <a href="home.php" style="font-size: 0.8rem; color: #b2bec3; text-decoration: none;">&larr; Back to Home</a>
            </div>
        </div>
    </div>

</body>
</html>