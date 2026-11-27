<?php

declare(strict_types=1);

namespace App;

/**
 * Repository for reading medicine records from a JSON data file.
 */
class MedicineRepository
{
    public function __construct(private readonly string $dataFilePath)
    {
    }

    /**
     * Return all medicines, optionally filtered by category (case-insensitive).
     *
     * @return array<int, array<string, mixed>>
     */
    public function findAll(?string $category = null): array
    {
        $medicines = $this->loadData();

        if ($category === null || trim($category) === '') {
            return $medicines;
        }

        $needle = mb_strtolower(trim($category));

        return array_values(array_filter(
            $medicines,
            static fn(array $item): bool => mb_strtolower((string) ($item['category'] ?? '')) === $needle
        ));
    }

    /**
     * Find a single medicine by its numeric ID, or return null if not found.
     *
     * @return array<string, mixed>|null
     */
    public function findById(int $id): ?array
    {
        foreach ($this->loadData() as $item) {
            if ((int) ($item['id'] ?? 0) === $id) {
                return $item;
            }
        }

        return null;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function loadData(): array
    {
        if (!is_file($this->dataFilePath)) {
            return [];
        }

        $content = file_get_contents($this->dataFilePath);
        if ($content === false) {
            return [];
        }

        $decoded = json_decode($content, true);

        return is_array($decoded) ? $decoded : [];
    }
}
