<?php
require_once '..' . DIRECTORY_SEPARATOR . 'common.php';
$comment_id = $input->get('comment_id');
if (!isset($comment_id) || $comment_id === false || !ctype_digit($comment_id)) {
    exit('コメントが見つかりませんでした。');
}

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
$sth->execute([
    ':comment_id' => $comment_id,
]);
$comment = $sth->fetch();
if (!$comment) {
    exit('コメントが見つかりませんでした。');
}

$parent_comments = [];
if (isset($comment['parent_comment_id'])) {
    $sth = $dbh->prepare(
        'WITH RECURSIVE comment_tree AS ('
            . 'SELECT c.comment_id, c.post_id, c.user_id, c.parent_comment_id, c.comment, c.created_at'
            . ' FROM comments c'
            . ' WHERE comment_id = :comment_id'
            . ' UNION ALL'
            . ' SELECT c.comment_id, c.post_id, c.user_id, c.parent_comment_id, c.comment, c.created_at'
            . ' FROM comments c'
            . ' JOIN comment_tree ct ON (ct.parent_comment_id = c.comment_id)'
        . ')'
        . ' SELECT ct.*, u.user_name'
        . ' FROM comment_tree ct'
        . ' LEFT JOIN users u USING (user_id)'
        . ' ORDER BY ct.created_at'
    );
    $sth->execute([':comment_id' => $comment['parent_comment_id']]);
    $parent_comments = $sth->fetchAll();
}

$template->render('comment.html', [
    'parent_comments' => $parent_comments,
    'comment' => $comment,
    'comment_str' => '',
]);
