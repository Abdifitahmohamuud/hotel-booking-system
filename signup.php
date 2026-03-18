<?php

// 1. Soo geli xiriirka database-ka
require_once 'config/db.php';

// 2. Hubi in xogta la soo diray (POST method)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Nadiifi xogta si looga badbaado weerarka (Sanitization)
    $fullname = $conn->real_escape_string($_POST['fullname']);
    $email    = $conn->real_escape_string($_POST['email']);
    $pass     = $_POST['password'];
    $confirm_pass = $_POST['confirm_password'];

    // 3. Hubi haddii password-yadu is leeyihiin
    if ($pass !== $confirm_pass) {
        die("Khalad: Password-ka isma laha!");
    }

    // 4. Qari password-ka (Hashing) si uusan u muuqan
    $hashed_password = password_hash($pass, PASSWORD_DEFAULT);

    // 5. Hubi haddii Email-ka horey loo diiwaangeliyey
    $checkEmail = "SELECT email FROM users WHERE email = '$email'";
    $result = $conn->query($checkEmail);

    if ($result->num_rows > 0) {
        echo "Email-kan horey ayaa loo isticmaalay!";
    } else {
        // 6. Ku kaydi xogta database-ka
        $sql = "INSERT INTO users (fullname, email, password) VALUES ('$fullname', '$email', '$hashed_password')";

        if ($conn->query($sql) === TRUE) {
            echo "Hambalyo! Koontadaada waa la sameeyey. <a href='login.php'>Halkan ka gal (Login)</a>";
        } else {
            echo "Khalad ayaa dhacay: " . $conn->error;
        }
    }
}

// Xir xiriirka database-ka
$conn->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up | Grand Horizon Luxury</title>
</head>
<body style="margin: 0; font-family: 'Segoe UI', sans-serif; height: 100vh; display: flex; align-items: center; justify-content: center; background-color: #f4f7f6;">

    <div style="display: flex; width: 1000px; height: 650px; background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.15);">
        
        <div style="flex: 1.2; background: url('https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=800&q=80') center/cover no-repeat; position: relative; color: white; padding: 40px; display: flex; flex-direction: column; justify-content: center; text-align: center;">
            <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5);"></div>
            <div style="position: relative; z-index: 1;">
                <h1 style="font-size: 2.5rem; margin-bottom: 10px;">Join Us</h1>
                <p style="font-size: 1.1rem; opacity: 0.9;">Create an account to start your luxury journey with us.</p>
            </div>
        </div>

        <div style="flex: 1; padding: 40px; display: flex; flex-direction: column; justify-content: center; overflow-y: auto;">
            <div style="text-align: center; margin-bottom: 25px;">
                <h2 style="margin: 0; color: #2d3436;">Create Account</h2>
                <p style="color: #636e72; font-size: 0.9rem;">It only takes a minute</p>
            </div>

            <form action="" method="POST">
                
                <div style="margin-bottom: 15px;">
                    <input type="text" name="fullname" placeholder="Full Name" required 
                        style="width: 100%; padding: 12px; border: 1px solid #dfe6e9; border-radius: 5px; box-sizing: border-box; outline: none; background: #f9f9f9;">
                </div>

                <div style="margin-bottom: 15px;">
                    <input type="email" name="email" placeholder="Email Address" required 
                        style="width: 100%; padding: 12px; border: 1px solid #dfe6e9; border-radius: 5px; box-sizing: border-box; outline: none; background: #f9f9f9;">
                </div>

                <div style="margin-bottom: 15px;">
                    <input type="password" name="password" placeholder="Create Password" required 
                        style="width: 100%; padding: 12px; border: 1px solid #dfe6e9; border-radius: 5px; box-sizing: border-box; outline: none; background: #f9f9f9;">
                </div>

                <div style="margin-bottom: 20px;">
                    <input type="password" name="confirm_password" placeholder="Confirm Password" required 
                        style="width: 100%; padding: 12px; border: 1px solid #dfe6e9; border-radius: 5px; box-sizing: border-box; outline: none; background: #f9f9f9;">
                </div>

                <button type="submit" style="width: 100%; padding: 14px; background: #d4af37; color: white; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; transition: 0.3s; letter-spacing: 1px;">
                    CREATE ACCOUNT
                </button>
            </form>

            <div style="margin-top: 25px; text-align: center; font-size: 0.9rem; color: #636e72;">
                Already have an account? <a href="login.php" style="color: #d4af37; font-weight: bold; text-decoration: none;">Login here</a>
            </div>

            <div style="margin-top: 15px; text-align: center;">
                <a href="home.php" style="font-size: 0.8rem; color: #b2bec3; text-decoration: none;">&larr; Back to Home</a>
            </div>
        </div>
    </div>

</body>
</html>