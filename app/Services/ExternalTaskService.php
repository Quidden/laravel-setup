<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;


class ExternalTaskService
{
    private string $baseurl = 'https://jsonplaceholder.typicode.com/todos';

    public function getExternalTasks(): array
    {
        return $this->request('GET', '');
    }

    public function getExternalTaskById(int $id): array
    {
        return $this->request('GET', "/{$id}");
    }

    public function sendTaskData(array $data): array
    {
        return $this->request('POST', '', $data);
    }

    private function request(
        string $method,
        string $endpoint,
        array  $data = []
    ): array
    {
        $url = $this->baseurl . $endpoint;

        try {
            $client = Http::timeout(5)-> acceptJson();

            if ($method === 'POST') {
                $response = $client->post($url, $data);
            } else {
                $response = $client->get($url);
            }

            $context = [
                'method' => $method,
                'url' => $url,
                'status' => $response->status(),
            ];

            if ($response->successful()) {
                Log::info('success', $context);
            } elseif($response->failed()) {
                Log::error('error', $context);
            }
            return [
                'data' => $response->json(),
                'status' => $response->status(),
            ];
        } catch (ConnectionException $exception){
            Log::error('error', [
                'method' => $method,
                'url' => $url,
                'exception' => $exception->getMessage(),
            ]);
        }
        return [
            'data' => [
                'message' => 'An error occurred while processing your request.',
            ],
            'status' => 503,
        ];
    }
}
