<?php
require_once '..' . DIRECTORY_SEPARATOR . 'common.php';

$post_id = $input->get('post_id');
if (!isset($post_id) || $post_id === false || !ctype_digit($post_id)) {
    exit('投稿が見つかりませんでした。');
}

$sth = $dbh->prepare(
    'SELECT p.post_id, p.user_id, p.post, p.created_at, u.user_name'
    . ' FROM posts p'
    . ' JOIN users u USING (user_id)'
    . ' WHERE post_id = :post_id'
);
$sth->execute([
    ':post_id' => $post_id,
]);
$post = $sth->fetch();
if (!$post) {
    exit('投稿が見つかりませんでした。');
}

$comments = [];
$page_prev = null;
$page_next = null;

$sth = $dbh->prepare(
    'SELECT COUNT(*)'
    . ' FROM comments'
    . ' WHERE post_id = :post_id'
);
$sth->execute([
    ':post_id' => $post['post_id'],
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
        'SELECT c.comment_id, c.post_id, c.user_id, c.parent_comment_id, c.comment, c.created_at'
        . ', u.user_name'
        . ' FROM comments c'
        . ' LEFT JOIN users u USING (user_id)'
        . ' WHERE post_id = :post_id'
        . ' ORDER BY c.created_at ASC'
        . ' LIMIT :limit'
        . ' OFFSET :offset'
    );
    $sth->execute([
        ':post_id' => $post['post_id'],
        ':limit' => $limit,
        ':offset' => $offset,
    ]);
    $comments = $sth->fetchAll();
    if ($page > 1) {
        $page_prev = $page - 1;
    }
    if ($count > $offset + count($comments)) {
        $page_next = $page + 1;
    }
}

$template->render('post.html', [
    'post' => $post,
    'comments' => $comments,
    'comment' => '',
    'page_prev' => $page_prev,
    'page_next' => $page_next,
    'count' => $count,
]);

