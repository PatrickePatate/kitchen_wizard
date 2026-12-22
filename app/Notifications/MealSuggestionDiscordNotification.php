<?php

namespace App\Notifications;

use App\Models\Recipe;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use NotificationChannels\Discord\DiscordChannel;
use NotificationChannels\Discord\DiscordMessage;

class MealSuggestionDiscordNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public ?Recipe $main, public ?Recipe $starter, public ?Recipe $dessert)
    {
        //
    }

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return [DiscordChannel::class];
    }

    public function toDiscord(object $notifiable): DiscordMessage
    {
        $lines = [__("Hey ! J'ai une suggestion de recette pour toi !")];

        foreach ([
            [__('🥗 *En entrée :*'), $this->starter],
            [__('🍽️ *En plat :*'), $this->main],
            [__('🍰 *En dessert :*'), $this->dessert],
        ] as [$label, $recipe]) {
            if ($recipe === null) {
                continue;
            }

            array_push($lines, '', $label.' **'.$recipe->title.'**', $recipe->url);
        }

        return DiscordMessage::create(implode("\n", $lines));
    }
}
