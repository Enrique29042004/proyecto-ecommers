<?php

return [

    'default' => env('FILESYSTEM_DISK', 'local'),

    'disks' => [

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app/private'),
            'serve' => true,
            'throw' => false,
            'report' => false,
        ],

        // DISCO PÚBLICO: imágenes de productos.
        // Se expone en /storage/... gracias al enlace simbólico (php artisan storage:link).
        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => env('APP_URL', 'http://localhost').'/storage',
            'visibility' => 'public',
            'throw' => false,
            'report' => false,
        ],

        // DISCO PRIVADO: tickets (bouchers) de pago.
        // No tiene "url" ni enlace simbólico: solo se lee desde PHP, tras pasar por una Policy.
        'privado' => [
            'driver' => 'local',
            'root' => storage_path('app/private/tickets_privados'),
            'visibility' => 'private',
            'throw' => false,
            'report' => false,
        ],

    ],

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
