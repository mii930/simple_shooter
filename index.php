<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ログイン</title>

    <style>
        body {
            margin: 0;
            height: 100vh;
            background:  #000000ff;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif;
        }

        .login-box {
            background: #fff;
            width: 100%;
            max-width: 360px;
            padding: 32px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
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
            padding: 10px 12px;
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
            background: #667eea;
            color: #fff;
            font-size: 15px;
            font-weight: bold;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.3s;
        }

        button:hover {
            background: #5563c1;
        }

        .footer-text {
            text-align: center;
            margin-top: 16px;
            font-size: 13px;
            color: #777;
        }
        .register-link {
    text-align: center;
    margin-top: 14px;
    font-size: 13px;
}

.register-link a {
    color: #667eea;
    text-decoration: none;
}

.register-link a:hover {
    text-decoration: underline;
}

    </style>
</head>
<body>

<div class="login-box">
    <h1>ログイン</h1>

    <form method="post" action="login_check.php">
        <div class="form-group">
            <label>メールアドレス</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-group">
            <label>パスワード</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit">ログイン</button>
    </form>
    <div class="register-link">
    アカウントをお持ちでない方は
    <a href="regi.php">新規会員登録はこちら</a>
</div>


    <div class="footer-text">
        © 2025 simple_shooter
    </div>
</div>

</body>
</html>
