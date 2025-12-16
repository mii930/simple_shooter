<?php
session_start();
require_once 'DbManager.php';
$db = getDb();

// POST受け取り
$email = $_POST['email'];
$password = $_POST['password'];
$name = $_POST['name'];

// 🔽 メール重複チェック
$sql = "SELECT id FROM users WHERE email = :email";
$stmt = $db->prepare($sql);
$stmt->bindValue(':email', $email, PDO::PARAM_STR);
$stmt->execute();

if ($stmt->fetch()) {
    exit("このメールアドレスは既に登録されています。");
}

// 🔽 パスワードをハッシュ化
$hash = password_hash($password, PASSWORD_DEFAULT);

// 🔽 ユーザー登録
$sql = "INSERT INTO users (email, password, name) VALUES (:email, :password, :name)";
$stmt = $db->prepare($sql);
$stmt->bindValue(':email', $email);
$stmt->bindValue(':password', $hash);
$stmt->bindValue(':name', $name);
$stmt->execute();

// 🔽 自動ログイン（セッション保存）
$_SESSION['user_id'] = $db->lastInsertId();
$_SESSION['user_name'] = $name;

// 🔽 ゲーム画面へ
header("Location:/login/game.php");
exit;
