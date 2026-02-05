<?php
require_once '..' . DIRECTORY_SEPARATOR . 'common.php';
$user_name = $input->get('user_name');
if (!isset($user_name) || $user_name === false || trim($user_name) === '') {
    exit('ユーザーが見つかりませんでした。');
}

$sth = $dbh->prepare(
    'SELECT u.user_id, u.user_name, u.description'
    . ' FROM users u'
    . ' WHERE lower(u.user_name) = lower(:user_name)'
);
$sth->execute([
    ':user_name' => $user_name,
]);
$user = $sth->fetch();
if (!$user) {
    exit('ユーザーが見つかりませんでした。');
}

$sth = $dbh->prepare(
  'SELECT COUNT(*)'
  . ' FROM follows f'
  . ' JOIN users u ON (u.user_id = f.followed_user_id)'
  . ' WHERE f.user_id = :user_id'
);
$sth->execute([
    ':user_id' => $user['user_id'],
]);
$following_count = $sth->fetchColumn();

$sth = $dbh->prepare(
  'SELECT COUNT(*)'
  . ' FROM follows f'
  . ' JOIN users u USING (user_id)'
  . ' WHERE f.followed_user_id = :user_id'
);
$sth->execute([
    ':user_id' => $user['user_id'],
]);
$followers_count = $sth->fetchColumn();

$now_following = null;
$login_user = $login->user();
if ($login_user) {
    $sth = $dbh->prepare(
        'SELECT user_id, followed_user_id'
        . ' FROM follows'
        . ' WHERE user_id = :user_id AND followed_user_id = :followed_user_id'
    );
    $sth->execute([
        ':user_id' => $login_user['user_id'],
        ':followed_user_id' => $user['user_id'],
    ]);
    $now_following = $sth->fetch();
}

$posts = [];
$page_prev = null;
$page_next = null;

$sth = $dbh->prepare(
    'SELECT COUNT(*)'
    . ' FROM posts'
    . ' WHERE user_id = :user_id'
);
$sth->execute([
    ':user_id' => $user['user_id'],
]);
$count = $sth->fetchColumn();
if ($count) {
    $page = (int) $input->get('page');
    if ($page < 1) {
        $page = 1;
    }
    $limit = 10;
    $offset = $limit * ($page - 1);
    $sth = $dbh->prepare(
        'SELECT p.post_id, p.user_id, p.post, p.created_at, u.user_name'
        . ' FROM posts p'
        . ' JOIN users u USING (user_id)'
        . ' WHERE p.user_id = :user_id'
        . ' ORDER BY p.created_at DESC'
        . ' LIMIT :limit'
        . ' OFFSET :offset'
    );
    $sth->execute([
        ':user_id' => $user['user_id'],
        ':limit' => $limit,
        ':offset' => $offset,
    ]);
    $posts = $sth->fetchAll();
    if ($page > 1) {
        $page_prev = $page - 1;
    }
    if ($count > $offset + count($posts)) {
        $page_next = $page + 1;
    }
}

$template->render('user.html', [
    'user' => $user,
    'posts' => $posts,
    'page_prev' => $page_prev,
    'page_next' => $page_next,
    'count' => $count,
    'following_count' => $following_count,
    'followers_count' => $followers_count,
    'now_following' => $now_following,
]);
