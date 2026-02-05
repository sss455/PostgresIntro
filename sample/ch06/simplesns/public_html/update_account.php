<?php
require_once '..' . DIRECTORY_SEPARATOR . 'common.php';

$login_user = $login->user();
if (!$login_user) {
    header('Location: ./login.php');
}


$sth = $dbh->prepare(
  'SELECT u.user_name, u.user_pw_hash, u.email, u.description'
  . ' FROM users u'
  . ' WHERE u.user_id = :user_id'
);
$sth->execute([
    ':user_id' => $login_user['user_id'],
]);
$account = $sth->fetch();

if (!$input->isPost()) {

    unset($account['user_pw_hash']);
    $template->render('update_account.html', [
        'account' => $account,
        'user_name' => $account['user_name'],
        'email' => $account['email'],
        'description' => $account['description'],
    ]);

} else {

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
            'SELECT user_id'
            . ' FROM users'
            . ' WHERE lower(user_name) = lower(:user_name)'
            . ' AND user_id <> :user_id'
        );
        $sth->execute([
            ':user_name' => $user_name,
            ':user_id' => $login_user['user_id']
        ]);
        $same_user = $sth->fetch();
        if ($same_user !== false) {
            $errors->set('user_name', 'このユーザー名は既に使われています。');
        }
    }

    // 現在のパスワード（current_user_pw）
    $current_user_pw = $input->post('current_user_pw');
    $current_user_pw_ok = null;
    if (!isset($current_user_pw)) {
        $errors->set('current_user_pw', 'フォームを利用してください。');
    } elseif ($current_user_pw === false) {
        $errors->set('current_user_pw', '使用できない文字列が含まれています。');
    } elseif ($current_user_pw === '') {
        $current_user_pw_ok = false;
    } else {
        if (!password_verify($current_user_pw, $account['user_pw_hash'])) {
           $errors->set('current_user_pw', '現在のパスワードが一致しません。');
        } else {
            $current_user_pw_ok = true;
        }
    }

    // 新しいパスワード（user_pw）
    $user_pw = $input->post('user_pw');
    $update_user_pw = null;
    if (!isset($user_pw)) {
        $errors->set('user_pw', 'フォームを利用してください。');
    } elseif ($user_pw === false) {
        $errors->set('user_pw', '使用できない文字列が含まれています。');
    } elseif ($user_pw === '') {
        $update_user_pw = false;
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
    } else {
        if (!$current_user_pw_ok) {
            $errors->set('current_user_pw', 'パスワードを変更する際は、現在のパスワードを入力してください');
            $errors->set('user_pw', 'パスワードを変更する際は、現在のパスワードを入力してください');
        } else {
            $update_user_pw = true;
        }
    }

    // メールアドレス（email）
    $email = $input->post('email');
    $update_email = null;
    if (!isset($email)) {
        $errors->set('email', 'フォームを利用してください。');
    } elseif ($email === false) {
        $errors->set('email', '使用できない文字列が含まれています。');
    } elseif ($email === '') {
        $update_email = false;
    } elseif (strlen($email) > 254) {
        $errors->set('email', 'メールアドレスは254文字以内で入力してください。');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL, FILTER_FLAG_EMAIL_UNICODE)) {
        $errors->set('email', 'メールアドレスとして認識できませんでした。');
    } elseif ($email === $account['email']) {
        $update_email = false;
    } else {
        list($local_part, $domain_part) = explode('@', $email, 2);
        if (
            !checkdnsrr($domain_part, 'MX')
            && !checkdnsrr($domain_part, 'A')
            && !checkdnsrr($domain_part, 'AAAA')
        ) {
            $errors->set('email', '現存するメールアドレスを入力してください。');
        } else {
            if (!$current_user_pw_ok) {
                $errors->set('current_user_pw', 'メールアドレスを変更する際は、現在のパスワードを入力してください');
                $errors->set('email', 'メールアドレスを変更する際は、現在のパスワードを入力してください');
            } else {
                $sth = $dbh->prepare(
                    'SELECT user_id'
                    . ' FROM users'
                    . ' WHERE lower(email) = lower(:email)'
                    . ' AND user_id <> :user_id'
                );
                $sth->execute([
                    ':email' => $email,
                    ':user_id' => $login_user['user_id']
                ]);
                $same_user = $sth->fetch();
                if ($same_user !== false) {
                    $errors->set('email', 'このメールアドレスは既に使われています。');
                } else {
                    $update_email = true;
                }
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

        unset($account['user_pw_hash']);
        $template->render('update_account.html', [
            'account' => $account,
            'user_name' => $user_name,
            'email' => $email,
            'description' => $description,
        ]);


    } else {

        // この
        $sth = $dbh->prepare(
            'UPDATE users'
            . ' SET user_name = :user_name'
            . (!$update_user_pw ? '' : ', user_pw_hash = :user_pw_hash')
            . (!$update_email ? '' : ', email = :email')
            . ', description = :description'
            . ', updated_at = CURRENT_TIMESTAMP'
            . ' WHERE user_id = :user_id'
        );
        $params = [
            ':user_name' => $user_name,
            ':description' => $description,
            ':user_id' => $login_user['user_id'],
        ];
        if ($update_user_pw) {
            $params[':user_pw_hash'] = password_hash($user_pw, PASSWORD_DEFAULT);
        }
        if ($update_email) {
            $params[':email'] = $email;
        }

        $sth->execute($params);
        header('Location: ./user.php?user_name=' . urlencode($user_name));

    }
}
