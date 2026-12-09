<?php
header('Content-Type: text/html; charset=utf-8');

spl_autoload_register(function ($className) {
    $file = __DIR__ . '/classes/' . str_replace('\\', '/', $className) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

$user1 = new User('Иван Петров', 'ivan', '12345');
$user2 = new User('Мария Сидорова', 'maria', 'qwerty');
$user3 = new User('Алексей Смирнов', 'alex', 'pass2026');

$user1->showInfo();
$user2->showInfo();
$user3->showInfo();

$user = new SuperUser('Администратор', 'admin', 'rootpass', 'admin');
$user->showInfo();

echo "<pre>";
print_r($user->getInfo());
echo "</pre>\n";

echo "Авторизация (верные данные): ";
var_dump($user->auth('admin', 'rootpass'));
echo "<br>\n";

echo "Авторизация (неверные данные): ";
var_dump($user->auth('admin', 'wrong'));
echo "<br><br>\n";

echo "Всего обычных пользователей: " . User::$count . "<br>\n";
echo "Всего супер-пользователей: " . SuperUser::$count . "<br><br>\n";
