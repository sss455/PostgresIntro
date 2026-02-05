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

// ユーザー名
$user_name = $input->post('user_name');
if (!isset($user_name)) {
    exit('フォームを利用してください。');
} elseif ($user_name === false) {
    exit('使用できない文字列が含まれています。');
} elseif (trim($user_name) === '') {
    exit('ユーザー名が正しく設定されていません。フォームを利用してください。');
} else {
    $sth = $dbh->prepare(
      'SELECT user_id, user_name FROM users WHERE lower(user_name) = lower(:user_name)'
    );
    $sth->execute([
        ':user_name' => $user_name,
    ]);
    $user = $sth->fetch();
    if (!$user) {
        exit('ユーザー「' . h($user_name) . '」が見つかりませんでした。');
    }
}

// フォロー／アンフォロー
$follow = $input->post('follow');
if (!isset($follow)) {
    exit('フォームを利用してください。');
} elseif ($follow === false) {
    exit('使用できない文字列が含まれています。');
} else {
    $follow = filter_var($follow, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
    if (is_null($follow)) {
        exit('フォームを利用してください。');
    }
}

$sth =  $dbh->prepare(
    'SELECT COUNT(*)'
    . ' FROM follows'
    . ' WHERE user_id = :user_id AND followed_user_id = :followed_user_id'
);
$sth->execute([
    ':user_id' => $login_user['user_id'],
    ':followed_user_id' => $user['user_id'],
]);
$current_follow_count = $sth->fetchColumn();
switch ($current_follow_count) {
    case 0:
        if (!$follow) {
            exit('現在このユーザーをフォローしていません。');
        }
        $sth = $dbh->prepare(
            'INSERT INTO follows (user_id, followed_user_id, created_at)'
            . ' VALUES (:user_id, :followed_user_id, CURRENT_TIMESTAMP)'
        );
        $sth->execute([
            ':user_id' => $login_user['user_id'],
            ':followed_user_id' => $user['user_id'],
        ]);
        break;
    case 1:
        if ($follow) {
            exit('既にこのユーザーをフォローしています。');
        }
        $sth = $dbh->prepare(
            'DELETE FROM follows'
            . ' WHERE user_id = :user_id AND followed_user_id = :followed_user_id'
        );
        $sth->execute([
            ':user_id' => $login_user['user_id'],
            ':followed_user_id' => $user['user_id'],
        ]);
        break;
    default:
        throw new \Exception('データベースの状態が異常です。システム管理者に連絡してください。');
}
header('Location: ./user.php?user_name=' . rawurlencode($user['user_name']));
