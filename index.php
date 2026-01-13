<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

/* =========================
   DATABASE (SQLite)
========================= */
$db = new PDO("sqlite:database.db");
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$db->exec("
CREATE TABLE IF NOT EXISTS admins (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    fullname TEXT,
    email TEXT UNIQUE,
    password TEXT
)
");

/* =========================
   HANDLE REGISTRATION
========================= */
$message = "";

if (isset($_POST['register'])) {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    if ($fullname && $email && $_POST['password']) {
        $stmt = $db->prepare("INSERT INTO admins (fullname, email, password) VALUES (?, ?, ?)");
        try {
            $stmt->execute([$fullname, $email, $password]);
            $message = "✅ Admin account created successfully. You can now login.";
        } catch (PDOException $e) {
            $message = "❌ Email already exists.";
        }
    } else {
        $message = "❌ All fields are required.";
    }
}

/* =========================
   HANDLE LOGIN
========================= */
if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $db->prepare("SELECT * FROM admins WHERE email = ?");
    $stmt->execute([$email]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin'] = $admin['fullname'];
        header("Location: index.php");
        exit;
    } else {
        $message = "❌ Invalid email or password.";
    }
}

/* =========================
   LOGOUT
========================= */
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Great Steward of Hope - Admin System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f4f8;
            padding: 20px;
        }
        .container {
            max-width: 400px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #2c3e50;
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #27ae60;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background: #219150;
        }
        .message {
            text-align: center;
            margin: 10px 0;
            color: #c0392b;
        }
        .success {
            color: #27ae60;
        }
        .dashboard {
            text-align: center;
        }
        a {
            text-decoration: none;
            color: #2980b9;
        }
    </style>
</head>
<body>

<div class="container">

<?php if (isset($_SESSION['admin'])): ?>

    <div class="dashboard">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['admin']); ?> 👋</h2>
        <p>You are logged in as Admin.</p>

        <p><strong>Great Steward of Hope System is running successfully.</strong></p>

        <a href="?logout=1">🚪 Logout</a>
    </div>

<?php else: ?>

    <h2>Great Steward of Hope</h2>

    <?php if ($message): ?>
        <div class="message <?php echo (strpos($message, '✅') !== false) ? 'success' : ''; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <h3>Create Admin Account</h3>
    <form method="post">
        <input type="text" name="fullname" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="register">Create Account</button>
    </form>

    <hr>

    <h3>Admin Login</h3>
    <form method="post">
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>

<?php endif; ?>

</div>

</body>
</html>
