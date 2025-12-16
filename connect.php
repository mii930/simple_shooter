
<?php
$dsn ='mysql:dbname=loginap; host=127.0.0.1;charset=utf8';
//$usr = 'miy0930';
//$password = 'root';
$usr = 'miy0930';
$password = 'yumeriki0930';

try{
    $db = new PDO($dsn, $usr, $password);
    print '接続成功';
} catch (PDOException $e) {
  die("接続失敗: {$e->getMessage()}");
} finally {
    $db = null;
}