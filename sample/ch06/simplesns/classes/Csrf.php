<?php
class Csrf
{
    const TOKEN_NAME = 'csrf_token';

    public function getToken()
    {
        if (empty($_SESSION['base_sid']) || $_SESSION['base_sid'] !== session_id()) {
            if (function_exists('random_bytes')) {
                $bytes = random_bytes(32);
            } else {
                $bytes = openssl_random_pseudo_bytes(32);
            }
            $_SESSION['csrf_token'] = bin2hex($bytes);
            $_SESSION['base_sid'] = session_id();
        }
        return $_SESSION['csrf_token'];
    }

    public function check()
    {
        if (!filter_has_var(INPUT_POST, self::TOKEN_NAME)) {
            return false;
        }
        $check_start_at = microtime(true);
        $token = filter_input(INPUT_POST, self::TOKEN_NAME, FILTER_DEFAULT, FILTER_REQUIRE_SCALAR);
        if ($token === false || $token === '') {
            $match = false;
        } else {
            $match = hash_equals(self::getToken(), $token);
        }
        if (!$match) {
            @time_sleep_until($check_start_at + 1);
            return false;
        }
        return true;
    }
}
