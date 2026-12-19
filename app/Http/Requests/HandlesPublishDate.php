<?php

namespace App\Http\Requests;

use Carbon\CarbonInterface;

trait HandlesPublishDate
{
    /**
     * @return array<string, string>
     */
    protected function publishRules(): array
    {
        return [
            'is_draft' => 'nullable|boolean',
            'published_at' => 'nullable|date',
        ];
    }

    /**
     * When the article goes live: null keeps it as a draft, and a future day schedules it.
     * An empty date publishes now, and the same day as before keeps the original time.
     */
    public function publishedAt(?CarbonInterface $current = null): ?CarbonInterface
    {
        if ($this->boolean('is_draft')) {
            return null;
        }

        $chosenDay = $this->date('published_at');

        if ($chosenDay === null) {
            return $current ?? now();
        }

        return $current?->isSameDay($chosenDay) ? $current : $chosenDay->startOfDay();
    }
}
