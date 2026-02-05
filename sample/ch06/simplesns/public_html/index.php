<?php
require_once '..' . DIRECTORY_SEPARATOR . 'common.php';

$posts = [];
$page_prev = null;
$page_next = null;
if ($login->user()) {
    $sth = $dbh->prepare(
        'SELECT COUNT(*)'
        . ' FROM posts p'
        . ' JOIN users u USING (user_id)'
        . ' WHERE u.user_id IN ('
            . 'SELECT followed_user_id'
            . ' FROM follows'
            . ' WHERE user_id = :user_id'
        . ')'
    );
    $sth->execute([':user_id' => $login->user('user_id')]);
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
            . ' WHERE p.user_id IN ('
                . 'SELECT f.followed_user_id'
                . ' FROM follows f'
                . ' WHERE user_id = :user_id'
            . ')'
            . ' ORDER BY p.created_at DESC'
            . ' LIMIT :limit'
            . ' OFFSET :offset'
        );
        $sth->execute([
            ':user_id' => $login->user('user_id'),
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
}
$template->render('index.html', [
    'post' => '',
    'posts' => $posts,
    'page_prev' => $page_prev,
    'page_next' => $page_next,
]);
