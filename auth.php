<?php
require_once 'db.php';
$action = $_GET['action'] ?? '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // РЕГИСТРАЦИЯ
    if (isset($_POST['register'])) {
        $surname = trim($_POST['surname']);
        $name = trim($_POST['name']);
        $patronymic = trim($_POST['patronymic']);
        $email = trim($_POST['email']);
        $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
        try {
            $stmt = $pdo->prepare("INSERT INTO users (surname, name, patronymic, email, password) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$surname, $name, $patronymic, $email, $pass]);
            
            $_SESSION['user_id'] = $pdo->lastInsertId();
            header("Location: cabinet.php");
        } catch (PDOException $e) {
            echo "<script>alert('Ошибка регистрации: Email уже занят'); window.location.href='index.php';</script>";
        }
    } 
    // ВХОД 
    elseif (isset($_POST['login'])) {
        $email = $_POST['email'];
        $password = $_POST['password'];
        
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            header("Location: cabinet.php");
        } else {
            echo "<script>alert('Неверный логин или пароль'); window.location.href='index.php';</script>";
        }
    }
}
if ($action === 'logout') {
    session_destroy();
    header("Location: index.php");
    exit;
}
?>