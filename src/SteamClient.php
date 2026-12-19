<?php  

namespace Suceleste\Steam;

use Illuminate\Http\Client\Factory;
use RuntimeException;

class SteamClient
{
    public function __construct(
        private Factory $http,
        private ?string $apiKey,
    ) {}

    public function get(string $path, array $params = []): array
    {
        $response = $this->http
                        ->baseUrl('https://api.steampowered.com')
                        ->timeout(10)
                        ->get($path, [...$params, 'key' => $this->apiKey, 'format' => 'json']);

        if ($response->failed()) {
            throw new RuntimeException('Steam API error: '.$response->status());
        }

        $data = $response->json();

        if (! is_array($data)) {
            throw new RuntimeException(' Steam APi returned invalid JSON');
        }

        return $data ;
    }
}