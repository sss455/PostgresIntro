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

// 投稿ID
$post_id = $input->post('post_id');
if (!isset($post_id) || !ctype_digit($post_id)) {
    $errors->set('post', 'フォームを利用してください。');
} else {
    $post_id_as_string = $post_id;
    $post_id = (int) $post_id;
    if ($post_id_as_string !== (string) $post_id) {
        $errors->set('post_id', '投稿IDが整数型の範囲外です。');
    } else {
        $sth = $dbh->prepare(
            'SELECT post_id FROM posts'
            . ' WHERE user_id = :user_id AND post_id = :post_id'
        );
        $sth->execute([
            ':user_id' => $login_user['user_id'],
            ':post_id' => $post_id,
        ]);
        $rows = $sth->fetchAll();
        if (!$rows) {
            $errors->set('post', '投稿が登録されていないか、既に削除されました。最初からやり直してください。');
        } elseif (count($rows) > 1) {
            throw new \Exception('データベースの状態が異常です。システム管理者に連絡してください。');
        }
    }
}

if ($errors->exist()) {
    $template->render('index.html', [
        'post' => '',
        'posts' => [],
        'page_prev' => null,
        'page_next' => null,
    ]);
} else {
    $sth = $dbh->prepare(
        'DELETE FROM posts'
        . ' WHERE user_id = :user_id AND post_id = :post_id'
    );
    $sth->execute([
        ':user_id' => $login_user['user_id'],
        ':post_id' => $post_id,
    ]);
    header('Location: ./');
}
