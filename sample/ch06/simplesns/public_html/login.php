<?php
require_once '..' . DIRECTORY_SEPARATOR . 'common.php';

// リクエストメソッドがPOSTかどうかで処理を変える
if (!$input->isPost()) {
    // POST 以外
    $template->render('login.html', [
        'user_name_or_email' => '',
    ]);
} else {
    // POST
    // CSRFトークンチェック
    if (!$csrf->check()) {
        $errors->set('', 'フォームを利用してください。');
    }

    // ユーザー名 （user_name）
    $user_name_or_email = $input->post('user_name_or_email');
    if (!isset($user_name_or_email)) {
        $errors->set('user_name_or_email', 'フォームを利用してください。');
    } elseif ($user_name_or_email === false) {
        $errors->set('user_name_or_email', '使用できない文字列が含まれています。');
    } elseif ($user_name_or_email === '') {
        $errors->set('user_name_or_email', 'ユーザー名/メールアドレスを入力してください。');
    } elseif (strlen($user_name_or_email) > 254) {
        $errors->set('user_name_or_email', 'ユーザー名/メールアドレスは254文字以内で入力してください。');
    }

    // パスワード （user_pw）
    $user_pw = $input->post('user_pw');
    if (!isset($user_pw)) {
        $errors->set('user_pw', 'フォームを利用してください。');
    } elseif ($user_pw === false) {
        $errors->set('user_pw', '使用できない文字列が含まれています。');
    } elseif ($user_pw === '') {
        $errors->set('user_pw', 'パスワードを入力してください。');
    } elseif (strlen($user_pw) > 72) {
        $errors->set('user_pw', 'パスワードは72文字以内で入力してください。');
    }
    if (!$errors->exist()) {
        $sth = $dbh->prepare(
            'SELECT user_id, user_pw_hash'
            . ' FROM users'
            . ' WHERE lower(user_name) = lower(:user_name)'
            . ' OR lower(email) = lower(:email)'
        );
        $sth->execute([
            'user_name' => $user_name_or_email,
            'email' => $user_name_or_email,
        ]);
        $user = $sth->fetch();
        if (!$user || !password_verify($user_pw, $user['user_pw_hash'])) {
           $errors->set('user_pw', 'ユーザー名/メールアドレスと、パスワードの組み合わせが間違っています。');
        }
    }

    if ($errors->exist()) {
        $template->render('login.html', [
           'user_name_or_email' => $user_name_or_email,
        ]);
    } else {
        $login->login($user['user_id']);
        header('Location: ./');
    }
}

