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
    // 結果を2次元配列<index, [<key, val>] >に格納
    $rows = $sth->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<title>アイテムの一覧</title>

<?php if(!$rows): ?>
    <div>アイテムが見つかりませんでした。</div>

<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>名称</th>
                <th>価格</th>
                <td><a href="edit2.php">新規登録</a></td>
            <tr>
        </thead>
        <tbody>
        <?php foreach($rows as $r): ?>
            <tr>
                <!-- ID -->
                <td><?php echo htmlspecialchars( $r['id'],   ENT_QUOTES ); ?></td>
                <!-- 名称 -->
                <td><?php echo htmlspecialchars( $r['name'], ENT_QUOTES ); ?></td>
                <!-- 価格 -->
                <td><?php echo htmlspecialchars( number_format( $r['price'] ), ENT_QUOTES ); ?></td>
                <!-- 変更／削除 -->
                <td>
                    <!-- 変更リンク -->
                    <a href="edit2.php?id=<?php echo rawurlencode($r['id']); ?>">変更</a>
                    <!-- 削除ボタン -->
                    <form action="do2.php" method="post" onsubmit="return confirm('本当に削除しますか？');">
                        <input type="hidden" name="mode" value="del" />
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars( $r['id'], ENT_QUOTES ); ?>" />
                        <input type="submit" value="削除" />
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

<?php endif;