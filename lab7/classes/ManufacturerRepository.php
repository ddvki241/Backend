<?php
require_once __DIR__ . '/Manufacturer.php';

class ManufacturerRepository {
    public function __construct(private PDO $pdo) {}

    public function findAll(): array {
        $stmt = $this->pdo->query('SELECT id, name, country FROM manufacturers ORDER BY id');
        $result = [];

        foreach ($stmt->fetchAll() as $row) {
            $manufacturer = new Manufacturer($row);
            $result[] = $manufacturer->getAsArray();
        }

        return $result;
    }

    public function findById(int|string $id): ?array {
        $stmt = $this->pdo->prepare('SELECT id, name, country FROM manufacturers WHERE id = :id');
        $stmt->execute(['id' => (int)$id]);
        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        return (new Manufacturer($row))->getAsArray();
    }

    public function add(array $dataArray): int {
        $stmt = $this->pdo->prepare(
            'INSERT INTO manufacturers (name, country) VALUES (:name, :country)'
        );
        $stmt->execute([
            'name' => $dataArray['name'],
            'country' => $dataArray['country'] ?? 'Не вказано'
        ]);

        return (int)$this->pdo->lastInsertId();
    }

    public function updateById(array $dataArray): bool {
        $stmt = $this->pdo->prepare(
            'UPDATE manufacturers SET name = :name, country = :country WHERE id = :id'
        );
        $stmt->execute([
            'id' => (int)$dataArray['id'],
            'name' => $dataArray['name'],
            'country' => $dataArray['country'] ?? 'Не вказано'
        ]);

        return $stmt->rowCount() > 0;
    }

    public function deleteById(int|string $id): bool {
        $stmt = $this->pdo->prepare('DELETE FROM manufacturers WHERE id = :id');
        $stmt->execute(['id' => (int)$id]);

        return $stmt->rowCount() > 0;
    }
}