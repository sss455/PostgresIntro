<?php
    // データベース接続
    $dbh = new PDO(
        // ホスト名、ポート番号、データベース名
        'pgsql:host=localhost port=5432 dbname=pgadmin',
        'postgres',  // DBユーザー名
        'postgres',  // パスワード
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
?>
<!DOCTYPE html>
<title>データベース接続テスト</title>
<p>データベースの接続に成功しました</p>