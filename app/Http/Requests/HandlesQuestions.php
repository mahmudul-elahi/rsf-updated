<?php

namespace App\Http\Requests;

trait HandlesQuestions
{
    /**
     * @return array<string, string>
     */
    protected function questionRules(int $max): array
    {
        return [
            'faq' => "nullable|array|max:{$max}",
            'faq.*.group' => 'nullable|string|max:100',
            'faq.*.question' => 'nullable|required_with:faq.*.answer|string|max:255',
            'faq.*.answer' => 'nullable|required_with:faq.*.question|string|max:2000',
        ];
    }

    /**
     * The submitted questions without empty rows.
     *
     * @return array<int, array{question: string, answer: string, group?: string}>
     */
    public function questions(): array
    {
        /** @var array<int, array{group?: string|null, question?: string|null, answer?: string|null}> $rows */
        $rows = $this->validated('faq') ?? [];

        return collect($rows)
            ->filter(fn (array $row): bool => filled($row['question'] ?? null))
            ->map(fn (array $row): array => [
                ...(filled($row['group'] ?? null) ? ['group' => (string) $row['group']] : []),
                'question' => (string) $row['question'],
                'answer' => (string) ($row['answer'] ?? ''),
            ])
            ->values()
            ->all();
    }
}
