<?php
require_once __DIR__ . '/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];
$resource = $_GET['resource'] ?? '';
$action = $_GET['action'] ?? null;
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

function readJsonBody(): array {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function respond(mixed $data, int $status = 200): never {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

// --- ВИРОБНИКИ (manufacturers) ---
if ($resource === 'manufacturers' && $method === 'GET') {
    respond($manufacturerRepo->findAll());
}

if ($resource === 'manufacturers' && $method === 'POST') {
    $data = readJsonBody();
    $name = trim($data['name'] ?? '');
    $country = trim($data['country'] ?? '');

    if ($name === '' || $country === '') {
        respond(['error' => 'Назва виробника та країна є обов’язковими полями.'], 400);
    }

    $newId = $manufacturerRepo->add([
        'name' => $name,
        'country' => $country
    ]);

    respond($manufacturerRepo->findById($newId), 201);
}

// --- МАРШРУТИЗАТОРИ (routers) ---
if ($resource === 'routers' && $method === 'GET') {
    respond($routerRepo->findAllWithManufacturers($manufacturerRepo));
}

if ($resource === 'routers' && $method === 'POST' && $action === null) {
    $data = readJsonBody();
    $model = trim($data['model'] ?? '');
    $vendor = trim($data['vendor'] ?? '');
    $price = (float)($data['price'] ?? 0);
    $manufacturerId = (int)($data['manufacturerId'] ?? 0);

    if ($model === '' || $vendor === '' || $price <= 0 || $manufacturerRepo->findById($manufacturerId) === null) {
        respond(['error' => 'Некоректні дані маршрутизатора або обрано неіснуючого виробника.'], 400);
    }

    $newId = $routerRepo->add([
        'model' => $model,
        'vendor' => $vendor,
        'price' => $price,
        'manufacturerId' => $manufacturerId
    ]);

    respond($routerRepo->findByIdWithManufacturer($newId, $manufacturerRepo), 201);
}

// --- ЗАВАНТАЖЕННЯ ЗОБРАЖЕННЯ (multipart/form-data) ---
if ($resource === 'routers' && $action === 'photo' && $method === 'POST') {
    if ($id === null || $routerRepo->findById($id) === null) {
        respond(['error' => 'Маршрутизатор не знайдено.'], 404);
    }

    if (empty($_FILES['image']['name']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        respond(['error' => 'Файл не надіслано або сталася помилка завантаження.'], 400);
    }

    $fileTmpPath = $_FILES['image']['tmp_name'];
    $fileExtension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $fileTmpPath);
    finfo_close($finfo);

    $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/webp'];
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

    if (!in_array($mimeType, $allowedMimeTypes, true) || !in_array($fileExtension, $allowedExtensions, true)) {
        respond(['error' => 'Неприпустимий тип файлу. Дозволені формати: JPG, PNG, WEBP.'], 400);
    }

    $uploadDir = __DIR__ . '/uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $newFileName = uniqid('router_', true) . '.' . $fileExtension;
    $destPath = $uploadDir . $newFileName;

    if (!move_uploaded_file($fileTmpPath, $destPath)) {
        respond(['error' => 'Помилка при збереженні файлу на сервері.'], 500);
    }

    $imagePath = 'uploads/' . $newFileName;
    $routerRepo->attachImage($id, $imagePath);

    respond($routerRepo->findByIdWithManufacturer($id, $manufacturerRepo), 200);
}

respond(['error' => 'Невідомий маршрут або метод запиту.'], 404);