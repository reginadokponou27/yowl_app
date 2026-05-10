<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ProfanityCheck implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Load forbidden words from configuration
        $forbiddenWords = config('profanity.forbidden_words', []);
        $caseSensitive = config('profanity.case_sensitive', false);
        $wholeWordsOnly = config('profanity.whole_words_only', false);

        if (empty($forbiddenWords)) {
            return; // No words to check
        }

        // Prepare the content for checking
        $content = $caseSensitive ? $value : strtolower($value);

        foreach ($forbiddenWords as $word) {
            $searchWord = $caseSensitive ? $word : strtolower($word);

            if ($wholeWordsOnly) {
                // Use word boundaries to match whole words only
                $pattern = '/\b' . preg_quote($searchWord, '/') . '\b/';
                if (preg_match($pattern, $content)) {
                    $fail('The content contains inappropriate words and cannot be published.');
                    return;
                }
            } else {
                // Simple substring search
                if (str_contains($content, $searchWord)) {
                    $fail('The content contains inappropriate words and cannot be published.');
                    return;
                }
            }
        }
    }
}
