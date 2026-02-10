<?php
    // データベース接続
    $dbh = new PDO(
        // ホスト名、ポート番号、データベース名
        'pgsql:host=localhost port=5432 dbname=pgadmin',
        'postgres',  // DBユーザー名
        'postgres',  // パスワード
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    // GETパラメータで数値のidを受け取った場合
    $id = $_GET['id'];
    if( isset($id) && ctype_digit($id) ) {
        // SQL定義
        $sth = $dbh->prepare('SELECT id, name, price FROM item WHERE id = :id');
        // GETパラメータを渡して、SELECT文を実行
        $sth->execute( [ 'id' => $id ] );
        // 結果を連想配列に格納
        $origin = $sth->fetch(PDO::FETCH_ASSOC);
    }
?>

<!DOCTYPE html>
<title>アイテムの追加・変更</title>

<form action="do2.php" method="post">
    <dl>
        <!-- ID -->
        <dt>ID</dt>
        <dd>
            <!-- 新規登録の場合 -->
            <?php if( empty($origin) ): ?>
                <input type="text"   name="id"   value="">
                <input type="hidden" name="mode" value="ins">
            
            <!-- 変更の場合 -->
            <?php else: ?>
                <?php echo htmlspecialchars( $origin['id'], ENT_QUOTES ); ?>
                <input type="hidden" name="mode" value="upd">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars( $origin['id'], ENT_QUOTES ); ?>">
            <?php endif; ?>
        </dd>

        <!-- 名称 -->
        <dt>名称</dt>
        <dd><input type="text" name="name" value="<?php echo empty($origin) ? '' : htmlspecialchars( $origin['name'], ENT_QUOTES ); ?>"></dd>

        <!-- 価格 -->
        <dt>価格</dt>
        <dd><input type="text" name="price" value="<?php echo empty($origin) ? '' : htmlspecialchars( $origin['price'], ENT_QUOTES ); ?>"></dd>
    <dl>
    <br>
    <a href="list2.php">一覧画面へ</a>
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    <input type="submit" value ="<?php echo empty($origin) ? '新規登録' : '変更'; ?>する" />
</form>