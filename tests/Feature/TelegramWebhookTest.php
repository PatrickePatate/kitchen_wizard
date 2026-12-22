<?php

namespace Tests\Feature;

use Tests\TestCase;

class TelegramWebhookTest extends TestCase
{
    public function test_webhook_rejects_requests_without_secret(): void
    {
        config(['services.telegram-bot-api.webhook_secret' => 'secret']);

        $this->postJson(route('webhook.telegram'), ['update_id' => 1])->assertForbidden();
    }

    public function test_webhook_rejects_requests_with_wrong_secret(): void
    {
        config(['services.telegram-bot-api.webhook_secret' => 'secret']);

        $this->postJson(route('webhook.telegram'), ['update_id' => 1], ['X-Telegram-Bot-Api-Secret-Token' => 'nope'])
            ->assertForbidden();
    }

    public function test_webhook_is_disabled_when_no_secret_is_configured(): void
    {
        config(['services.telegram-bot-api.webhook_secret' => null]);

        $this->postJson(route('webhook.telegram'), ['update_id' => 1], ['X-Telegram-Bot-Api-Secret-Token' => ''])
            ->assertForbidden();
    }

    public function test_webhook_accepts_requests_with_valid_secret(): void
    {
        config(['services.telegram-bot-api.webhook_secret' => 'secret']);

        $this->postJson(route('webhook.telegram'), ['update_id' => 1], ['X-Telegram-Bot-Api-Secret-Token' => 'secret'])
            ->assertSuccessful();
    }
}
