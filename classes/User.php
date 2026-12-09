<?php

class User extends UserAbstract
{
    public $name;
    public $login;
    public $password;

    public static $count = 0;

    public function __construct($name, $login, $password)
    {
        $this->name = $name;
        $this->login = $login;
        $this->password = $password;

        // Считаем только непосредственные экземпляры класса User, без наследников
        if (get_class($this) === __CLASS__) {
            self::$count++;
        }
    }

    public function showInfo()
    {
        echo "Имя: {$this->name}<br>\n";
        echo "Логин: {$this->login}<br>\n";
        echo "Пароль: {$this->password}<br>\n";
        echo "<hr>\n";
    }

    public function __destruct()
    {
        echo "Пользователь {$this->login} удален<br>\n";
    }
}
