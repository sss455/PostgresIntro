<?php
require_once '..' . DIRECTORY_SEPARATOR . 'common.php';

$login_user = $login->user();
if (!$login_user) {
    header('Location: ./login.php');
}

// リクエストメソッドがPOSTかのチェック
if (!$input->isPost()) {
    header('Location: ./');
}

// CSRFトークンチェック
if (!$csrf->check()) {
    exit('フォームを利用してください。');
}

$dbh->beginTransaction();

$sth = $dbh->prepare('UPDATE comments SET comment = NULL WHERE user_id = :user_id');
$sth->execute([':user_id' => $login_user['user_id']]);

$sth = $dbh->prepare('DELETE FROM users WHERE user_id = :user_id');
$sth->execute([':user_id' => $login_user['user_id']]);

// $sth = $dbh->prepare('DELETE FROM posts WHERE user_id = :user_id');
// $sth->execute([':user_id' => $login_user['user_id']]);

// $sth = $dbh->prepare('DELETE FROM follows WHERE user_id = :user_id OR followed_user_id = :followed_user_id');
// $sth->execute([':user_id' => $login_user['user_id']], ':followed_user_id' => $login_user['user_id']);

$dbh->commit();

$login->logout();

header('Location: ./');
