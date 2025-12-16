<?php
session_start();
require_once "connection_common.php";

if (empty($_SESSION['user_id'])) {
    header("Location: /login/login.php");
    exit;
}

// ▼ 自分の情報取得
$stmt = $pdo->prepare("SELECT name, best_score FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$me = $stmt->fetch(PDO::FETCH_ASSOC);

// ▼ ランキング取得（TOP10）
$rankStmt = $pdo->query("
    SELECT name, best_score 
    FROM users 
    ORDER BY best_score DESC 
    LIMIT 10
");
$ranking = $rankStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>マイページ</title>

<style>
body {
    margin: 0;
    min-height: 100vh;
    background: linear-gradient(135deg, #667eea, #764ba2);
    font-family: Arial, sans-serif;
    color: #333;
}

.container {
    max-width: 520px;
    margin: 40px auto;
    background: #fff;
    border-radius: 14px;
    padding: 30px;
    box-shadow: 0 12px 30px rgba(0,0,0,.2);
}

h1 {
    text-align: center;
    margin-bottom: 20px;
}

.section {
    margin-bottom: 30px;
}

.score-box {
    background: #f4f6ff;
    padding: 16px;
    border-radius: 10px;
    text-align: center;
    font-size: 18px;
}

.rank-table {
    width: 100%;
    border-collapse: collapse;
}

.rank-table th,
.rank-table td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
    text-align: center;
}

.rank-table th {
    background: #667eea;
    color: #fff;
}

.rank-1 { color: gold; font-weight: bold; }
.rank-2 { color: silver; font-weight: bold; }
.rank-3 { color: #cd7f32; font-weight: bold; }

.btn {
    display: block;
    text-align: center;
    padding: 12px;
    margin-top: 15px;
    background: #667eea;
    color: #fff;
    text-decoration: none;
    border-radius: 6px;
    font-weight: bold;
}

.logout {
    background: #e74c3c;
}
</style>
</head>
<body>

<div class="container">
    <h1>マイページ</h1>

    <!-- ▼ 自分のスコア -->
    <div class="section">
        <div class="score-box">
            <?php echo htmlspecialchars($me['name'], ENT_QUOTES, 'UTF-8'); ?> さんの最高得点<br>
            <strong><?php echo (int)$me['best_score']; ?> 点</strong>
        </div>
    </div>

    <!-- ▼ ランキング -->
    <div class="section">
        <h2>🏆 ランキング TOP10</h2>

        <table class="rank-table">
            <tr>
                <th>順位</th>
                <th>名前</th>
                <th>スコア</th>
            </tr>

            <?php foreach ($ranking as $i => $row): ?>
            <tr class="rank-<?php echo $i+1; ?>">
                <td><?php echo $i + 1; ?></td>
                <td><?php echo htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo (int)$row['best_score']; ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <a href="../login/game.php" class="btn">ゲームへ戻る</a>
    <a href="../login/logout.php" class="btn logout">ログアウト</a>
</div>

</body>
</html>
