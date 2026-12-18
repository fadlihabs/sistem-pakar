<?php

declare(strict_types=1);

final class KnowledgeBase
{
    private array $data;

    public function __construct(string $filePath)
    {
        if (!is_file($filePath)) {
            throw new RuntimeException("Knowledge file not found: {$filePath}");
        }

        $raw = file_get_contents($filePath);
        if ($raw === false) {
            throw new RuntimeException('Unable to read knowledge file.');
        }

        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            throw new RuntimeException('Knowledge file is not valid JSON.');
        }

        $this->data = $decoded;
    }

    public function gejala(): array
    {
        return $this->data['gejala'] ?? [];
    }

    public function kerusakan(): array
    {
        return $this->data['kerusakan'] ?? [];
    }

    public function aturan(): array
    {
        return $this->data['aturan'] ?? [];
    }

    public function pertanyaanLanjutan(): array
    {
        return $this->data['pertanyaan_lanjutan'] ?? [];
    }
}
