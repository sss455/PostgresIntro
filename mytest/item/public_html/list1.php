<?php
    // データベース接続
    $dbh = new PDO(
        // ホスト名、ポート番号、データベース名
        'pgsql:host=localhost port=5432 dbname=pgadmin',
        'postgres',  // DBユーザー名
        'postgres',  // パスワード
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    // SQLを実行
    $sth = $dbh->query(
        'SELECT id, name, price '
            . 'FROM item '
            . 'ORDER BY id'
    );
    // 結果を2次元配列に格納
    $rows = $sth->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<title>アイテムの一覧</title>

<a href="edit1.php">アイテム登録画面へ</a>
<br><br>
<?php if(!$rows): ?>
    <div>アイテムが見つかりませんでした。</div>

<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>名称</th>
                <th>価格</th>
            <tr>
        </thead>
        <tbody>
        <?php foreach($rows as $r): ?>
            <tr>
                <td><?php echo htmlspecialchars( $r['id'] ); ?></td>
                <td><?php echo htmlspecialchars( $r['name'] ); ?></td>
                <td><?php echo htmlspecialchars( number_format( $r['price'] ) ); ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

<?php endif;