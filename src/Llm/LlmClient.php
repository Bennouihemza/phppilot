<?php

namespace PhpPilot\Llm;

class LlmClient
{
    private string $baseUrl;
    private string $model;

    public function __construct(
        string $baseUrl = 'http://localhost:11434',
        string $model = 'qwen2.5-coder:1.5b'
    ) {
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->model = $model;
    }

    public function chat(string $prompt): string
    {
        $payload = [
            'model' => $this->model,
            'messages' => [
                ['role' => 'user', 'content' => $prompt]
            ],
            'stream' => false,
            'options' => [
                'num_ctx' => 8192
            ]
        ];

        $ch = curl_init($this->baseUrl . '/api/chat');
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 120,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($response === false) {
            throw new \RuntimeException('cURL error: ' . $error);
        }

        if ($httpCode !== 200) {
            throw new \RuntimeException('Ollama API error (HTTP ' . $httpCode . '): ' . $response);
        }

        $data = json_decode($response, true);

        if (!isset($data['message']['content'])) {
            throw new \RuntimeException('Unexpected Ollama response: ' . $response);
        }

        return $data['message']['content'];
    }
}