<?php

$configuredOrigins = array_filter(array_map('trim', explode(',', (string) env('CORS_ALLOWED_ORIGINS', ''))));
$allowedOriginPatterns = [];

if (empty($configuredOrigins)) {
    $configuredOrigins = array_filter([
        env('FRONTEND_URL'),
        env('APP_URL'),
    ]);

    if (env('APP_ENV') !== 'production') {
        $configuredOrigins = array_merge($configuredOrigins, [
            'http://localhost:3000',
            'http://127.0.0.1:3000',
            'http://localhost:3001',
            'http://127.0.0.1:3001',
        ]);

        // Secara dinamis menambahkan Origin saat ini jika berasal dari jaringan lokal atau terowongan tunneling
        if (isset($_SERVER['HTTP_ORIGIN'])) {
            $origin = $_SERVER['HTTP_ORIGIN'];
            if (
                str_starts_with($origin, 'http://192.168.') || 
                str_starts_with($origin, 'http://10.') || 
                str_starts_with($origin, 'http://172.') ||
                str_starts_with($origin, 'http://localhost:') ||
                str_starts_with($origin, 'http://127.0.0.1:') ||
                str_ends_with($origin, '.loca.lt') ||
                str_ends_with($origin, '.ngrok-free.app') ||
                str_ends_with($origin, '.ngrok.io')
            ) {
                $configuredOrigins[] = $origin;
            }
        }

        $allowedOriginPatterns = [
            '#^http://10(?:\.\d{1,3}){3}:(?:3000|3001)$#',
            '#^http://172\.(?:1[6-9]|2\d|3[0-1])(?:\.\d{1,3}){2}:(?:3000|3001)$#',
            '#^http://192\.168(?:\.\d{1,3}){2}:(?:3000|3001)$#',
        ];
    }
}

return [
    'paths' => ['api/*', 'sanctum/csrf-cookie'],
    'allowed_methods' => ['*'],
    'allowed_origins' => array_values(array_unique(array_filter($configuredOrigins, fn ($origin) => $origin !== '*'))),
    'allowed_origins_patterns' => $allowedOriginPatterns,
    'allowed_headers' => ['*'],
    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => true,
];
