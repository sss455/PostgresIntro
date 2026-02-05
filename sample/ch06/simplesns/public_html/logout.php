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

$login->logout();

header('Location: ./');
