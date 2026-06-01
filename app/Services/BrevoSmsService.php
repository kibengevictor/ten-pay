<?php

namespace App\Services;

use App\Models\SmsMessage;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Throwable;

class BrevoSmsService
{
    public function send(User $recipient, string $content, string $tag = 'notification'): ?SmsMessage
    {
        if (blank($recipient->phone) || ! Schema::hasTable('sms_messages')) {
            return null;
        }

        $message = SmsMessage::query()->create([
            'user_id' => $recipient->id,
            'recipient' => $this->normalizePhoneNumber($recipient->phone),
            'tag' => $tag,
            'content' => $content,
            'provider' => 'brevo',
        ]);

        if (blank(config('services.brevo.api_key'))) {
            $message->update([
                'status' => 'skipped',
                'error_message' => 'BREVO_API_KEY is not configured.',
            ]);

            return $message;
        }

        try {
            $response = Http::acceptJson()
                ->withHeaders(['api-key' => config('services.brevo.api_key')])
                ->post(rtrim((string) config('services.brevo.base_url'), '/').'/v3/transactionalSMS/send', [
                    'sender' => config('services.brevo.sms_sender'),
                    'recipient' => $message->recipient,
                    'content' => $content,
                    'type' => 'transactional',
                    'tag' => $tag,
                ]);

            if (! $response->successful()) {
                $message->update([
                    'status' => 'failed',
                    'error_message' => $response->body(),
                ]);

                return $message;
            }

            $message->update([
                'provider_message_id' => (string) $response->json('messageId'),
                'status' => 'sent',
                'sent_at' => now(),
            ]);
        } catch (Throwable $exception) {
            report($exception);

            $message->update([
                'status' => 'failed',
                'error_message' => $exception->getMessage(),
            ]);
        }

        return $message;
    }

    private function normalizePhoneNumber(string $phone): string
    {
        return preg_replace('/\D+/', '', $phone) ?? $phone;
    }
}
