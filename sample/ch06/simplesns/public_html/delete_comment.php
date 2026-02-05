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

// コメントID
$comment_id = $input->post('comment_id');
if (!isset($comment_id) || !ctype_digit($comment_id)) {
    $errors->set('post', 'フォームを利用してください。');
} else {
    $comment_id_as_string = $comment_id;
    $comment_id = (int) $comment_id;
    if ($comment_id_as_string !== (string) $comment_id) {
        $errors->set('comment_id', 'コメントIDが整数型の範囲外です。');
    } else {
        $sth = $dbh->prepare(
            'SELECT comment_id FROM comments'
            . ' WHERE user_id = :user_id AND comment_id = :comment_id'
        );
        $sth->execute([
            ':user_id' => $login_user['user_id'],
            ':comment_id' => $comment_id,
        ]);
        $rows = $sth->fetchAll();
        if (!$rows) {
            $errors->set('comment', 'コメントが登録されていないか、既に削除されました。最初からやり直してください。');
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
        'UPDATE comments'
        . ' SET user_id = NULL, comment = NULL'
        . ' WHERE user_id = :user_id AND comment_id = :comment_id'
    );
    $sth->execute([
        ':user_id' => $login_user['user_id'],
        ':comment_id' => $comment_id,
    ]);
    header('Location: ./');
}
