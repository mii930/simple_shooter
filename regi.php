<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>新規登録</title>

<style>
body {
    margin: 0;
    height: 100vh;
    background:#000;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif;
}

.register-box {
    background: #fff;
    width: 100%;
    max-width: 380px;
    padding: 32px;
    border-radius: 14px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.2);
}

h1 {
    text-align: center;
    margin-bottom: 24px;
    font-size: 24px;
    color: #333;
}

.form-group {
    margin-bottom: 16px;
}

label {
    display: block;
    margin-bottom: 6px;
    font-size: 14px;
    color: #555;
}

input {
    width: 100%;
    padding: 11px 12px;
    font-size: 14px;
    border: 1px solid #ccc;
    border-radius: 6px;
    box-sizing: border-box;
}

input:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 2px rgba(102,126,234,0.2);
}

button {
    width: 100%;
    padding: 12px;
    margin-top: 8px;
    background: #2ecc71;
    color: #fff;
    font-size: 15px;
    font-weight: bold;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: background 0.3s;
}

button:hover {
    background: #27ae60;
}

.back-link {
    display: block;
    text-align: center;
    margin-top: 16px;
    font-size: 13px;
}

.back-link a {
    color: #667eea;
    text-decoration: none;
}

.back-link a:hover {
    text-decoration: underline;
}

.footer-text {
    text-align: center;
    margin-top: 20px;
    font-size: 13px;
    color: #777;
}
</style>
</head>
<body>

<div class="register-box">
    <h1>新規会員登録</h1>

    <form method="post" action="confirm.php">
        <div class="form-group">
            <label>メールアドレス</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-group">
            <label>パスワード</label>
            <input type="password" name="password" required>
        </div>

        <div class="form-group">
            <label>名前</label>
            <input type="text" name="name" required>
        </div>

        <button type="submit">登録する</button>
    </form>

    <div class="back-link">
        <a href="login.php">ログイン画面へ戻る</a>
    </div>

    <div class="footer-text">
        © 2025 simple_shooter
    </div>
</div>

</body>
</html>
