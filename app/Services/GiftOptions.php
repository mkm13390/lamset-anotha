<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class GiftOptions
{
    protected string $path = 'gift-options.json';

    public function read(): array
    {
        if (! Storage::disk('local')->exists($this->path)) {
            return ['cards' => [], 'phrases' => []];
        }

        $data = json_decode(Storage::disk('local')->get($this->path), true);

        return [
            'cards' => $data['cards'] ?? [],
            'phrases' => $data['phrases'] ?? [],
        ];
    }

    public function save(array $data): void
    {
        Storage::disk('local')->put(
            $this->path,
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }

    public function activeCards(): array
    {
        return array_values(array_filter(
            $this->read()['cards'],
            fn ($card) => ($card['status'] ?? true) == true
        ));
    }

    public function activePhrases(): array
    {
        return array_values(array_filter(
            $this->read()['phrases'],
            fn ($phrase) => ($phrase['status'] ?? true) == true
        ));
    }
}
