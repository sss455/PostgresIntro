<?php
class Login
{
    private const LOGIN_UID = 'login_user_id';
    private $dbh;
    private $login_user;

    public function __construct(PDO $dbh)
    {
        $this->dbh = $dbh;
        $this->setLoginUser();
    }

    private function setLoginUser()
    {
        if (!isset($_SESSION[self::LOGIN_UID])) {
            $this->login_user = null;
        } else {
            $sth = $this->dbh->prepare(
                'SELECT user_id, user_name, email, description'
                . ' FROM users'
                . ' WHERE user_id = :user_id'
            );
            $sth->execute([':user_id' => $_SESSION[self::LOGIN_UID]]);
            $user = $sth->fetch();
            if ($user) {
                $this->login_user = $user;
            } else {
                $_SESSION[self::LOGIN_UID] = null;
                $this->login_user = null;
            }
        }
    }

    public function user(string $col = null)
    {
        if (is_null($col)) {
            return $this->login_user;
        } elseif (isset($this->login_user[$col])) {
            return $this->login_user[$col];
        }
        return null;
    }

    public function login(int $user_id)
    {
        $_SESSION[self::LOGIN_UID] = $user_id;
        $this->setLoginUser();
        session_regenerate_id(true);
    }

    public function logout()
    {
        $_SESSION[self::LOGIN_UID] = null;
        $this->setLoginUser();
    }
}
