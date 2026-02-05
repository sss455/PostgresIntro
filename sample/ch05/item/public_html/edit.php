<?php
$dbh = new PDO(
    'pgsql:host=localhost port=5432 dbname=pgadmin',
    'postgres',
    '************',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);
if (isset($_GET['id']) && ctype_digit($_GET['id'])) {
    $sth = $dbh->prepare('SELECT id, name, price FROM item WHERE id = :id');
    $sth->execute(['id' => $_GET['id']]);
    $origin = $sth->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<title>アイテムの追加・変更</title>
<form action="do.php" method="post">
  <dl>
    <dt>ID
    <dd>
<?php if (empty($origin)): ?>
      <input type="hidden" name="mode" value="ins">
      <input type="text" name="id" value="">
<?php else: ?>
      <input type="hidden" name="mode" value="upd">
      <?php echo htmlspecialchars($origin['id'], ENT_QUOTES); ?>
      <input type="hidden" name="id" value="<?php echo htmlspecialchars($origin['id'], ENT_QUOTES); ?>">
<?php endif; ?>
    <dt>名称
    <dd>
      <input type="text" name="name" value="<?php echo empty($origin) ? '' : htmlspecialchars($origin['name'], ENT_QUOTES); ?>">
    <dt>価格
    <dd>
      <input type="text" name="price" value="<?php echo empty($origin) ? '' : htmlspecialchars($origin['price'], ENT_QUOTES); ?>">
  </dl>
  <input type="submit" value="<?php echo empty($origin) ? '新規登録' : '変更'; ?>する">
</form>
