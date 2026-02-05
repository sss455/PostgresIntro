<?php
$dbh = new PDO(
    'pgsql:host=localhost port=5432 dbname=pgadmin',
    'postgres',
    '************',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);
$sth = $dbh->query(
    'SELECT id, name, price'
    . ' FROM item'
    . ' ORDER BY id'
);
$rows = $sth->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<title>アイテムの一覧</title>
<?php if (!$rows): ?>
<div>アイテムが見つかりませんでした。</div>
<?php else: ?>
<table>
  <thead>
    <tr>
      <th scope="col">ID
      <th scope="col">名称
      <th scope="col">価格
      <td><a href="edit.php">新規登録</a>
  <tbody>
<?php    foreach ($rows as $r): ?>
    <tr>
      <td><?php echo htmlspecialchars($r['id'], ENT_QUOTES); ?>
      <td><?php echo htmlspecialchars($r['name'], ENT_QUOTES); ?>
      <td><?php echo htmlspecialchars(number_format($r['price']), ENT_QUOTES); ?>
      <td>
        <a href="edit.php?id=<?php echo rawurlencode($r['id']); ?>">変更</a>
        <form action="do.php" method="post" onsubmit="return confirm('本当に削除しますか？');">
          <input type="hidden" name="mode" value="del">
          <input type="hidden" name="id" value="<?php echo htmlspecialchars($r['id'], ENT_QUOTES); ?>">
          <input type="submit" value="削除">
        </form>
<?php    endforeach; ?>
</table>
<?php endif;
