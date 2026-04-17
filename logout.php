<?php
session_start();

// 1. Tirtir dhammaan session variables-ka
$_SESSION = array();

// 2. Haddii aad rabto inaad tirtirto session cookie-ga
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 3. Burburi session-ka
session_destroy();

// 4. Ku celi qofka bogga Login-ka
echo "<script>
    localStorage.removeItem('user_session'); // Sidoo kale tirtir browser xogtiisa
    window.location.href = 'login.php';
</script>";
exit();
?>