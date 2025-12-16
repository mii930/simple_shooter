<?php
function getDb() : PDO{
    $dsn ='mysql:dbname=loginap; host=127.0.0.1;charset=utf8';
    $usr ='miy0930';
    $password ='yumeriki0930';

    $db =new PDO($dsn, $usr, $password);
    return $db;
}