<?php
    // データベース接続
    $dbh = new PDO(
        // ホスト名、ポート番号、データベース名
        'pgsql:host=localhost port=5432 dbname=pgadmin',
        'postgres',  // DBユーザー名
        'postgres',  // パスワード
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    // SQL定義
    $sth = $dbh->prepare(
        'INSERT INTO item (id, name, price) VALUES (:id, :name, :price)'
    );
    // POSTパラメータを渡して、INSERT文を実行
    $ret = $sth->execute([
        'id'    => $_POST['id'],
        'name'  => $_POST['name'],
        'price' => $_POST['price']
    ]);
    // アイテム一覧へリダイレクト
    header('Location: http://localhost:8080/list1.php');