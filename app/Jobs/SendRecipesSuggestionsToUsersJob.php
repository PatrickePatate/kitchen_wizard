<?php

namespace App\Jobs;

use App\Mail\RecipesSuggestionsMail;
use App\Models\RecipeDailySelection;
use App\Models\User;
use App\Notifications\MealSuggestionDiscordNotification;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
use NotificationChannels\Telegram\TelegramMessage;

class SendRecipesSuggestionsToUsersJob implements ShouldQueue
{
    use Queueable;


    public function handle(): void
    {
        User::all()->each(function (User $user) {
            try{
                $selection = RecipeDailySelection::forUser($user)?->preload();
                if ($selection === null) {
                    return;
                }

                $starter = $selection->starter();
                $main = $selection->main();
                $dessert = $selection->dessert();

                if ($starter === null && $main === null && $dessert === null) {
                    return;
                }

                // Each channel is isolated: one failing must not block the others
                if($user->isTelegramAccountSetup()) {
                    rescue(function () use ($user, $starter, $main, $dessert) {
                        $suggestion = TelegramMessage::create()
                            ->to($user->telegram_chat_id);

                        foreach (trans('telegram.suggestions', [
                            'name'=> $user->name,
                            'starter' => $starter?->title ?? '—',
                            'main' => $main?->title ?? '—',
                            'dessert' => $dessert?->title ?? '—',
                        ]) as $line) {
                            $suggestion->line($line);
                        }

                        $suggestion->button(__('Voir les recettes'), route('home'));
                        if ($main) {
                            $suggestion->button(__('Voir le plat'), route('recipe', $main));
                        }
                        if ($starter) {
                            $suggestion->button(__("Voir l'entrée"), route('recipe', $starter));
                        }
                        if ($dessert) {
                            $suggestion->button(__('Voir le dessert'), route('recipe', $dessert));
                        }
                        $suggestion->send();
                    });
                }
                if($user->isEmailNotificationsActive()) {
                    rescue(fn () => Mail::to($user)->send(new RecipesSuggestionsMail($user)));
                }
                if($user->isDiscordAccountSetup()) {
                    rescue(fn () => $user->notify(new MealSuggestionDiscordNotification($main, $starter, $dessert)));
                }

            } catch(\Exception $e) {
                report($e);
            }

        });
    }
}
