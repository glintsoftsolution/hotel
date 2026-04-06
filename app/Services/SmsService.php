<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class SmsService
{
    protected $apiKey;
    protected $apiUrl;
    protected $approvedSenders;

    public function __construct()
    {
        $this->apiKey = config('services.sms.api_key');
        $this->apiUrl = config('services.sms.api_url');
        $this->approvedSenders = explode(',', config('services.sms.approved_senders', 'TEST'));
    }

    public function sendSms(
        string $message,
        array $recipients,
        string $sender,
        int $type = 0
    ): array {
        // Validate sender
        if (!$this->isValidSender($sender)) {
            Log::warning("Attempt to use unapproved sender: $sender");
            return [
                'status' => false,
                'http_code' => 400,
                'response' => ['error' => 'Sender ID not approved']
            ];
        }

        // Validate and format recipients
        $validatedRecipients = $this->validateRecipients($recipients);
        if (empty($validatedRecipients)) {
            return [
                'status' => false,
                'http_code' => 400,
                'response' => ['error' => 'No valid recipients provided']
            ];
        }

        // Prepare payload
        $payload = [
            'text' => $message,
            'type' => $type,
            'sender' => $sender,
            'destinations' => $validatedRecipients,
            'callback' => [
                'url' => route('sms.callback'),
                'accept' => 'application/json'
            ]
        ];

        // Make API request
        return $this->makeApiRequest($payload);
    }

    protected function isValidSender(string $sender): bool
    {
        return in_array($sender, $this->approvedSenders);
    }

    protected function validateRecipients(array $recipients): array
    {
        return collect($recipients)
            ->map(fn($num) => preg_replace('/[^0-9]/', '', $num))
            ->filter(fn($num) => strlen($num) >= 9)
            ->map(function ($num) {
                if (str_starts_with($num, '0')) {
                    return '233' . substr($num, 1);
                }
                return str_starts_with($num, '233') ? $num : '233' . $num;
            })
            ->unique()
            ->toArray();
    }

    protected function makeApiRequest(array $payload): array
    {
        $headers = [
            'Host: api.smsonlinegh.com',
            'Content-Type: application/json',
            'Accept: application/json',
            'Authorization: key ' . $this->apiKey
        ];

        $ch = curl_init($this->apiUrl);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYPEER => true
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            Log::error("SMS API Connection Error: $error");
            return [
                'status' => false,
                'http_code' => 502,
                'response' => ['error' => 'Gateway error']
            ];
        }

        $responseData = json_decode($response, true) ?? [];

        if ($httpCode === 200 && isset($responseData['batch'])) {
            $this->storeBatchReference($responseData['batch'], $payload);
        }

        return [
            'status' => $httpCode === 200,
            'http_code' => $httpCode,
            'response' => $responseData
        ];
    }

    protected function storeBatchReference(string $batchId, array $payload): void
    {
        Cache::put(
            "sms_batch_$batchId",
            $payload,
            now()->addDays(2)
        );
    }
}