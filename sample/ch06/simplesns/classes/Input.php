<?php
class Input
{
    public function isPost()
    {
        return isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    public function get(string $name, bool $as_array = false, bool $allow_binary = false)
    {
        return $this->filter(INPUT_GET, $name, $as_array, $allow_binary);
    }

    public function post(string $name, bool $as_array = false, bool $allow_binary = false)
    {
        return $this->filter(INPUT_POST, $name, $as_array, $allow_binary);
    }

    private function filter($type, string $name, bool $as_array = false, bool $allow_binary = false)
    {
        if (!filter_has_var($type, $name)) {
            return null;
        }
        $filter_flags = $as_array ? FILTER_REQUIRE_ARRAY : FILTER_REQUIRE_SCALAR;
        $value = filter_input($type, $name, FILTER_DEFAULT, $filter_flags);
        if ($value === false) {
            return false; // 配列／文字列が正しく設定されていません
        }
        if (!$allow_binary) {
            $bad_input_exists = false;
            filter_input($type, $name, FILTER_CALLBACK, ['options' => function ($string) use (&$bad_input_exists) {
                if (strpos($string, "\0") !== false) {
                    $bad_input_exists = true; // NULLバイトは許されていません;
                }
                if (!mb_check_encoding($string)) {
                    $bad_input_exists = true; // 不正なエンコーディングが見つかりました
                }
            }]);
            if ($bad_input_exists) {
                return false;
            }
        }
        return $value;
    }
}

