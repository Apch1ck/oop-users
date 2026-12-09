<?php

class SuperUser extends User implements ISuperUser, IAuthorizeUser
{
    public $role;

    public static $count = 0;

    public function __construct($name, $login, $password, $role)
    {
        parent::__construct($name, $login, $password);
        $this->role = $role;
        self::$count++;
    }

    public function showInfo()
    {
        echo "Имя: {$this->name}<br>\n";
        echo "Логин: {$this->login}<br>\n";
        echo "Пароль: {$this->password}<br>\n";
        echo "Роль: {$this->role}<br>\n";
        echo "<hr>\n";
    }

    public function getInfo()
    {
        return [
            'name'     => $this->name,
            'login'    => $this->login,
            'password' => $this->password,
            'role'     => $this->role,
        ];
    }

    public function auth($login, $password)
    {
        return $this->login === $login && $this->password === $password;
    }
}
