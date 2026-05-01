<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <nav style="display: flex; justify-content: space-between; align-items: center; padding: 1rem 2rem; background-color: #2d3436; font-family: sans-serif;">
        <div style="color: #fab1a0; font-size: 1.5rem; font-weight: bold; cursor: pointer;">
            MyBrand
        </div>

        <div style="display: flex; align-items: center; gap: 20px;">
            <a href="home.php" style="color: white; text-decoration: none; font-size: 1rem;">Home</a>
            <a href="about.php" style="color: white; text-decoration: none; font-size: 1rem;">About</a>
            <a href="contact.php" style="color: white; text-decoration: none; font-size: 1rem;">Contact</a>
            <a href="home.php#hotels" style="color: white; text-decoration: none; font-size: 1rem;">Book Room</a>
            
            <span style="border-left: 1px solid #636e72; height: 20px; margin: 0 10px;"></span>
            
            <div id="authLinks" style="display: flex; align-items: center; gap: 15px;">
                <a href="login.php" id="navLogin" style="color: white; text-decoration: none; font-size: 1rem;">Login</a>
                <a href="signup.php" id="navSignup" style="background-color: #0984e3; color: white; padding: 8px 16px; border-radius: 5px; text-decoration: none; font-size: 1rem; font-weight: bold;">Sign Up</a>
            </div>

            <div id="userProfile" style="display: none; align-items: center; gap: 15px;">
                <span id="userDisplay" style="color: #fab1a0; font-size: 0.9rem; font-weight: bold;"></span>
                <a href="my_bookings.php" style="color: white; text-decoration: none; font-size: 1rem;">My Bookings</a>
                <a href="javascript:void(0)" onclick="logoutUser()" style="background-color: #d63031; color: white; padding: 8px 16px; border-radius: 5px; text-decoration: none; font-size: 1rem; font-weight: bold;">Logout</a>
            </div>

            <a href="admin/login.php" style="background-color: #59e64c; color: white; padding: 8px 16px; border-radius: 5px; text-decoration: none; font-size: 1rem; font-weight: bold;">Dashboard</a>
        </div>
    </nav>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Soo qaado xogta browser-ka lagu keydiyay
            const sessionData = localStorage.getItem("user_session");

            if (sessionData) {
                const user = JSON.parse(sessionData);

                if (user.isLoggedIn) {
                    // 1. Qari Login iyo Signup
                    document.getElementById("authLinks").style.display = "none";
                    
                    // 2. Soo bandhig Profile-ka iyo Logout
                    document.getElementById("userProfile").style.display = "flex";
                    
                    // 3. Tusi Email-ka qofka
                   // document.getElementById("userDisplay").innerText = user.email;
                }
            }
        });

        function logoutUser() {
            // Tirtir xogta browser-ka
            localStorage.removeItem("user_session");
            // Dib ugu celi bogga login-ka
            window.location.href = "login.php";
        }
    </script>
</body>
</html>