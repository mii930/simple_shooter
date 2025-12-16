<?php
session_start();
require_once "connection_common.php"; // DB接続

// ログインチェック
if (empty($_SESSION['user_id'])) {
    http_response_code(403);
    exit("not login");
}

// スコア取得
$score = isset($_POST['score']) ? intval($_POST['score']) : 0;

// best_score を更新（高い方を保存）
$sql = "UPDATE users 
        SET best_score = GREATEST(IFNULL(best_score, 0), ?) 
        WHERE id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    $score,
    $_SESSION['user_id']
]);

echo "success";
