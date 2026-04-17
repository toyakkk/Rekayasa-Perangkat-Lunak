<?php
require '../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// redirect ke halaman tertentu
function redirect($path) {
    header("Location: $path");
    exit;
}

// mengecek apakah admin sudah login
function isAdminLoggedIn() {
    return isset($_SESSION['admin']);
}

// mengambil input dan bersihkan 
function getInput($key) {
    return trim($_POST[$key] ?? '');
}

// proses login admin
function loginAdmin($conn, $username, $password) {
    $query = "SELECT id, username, password FROM admins WHERE username = ?";
    $statement = $conn->prepare($query);
    $statement->bind_param("s", $username);
    $statement->execute();

    $result = $statement->get_result();

    if ($result->num_rows === 1) {
        $adminData = $result->fetch_assoc();

        if (password_verify($password, $adminData['password'])) {

            session_regenerate_id(true);

            $_SESSION['admin'] = $adminData['username'];
            $_SESSION['admin_id'] = $adminData['id'];

            return true;
        }
    }

    return false;
}

$errorMessage = null;

// jika sudah login ke dashboard
if (isAdminLoggedIn()) {
    redirect("index.php");
}

// jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = getInput('username');
    $password = getInput('password');

    if ($username && $password) {
        if (loginAdmin($conn, $username, $password)) {
            redirect("index.php");
        }
    }

    $errorMessage = "Username atau password salah";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <link rel="stylesheet" href="/veins/admin/assets/admin.css">
</head>
<body class="login-page">

<form method="post" class="login-box">
    <h2>example.DASHBOARD</h2>

    <?php if ($errorMessage): ?>
        <div class="alert-error">
            <?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>

    <button type="submit">Login</button>
</form>

</body>
</html>