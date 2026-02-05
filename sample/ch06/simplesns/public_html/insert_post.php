<?php
require_once '..' . DIRECTORY_SEPARATOR . 'common.php';

$login_user = $login->user();
if (!$login_user) {
    header('Location: ./login.php');
}

// リクエストメソッドがPOSTかのチェック
if (!$input->isPost()) {
    $errors->set('', 'フォームを利用してください。');
}

// CSRFトークンチェック
if (!$csrf->check()) {
    $errors->set('', 'フォームを利用してください。');
}

// 投稿
$post = $input->post('post');
if (!isset($post)) {
    $errors->set('post', 'フォームを利用してください。');
} elseif ($post === false) {
    $errors->set('post', '使用できない文字列が含まれています。');
} elseif (trim($post) === '') {
    $errors->set('post', '投稿を入力してください。');
} elseif (mb_strlen($post) > 140) {
    $errors->set('post', '投稿は140文字以内で入力してください。');
}

if ($errors->exist()) {
    $template->render('index.html', [
        'post' => $post,
        'posts' => [],
        'page_prev' => null,
        'page_next' => null,
    ]);
} else {
    $sth = $dbh->prepare(
        'INSERT INTO posts (user_id, post, created_at)'
        . ' VALUES (:user_id, :post, CURRENT_TIMESTAMP)'
    );
    $sth->execute([
        ':user_id' => $login_user['user_id'],
        ':post' => $post,
    ]);
    header('Location: ./');
}

