<?php
require_once '..' . DIRECTORY_SEPARATOR . 'common.php';

$login_user = $login->user();
if (!$login_user) {
    header('Location: ./login.php');
}

// リクエストメソッドがPOSTかのチェック
if (!$input->isPost()) {
    exit('フォームを利用してください。');
}

// CSRFトークンチェック
if (!$csrf->check()) {
    exit('フォームを利用してください。');
}

// 投稿の取得
$post_id = $input->post('post_id');
if (!isset($post_id) || $post_id === false || !ctype_digit($post_id)) {
    exit('フォームを利用してください。');
} else {
    $sth = $dbh->prepare(
        'SELECT p.post_id, p.user_id, p.post, p.created_at, u.user_name'
        . ' FROM posts p'
        . ' JOIN users u USING (user_id)'
        . ' WHERE post_id = :post_id'
    );
    $sth->execute([':post_id' => $post_id]);
    $post = $sth->fetch();
    if (empty($post)) {
        exit('投稿が見つかりませんでした。');
    }
}

// 親コメントID
$parent_comment = [];
$parent_comment_id = $input->post('parent_comment_id');
if (!isset($parent_comment_id)) {
    // OK
} elseif ($parent_comment_id === false || !ctype_digit($parent_comment_id)) {
    exit('フォームを利用してください。');
} else {
    $sth = $dbh->prepare(
        'SELECT c.comment_id, c.post_id, c.user_id, c.parent_comment_id, c.comment, c.created_at'
        . ', u.user_name'
        . ', p.post, p.created_at AS post_created_at'
        . ', pu.user_name AS post_user_name'
        . ' FROM comments c'
        . ' LEFT JOIN users u USING (user_id)'
        . ' JOIN posts p USING (post_id)'
        . ' JOIN users pu ON (pu.user_id = p.user_id)'
        . ' WHERE comment_id = :comment_id'
    );
    $sth->execute([':comment_id' => $parent_comment_id]);
    $parent_comment = $sth->fetch();
    if (empty($parent_comment)) {
        exit('親コメントが見つかりませんでした。');
    } elseif ($parent_comment['post_id'] !== $post['post_id']) {
        exit('投稿IDと親コメントの投稿IDが一致しません。');
    }
}

// コメント
$comment = $input->post('comment');
if (!isset($comment)) {
    $errors->set('comment', 'フォームを利用してください。');
} elseif ($comment === false) {
    $errors->set('comment', '使用できない文字列が含まれています。');
} elseif (trim($comment) === '') {
    $errors->set('comment', 'コメントを入力してください。');
} elseif (mb_strlen($comment) > 140) {
    $errors->set('comment', 'コメントは140文字以内で入力してください。');
}

if ($errors->exist()) {
    if (isset($parent_comment['comment_id'])) {
        $template->render('comment.html', [
            'comment' => $parent_comment,
            'comment_str' => $comment,
        ]);
    } else {
        $template->render('post.html', [
            'post' => $post,
            'comments' => [],
            'comment' => $comment,
            'page_prev' => null,
            'page_next' => null,
            'count' => 0,
        ]);
    }
} else {
    $sth = $dbh->prepare(
        'INSERT INTO comments (post_id, user_id, parent_comment_id, comment, created_at)'
        . ' VALUES (:post_id, :user_id, :parent_comment_id, :comment, CURRENT_TIMESTAMP)'
    );
    $sth->execute([
        ':post_id' => $post['post_id'],
        ':user_id' => $login_user['user_id'],
        ':parent_comment_id' => (isset($parent_comment['comment_id']) ? $parent_comment['comment_id']: null),
        ':comment' => $comment,
    ]);
    header('Location: ./post.php?post_id=' . rawurlencode($post['post_id']));
}
