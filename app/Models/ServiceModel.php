<?php

namespace App\Models;

class ServiceModel
{
    private const SERVICES = [
        'development' => [
            'class' => 'Development',
            'icon' => 'Develop-hover-icn.png',
        ],
        'design' => [
            'class' => 'Desdin',
            'icon' => 'desgin-hover-icn.png',
        ],
        'concept' => [
            'class' => 'Concept',
            'icon' => 'concept-hover-icn.png',
        ],
        'system' => [
            'class' => 'System',
            'icon' => 'systam-hover-icn.png',
        ],
    ];

    public function all(): array
    {
        return self::SERVICES;
    }

    public function find(string $slug): ?array
    {
        return self::SERVICES[$slug] ?? null;
    }
}
