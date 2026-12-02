<?php
require_once __DIR__ . '/Router.php';

class RouterRepository {
    public function __construct(private PDO $pdo) {}

    private function hydrateRouter(array $row): Router {
        return new Router([
            'id' => (int)$row['id'],
            'model' => $row['model'],
            'vendor' => $row['vendor'],
            'price' => (float)$row['price'],
            'manufacturerId' => (int)$row['manufacturer_id'],
            'image' => $row['image'] ?? 'uploads/default.png'
        ]);
    }

    public function findAll(): array {
        $stmt = $this->pdo->query(
            'SELECT id, model, vendor, price, manufacturer_id, image FROM routers ORDER BY id'
        );
        $result = [];

        foreach ($stmt->fetchAll() as $row) {
            $result[] = $this->hydrateRouter($row)->getAsArray();
        }

        return $result;
    }

    public function findById(int|string $id): ?array {
        $stmt = $this->pdo->prepare(
            'SELECT id, model, vendor, price, manufacturer_id, image FROM routers WHERE id = :id'
        );
        $stmt->execute(['id' => (int)$id]);
        $row = $stmt->fetch();

        return $row ? $this->hydrateRouter($row)->getAsArray() : null;
    }

    public function add(array $dataArray): int {
        $stmt = $this->pdo->prepare(
            'INSERT INTO routers (model, vendor, price, manufacturer_id, image)
             VALUES (:model, :vendor, :price, :manufacturer_id, :image)'
        );
        $stmt->execute([
            'model' => $dataArray['model'],
            'vendor' => $dataArray['vendor'],
            'price' => (float)$dataArray['price'],
            'manufacturer_id' => (int)$dataArray['manufacturerId'],
            'image' => !empty($dataArray['image']) ? $dataArray['image'] : null
        ]);

        return (int)$this->pdo->lastInsertId();
    }

    public function attachImage(int $routerId, string $imagePath): bool {
        $stmt = $this->pdo->prepare('UPDATE routers SET image = :image WHERE id = :id');
        $stmt->execute([
            'image' => $imagePath,
            'id' => $routerId
        ]);

        return $stmt->rowCount() > 0;
    }

    public function findByIdWithManufacturer(int $id, $manufacturerRepo = null): ?array {
        $stmt = $this->pdo->prepare(
            'SELECT r.id, r.model, r.vendor, r.price, r.manufacturer_id, r.image,
                    m.name AS manufacturer_name
             FROM routers r
             LEFT JOIN manufacturers m ON r.manufacturer_id = m.id
             WHERE r.id = :id'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        $arr = $this->hydrateRouter($row)->getAsArray();
        $arr['manufacturer_name'] = $row['manufacturer_name'] ?? 'Невідомо';
        return $arr;
    }

    public function findAllWithManufacturers($manufacturerRepo = null): array {
        $stmt = $this->pdo->query(
            'SELECT r.id, r.model, r.vendor, r.price, r.manufacturer_id, r.image,
                    m.name AS manufacturer_name
             FROM routers r
             LEFT JOIN manufacturers m ON r.manufacturer_id = m.id
             ORDER BY r.id'
        );
        $result = [];

        foreach ($stmt->fetchAll() as $row) {
            $arr = $this->hydrateRouter($row)->getAsArray();
            $arr['manufacturer_name'] = $row['manufacturer_name'] ?? 'Невідомо';
            $result[] = $arr;
        }

        return $result;
    }

    public function updateById(array $dataArray): bool {
        if (!empty($dataArray['image'])) {
            $stmt = $this->pdo->prepare(
                'UPDATE routers
                 SET model = :model, vendor = :vendor, price = :price,
                     manufacturer_id = :manufacturer_id, image = :image
                 WHERE id = :id'
            );
            $stmt->execute([
                'id' => (int)$dataArray['id'],
                'model' => $dataArray['model'],
                'vendor' => $dataArray['vendor'],
                'price' => (float)$dataArray['price'],
                'manufacturer_id' => (int)$dataArray['manufacturerId'],
                'image' => $dataArray['image']
            ]);
        } else {
            $stmt = $this->pdo->prepare(
                'UPDATE routers
                 SET model = :model, vendor = :vendor, price = :price,
                     manufacturer_id = :manufacturer_id
                 WHERE id = :id'
            );
            $stmt->execute([
                'id' => (int)$dataArray['id'],
                'model' => $dataArray['model'],
                'vendor' => $dataArray['vendor'],
                'price' => (float)$dataArray['price'],
                'manufacturer_id' => (int)$dataArray['manufacturerId']
            ]);
        }

        return $stmt->rowCount() > 0;
    }

    public function deleteById(int|string $id): bool {
        $stmt = $this->pdo->prepare('DELETE FROM routers WHERE id = :id');
        $stmt->execute(['id' => (int)$id]);

        return $stmt->rowCount() > 0;
    }
}