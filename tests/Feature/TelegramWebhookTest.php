<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use NotificationChannels\Telegram\Telegram;
use Tests\TestCase;

class TelegramWebhookTest extends TestCase
{
    use RefreshDatabase;

    public function test_linking_a_new_chat_requires_a_new_validation(): void
    {
        Mail::fake();
        app()->setLocale('fr');
        config(['services.telegram-bot-api.webhook_secret' => 'secret']);
        $this->mock(Telegram::class)->shouldReceive('sendMessage')->once();
        $user = User::factory()->create(['telegram_chat_id' => '111', 'telegram_validated' => true]);

        $this->postJson(route('webhook.telegram'), [
            'update_id' => 1,
            'message' => ['chat' => ['id' => 999], 'text' => '/link '.$user->email],
        ], ['X-Telegram-Bot-Api-Secret-Token' => 'secret'])->assertSuccessful();

        $this->assertFalse($user->refresh()->isTelegramAccountSetup());
    }

    public function test_setup_command_reports_a_refused_webhook(): void
    {
        config(['services.telegram-bot-api.token' => 'token', 'services.telegram-bot-api.webhook_secret' => 'bad secret']);
        Http::fake([
            '*/setWebhook' => Http::response(['ok' => false, 'description' => 'invalid secret'], 400),
            '*' => Http::response(['ok' => true]),
        ]);

        $this->artisan('telegram:setup')
            ->expectsOutput('invalid secret')
            ->doesntExpectOutput('Telegram webhooks and commands set up successfully!');
    }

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

    public function test_code_command_without_a_code_replies_with_help(): void
    {
        app()->setLocale('fr');
        config(['services.telegram-bot-api.webhook_secret' => 'secret']);
        $this->mock(Telegram::class)->shouldReceive('sendMessage')->once()
            ->withArgs(fn (array $params) => str_contains($params['text'], '/code 123456'));

        $this->postJson(route('webhook.telegram'), [
            'update_id' => 1,
            'message' => ['chat' => ['id' => 999], 'text' => '/code'],
        ], ['X-Telegram-Bot-Api-Secret-Token' => 'secret'])->assertSuccessful();
    }
}
