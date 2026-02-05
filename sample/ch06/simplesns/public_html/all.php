<?php
require_once '..' . DIRECTORY_SEPARATOR . 'common.php';

$posts = [];
$page_prev = null;
$page_next = null;

$cond = [];
$params = [];

$q = $input->get('q');
if (is_null($q) || !is_string($q)) {
    $q = null;
    $where = null;
} else {
    $qs = preg_split('/[\s]+/', mb_convert_kana($q, 's'), -1, PREG_SPLIT_NO_EMPTY);
    if ($qs) {
        $num = 0;
        $q_cond = [];
        foreach ($qs as $each) {
            $q_cond[] = 'p.post LIKE :post' . $num;
            $params[':post' . $num] = '%' . str_replace('%', '\\%', $each) . '%';
            $num++;
        }
        if ($q_cond) {
            $cond[] = '(' . join(' AND ', $q_cond) . ')';
        }
    }
}

$sth = $dbh->prepare(
    'SELECT COUNT(*)'
    . ' FROM posts p'
    . ' JOIN users u USING (user_id)'
    . (!$cond ? '' : ' WHERE ' . join(' AND ', $cond))
);
$sth->execute($params);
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
        . (!$cond ? '' : ' WHERE ' . join(' AND ', $cond))
        . ' ORDER BY p.created_at DESC'
        . ' LIMIT :limit'
        . ' OFFSET :offset'
    );
    $sth->execute($params + [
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
$template->render('all.html', [
    'q' => $q,
    'posts' => $posts,
    'page_prev' => $page_prev,
    'page_next' => $page_next,
]);

