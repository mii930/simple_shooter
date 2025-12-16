<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Welcome</title>

<style>
body{
    margin:0;
    height:100vh;
    background: linear-gradient(135deg, #667eea, #764ba2);
    display:flex;
    justify-content:center;
    align-items:center;
    font-family: Arial, sans-serif;
}

.box{
    background:#fff;
    padding:40px;
    border-radius:12px;
    width:320px;
    text-align:center;
    box-shadow:0 10px 30px rgba(0,0,0,.2);
}

h1{
    margin-bottom:30px;
}

.btn{
    display:block;
    padding:14px;
    margin:15px 0;
    background:#667eea;
    color:#fff;
    text-decoration:none;
    border-radius:6px;
    font-weight:bold;
}

.btn.register{
    background:#2ecc71;
}

.btn:hover{
    opacity:0.9;
}
</style>
</head>
<body>

<div class="box">
    <h1>ようこそ</h1>

    <a href="login.php" class="btn">ログイン</a>
    <a href="regi.php" class="btn register">新規会員登録</a>
</div>

</body>
</html>