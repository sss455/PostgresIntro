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

$now_following = null;
$login_user = $login->user();
if ($login_user) {
    $sth = $dbh->prepare(
        'SELECT user_id, followed_user_id'
        . ' FROM follows'
        . ' WHERE user_id = :user_id AND followed_user_id = :followed_user_id'
    );
    $sth->execute([
        ':user_id' => $user['user_id'],
        ':followed_user_id' => $login_user['user_id'],
    ]);
    $now_following = $sth->fetch();
}

$followers = [];
$page_prev = null;
$page_next = null;

$sth = $dbh->prepare(
    'SELECT COUNT(*)'
    . ' FROM follows f'
    . ' JOIN users u ON (u.user_id = f.user_id)'
    . ' WHERE f.followed_user_id = :followed_user_id'
);
$sth->execute([
    ':followed_user_id' => $user['user_id'],
]);
$count = $sth->fetchColumn();
if ($count) {
    $page = (int) $input->get('page');
    if ($page < 1) {
        $page = 1;
    }
    $limit = 10;
    $offset = $limit * ($page - 1);
    $columns_additional = [];
    $left_join = [];
    $params_additional = [];
    if (!empty($login_user)) {
        $columns_additional[] = 'lf.followed_user_id AS now_following';
        $left_join[] = ' LEFT JOIN follows lf ON (lf.followed_user_id = u.user_id AND lf.user_id = :lf_user_id)';
        $params_additional[':lf_user_id'] = $login_user['user_id'];
    }
    $sth = $dbh->prepare(
        'SELECT u.user_id, u.user_name, u.description, f.created_at'
        . (empty($columns_additional) ? '' : ', ' . join(', ', $columns_additional))
        . ' FROM follows f'
        . ' JOIN users u ON (u.user_id = f.user_id)'
        . (empty($left_join) ? '' : ' ' . join(' ', $left_join))
        . ' WHERE f.followed_user_id = :followed_user_id'
        . ' ORDER BY f.created_at DESC'
        . ' LIMIT :limit'
        . ' OFFSET :offset'
    );
    $sth->execute([
        ':followed_user_id' => $user['user_id'],
        ':limit' => $limit,
        ':offset' => $offset,
    ] + $params_additional);
    $followers = $sth->fetchAll();
    if ($page > 1) {
        $page_prev = $page - 1;
    }
    if ($count > $offset + count($followers)) {
        $page_next = $page + 1;
    }
}

$template->render('followers.html', [
    'user' => $user,
    'followers' => $followers,
    'page_prev' => $page_prev,
    'page_next' => $page_next,
    'count' => $count,
    'now_following' => $now_following,
]);
