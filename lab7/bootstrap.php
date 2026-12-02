<?php
require_once __DIR__ . '/classes/BaseEntity.php';
require_once __DIR__ . '/classes/Manufacturer.php';
require_once __DIR__ . '/classes/Router.php';
require_once __DIR__ . '/classes/ManufacturerRepository.php';
require_once __DIR__ . '/classes/RouterRepository.php';

$pdo = new PDO(
    'mysql:host=localhost;dbname=routers_catalog;charset=utf8mb4',
    'root',
    '', // для XAMPP / OpenServer пароль за замовчуванням порожній
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
);

$manufacturerRepo = new ManufacturerRepository($pdo);
$routerRepo = new RouterRepository($pdo);