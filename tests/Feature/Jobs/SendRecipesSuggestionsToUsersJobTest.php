<?php

namespace Tests\Feature\Jobs;

use App\Jobs\SendRecipesSuggestionsToUsersJob;
use App\Mail\RecipesSuggestionsMail;
use App\MealTypeEnum;
use App\Models\Recipe;
use App\Models\RecipeDailySelection;
use App\Models\User;
use App\Notifications\MealSuggestionDiscordNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use NotificationChannels\Telegram\Telegram;
use Tests\TestCase;

class SendRecipesSuggestionsToUsersJobTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_telegram_failure_does_not_block_the_other_channels(): void
    {
        Mail::fake();
        Notification::fake();
        app()->setLocale('fr');
        $this->mock(Telegram::class)->shouldReceive('sendMessage')->once()->andThrow(new \Exception('bot blocked'));

        $user = User::factory()->create([
            'telegram_chat_id' => '1',
            'telegram_validated' => true,
            'is_email_notifications_active' => true,
            'discord_private_channel_id' => '2',
        ]);
        $main = Recipe::factory()->create(['meal_type' => MealTypeEnum::MAIN_COURSE]);
        RecipeDailySelection::factory()->create([
            'user_id' => $user->id,
            'recipes_selection' => ['starter' => null, 'main' => $main->id, 'dessert' => null],
        ]);

        (new SendRecipesSuggestionsToUsersJob)->handle();

        Mail::assertSent(RecipesSuggestionsMail::class);
        Notification::assertSentTo($user, MealSuggestionDiscordNotification::class);
    }
}
