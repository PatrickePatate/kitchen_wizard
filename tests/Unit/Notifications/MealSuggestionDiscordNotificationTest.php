<?php

namespace Tests\Unit\Notifications;

use App\Models\Recipe;
use App\Models\User;
use App\Notifications\MealSuggestionDiscordNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MealSuggestionDiscordNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_skips_missing_recipes(): void
    {
        $main = Recipe::factory()->create(['title' => 'Gratin']);

        $message = (new MealSuggestionDiscordNotification($main, null, null))
            ->toDiscord(User::factory()->make());

        $this->assertStringContainsString('Gratin', $message->body);
        $this->assertStringNotContainsString('En entrée', $message->body);
        $this->assertStringNotContainsString('En dessert', $message->body);
    }
}
