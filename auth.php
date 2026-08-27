<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($action === 'register') {
        $fullname = trim($_POST['fullname'] ?? '');

        $stmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetchColumn() > 0) {
            header("Location: index.php?error=exists");
            exit();
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (fullname, email, password) VALUES (?, ?, ?)");
        if ($stmt->execute([$fullname, $email, $hashed_password])) {
            $_SESSION['user_email'] = $email;
            header("Location: dashboard.php");
            exit();
        } else {
            header("Location: index.php?error=failed");
            exit();
        }

    } elseif ($action === 'login') {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            header("Location: index.php?error=notfound");
            exit();
        }

        if (password_verify($password, $user['password']) || $password === $user['password']) {
            $_SESSION['user_email'] = $user['email'];
            header("Location: dashboard.php");
            exit();
        } else {
            header("Location: index.php?error=wrongpassword");
            exit();
        }
    }
}

header("Location: index.php");
exit();