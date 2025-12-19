<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsappMessageService
{
    private string $token;
    private string $url;
    private int $timeout;
    private int $retryTimes;
    private int $retrySleep;

    public function __construct()
    {
        $this->token = config('whats_app.token');
        $this->url = rtrim(config('whats_app.url'), '/');
        $this->timeout = config('whats_app.timeout', 30);
        $this->retryTimes = config('whats_app.retry_times', 3);
        $this->retrySleep = config('whats_app.retry_sleep', 100);
    }

    /**
     * Send a text message via WhatsApp
     *
     * @param string $phone Recipient phone number
     * @param string $message Message content
     * @return bool Success status
     */
    public function sendMessage(string $phone, string $message): bool
    {
        try {
            $response = Http::timeout($this->timeout)
                ->retry($this->retryTimes, $this->retrySleep)
                ->asForm()
                ->post("{$this->url}/messages/chat", [
                    'token' => $this->token,
                    'to' => $phone,
                    'body' => $message
                ]);

            if ($response->successful()) {
                Log::info('WhatsApp message sent successfully', [
                    'phone' => $phone,
                    'message_length' => strlen($message),
                    'response' => $response->json()
                ]);
                return true;
            }

            Log::error('WhatsApp message send failed', [
                'phone' => $phone,
                'status' => $response->status(),
                'response_body' => $response->body()
            ]);
            return false;

        } catch (\Exception $e) {
            Log::error('WhatsApp message exception', [
                'phone' => $phone,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return false;
        }
    }

    /**
     * Send a document via WhatsApp
     *
     * @param string $phone Recipient phone number
     * @param string $fileUrl Document URL
     * @param string $originalName Original file name
     * @param string $ext File extension
     * @param string|null $fileName Custom file name (optional)
     * @return bool Success status
     */
    public function sendDocument(string $phone, string $fileUrl, string $originalName, string $ext, ?string $fileName = null): bool
    {
        try {
            $fileName = $fileName ? "{$fileName}.{$ext}" : $originalName;

            $response = Http::timeout($this->timeout)
                ->retry($this->retryTimes, $this->retrySleep)
                ->asForm()
                ->post("{$this->url}/messages/document", [
                    'token' => $this->token,
                    'to' => $phone,
                    'filename' => $fileName,
                    'document' => $fileUrl,
                    'caption' => ''
                ]);

            if ($response->successful()) {
                Log::info('WhatsApp document sent successfully', [
                    'phone' => $phone,
                    'filename' => $fileName,
                    'response' => $response->json()
                ]);
                return true;
            }

            Log::error('WhatsApp document send failed', [
                'phone' => $phone,
                'filename' => $fileName,
                'status' => $response->status(),
                'response_body' => $response->body()
            ]);
            return false;

        } catch (\Exception $e) {
            Log::error('WhatsApp document exception', [
                'phone' => $phone,
                'filename' => $fileName ?? $originalName,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return false;
        }
    }
}
