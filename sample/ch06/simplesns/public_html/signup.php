<?php
require_once '..' . DIRECTORY_SEPARATOR . 'common.php';

// リクエストメソッドがPOSTかどうかで処理を分岐します
if (!$input->isPost()) {

    // POST 以外
    $template->render('signup.html', [
        'user_name' => '',
        'email' => '',
        'description' => '',
    ]);

} else {

    // POST

    // CSRF トークンチェック
    if (!$csrf->check()) {
        $errors->set('', 'フォームを利用してください。');
    }

    // ユーザー名（user_name）
    $user_name = $input->post('user_name');
    if (!isset($user_name)) {
        $errors->set('user_name', 'フォームを利用してください。');
    } elseif ($user_name === false) {
        $errors->set('user_name', '使用できない文字列が含まれています。');
    } elseif ($user_name === '') {
        $errors->set('user_name', 'ユーザー名を入力してください。');
    } elseif (preg_match('/[^\w\-]/', $user_name)) {
        $errors->set('user_name', 'ユーザー名には英数字とアンダースコア"_"とハイフン"-"が使えます。');
    } elseif (strlen($user_name) < 5 || strlen($user_name) > 32) {
        $errors->set('user_name', 'ユーザー名は5文字以上32文字以内で入力してください。');
    } elseif (preg_match('/^\d+$/D', $user_name)) {
        $errors->set('user_name', 'ユーザー名を数字のみにすることはできません。');
    } else {
        $sth = $dbh->prepare(
            'SELECT user_id FROM users WHERE lower(user_name) = lower(:user_name)'
        );
        $sth->execute([':user_name' => $user_name]);
        $same_user = $sth->fetch();
        if ($same_user !== false) {
            $errors->set('user_name', 'このユーザー名は既に使われています。');
        }
    }

    // パスワード（user_pw）
    $user_pw = $input->post('user_pw');
    if (!isset($user_pw)) {
        $errors->set('user_pw', 'フォームを利用してください。');
    } elseif ($user_pw === false) {
        $errors->set('user_pw', '使用できない文字列が含まれています。');
    } elseif ($user_pw === '') {
        $errors->set('user_pw', 'パスワードを入力してください。');
    } elseif (strlen($user_pw) < 8 || strlen($user_pw) > 72) {
        $errors->set('user_pw', 'パスワードは8文字以上72文字以内で入力してください。');
    } elseif (!(
        preg_match('/[a-z]/', $user_pw)
        && preg_match('/[A-Z]/', $user_pw)
        && preg_match('/[0-9]/', $user_pw)
    )) {
        $errors->set('user_pw', 'パスワードには半角の、英小文字・大文字・数字をそれぞれ１文字以上使ってください。');
    } elseif (!preg_match('/^[ -~]+$/D', $user_pw)) {
        $errors->set('user_pw', 'パスワードは半角の数字・英字・記号だけで入力してください。');
    }

    // メールアドレス（email）
    $email = $input->post('email');
    if (!isset($email)) {
        $errors->set('email', 'フォームを利用してください。');
    } elseif ($email === false) {
        $errors->set('email', '使用できない文字列が含まれています。');
    } elseif ($email === '') {
        $errors->set('email', 'メールアドレスを入力してください。');
    } elseif (strlen($email) > 254) {
        $errors->set('email', 'メールアドレスは254文字以内で入力してください。');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL, FILTER_FLAG_EMAIL_UNICODE)) {
        $errors->set('email', 'メールアドレスとして認識できませんでした。');
    } else {
        list($local_part, $domain_part) = explode('@', $email, 2);
        if (
            !checkdnsrr($domain_part, 'MX')
            && !checkdnsrr($domain_part, 'A')
            && !checkdnsrr($domain_part, 'AAAA')
        ) {
            $errors->set('email', '現存するメールアドレスを入力してください。');
        } else {
            $sth = $dbh->prepare(
                'SELECT user_id FROM users WHERE lower(email) = lower(:email)'
            );
            $sth->execute([':email' => $email]);
            $same_user = $sth->fetch();
            if ($same_user !== false) {
                $errors->set('email', 'このメールアドレスは既に使われています。');
            }
        }
    }

    // 自己紹介（description）
    $description = $input->post('description');
    if (!isset($description)) {
        $errors->set('description', 'フォームを利用してください。');
    } elseif ($description === false) {
        $errors->set('description', '使用できない文字列が含まれています。');
    } elseif (strlen($description) > 1000) {
        $errors->set('description', '自己紹介は1000文字以内で入力してください。');
    }

    if ($errors->exist()) {

        $template->render('signup.html', [
            'user_name' => $user_name,
            'email' => $email,
            'description' => $description,
        ]);

    } else {

        $sth = $dbh->prepare(
            'INSERT INTO users (user_name, user_pw_hash, email, description)'
            . ' VALUES (:user_name, :user_pw_hash, :email, :description)'
        );
        $sth->execute([
            'user_name' => $user_name,
            'user_pw_hash' => password_hash($user_pw, PASSWORD_DEFAULT),
            'email' => $email,
            'description' => $description,
        ]);
        header('Location: ./login.php');

    }
}

