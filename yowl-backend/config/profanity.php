<?php

return [
    'forbidden_words' => [
        // French profanity and inappropriate words
        'merde',
        'putain',
        'connard',
        'connasse',
        'salaud',
        'salope',
        'enculé',
        'bâtard',
        'crétin',
        'imbécile',

        // English profanity
        'fuck',
        'shit',
        'bitch',
        'asshole',
        'damn',
        'bastard',
        'idiot',
        'stupid',

        // Hate speech and discriminatory terms
        'nazi',
        'fasciste',
        'raciste',
        'terroriste',
        'pédophile',

        // Variants and common misspellings
        'f*ck',
        'sh*t',
        'b*tch',
        'm3rd3',
        'put41n',

        // Additional inappropriate content
        'violence',
        'suicide',
        'drogue',
        'drogues',
        'dealer',
        'arnaque',
        'fraude',
        'scam',
        'spam',
        'phishing',
    ],

    // Configuration options
    'case_sensitive' => false,
    'whole_words_only' => false,
    'replacement_char' => '*',
];
