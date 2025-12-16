<?php
session_start();
require_once 'DbManager.php';
$db = getDb();

// POSTチェック
if (empty($_POST['email']) || empty($_POST['password'])) {
    header("Location: login.php");
    exit;
}

$email = $_POST['email'];
$password = $_POST['password'];

// ユーザー取得
$sql = "SELECT id, name, password FROM users WHERE email = :email LIMIT 1";
$stmt = $db->prepare($sql);
$stmt->bindValue(':email', $email, PDO::PARAM_STR);
$stmt->execute();

$user = $stmt->fetch(PDO::FETCH_ASSOC);

// 認証
if ($user && password_verify($password, $user['password'])) {

    // セッション保存
    $_SESSION['user_id']   = $user['id'];
    $_SESSION['user_name'] = $user['name'];

    header("Location: mypage.php");
    exit;

} else {
    // 認証失敗
    header("Location: login.php?error=1");
    exit;
}
