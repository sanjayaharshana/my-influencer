<?php

return [
    'name' => 'Message',

    /** Quick-start lines shown to customers above the chat field (before they send). */
    'customer_chat_suggestions' => [
        'Hi! I need to create a promotion campaign video. Are you available for a collaboration?',
        'Hello! We\'re planning a brand campaign and would love to discuss rates and deliverables.',
        'Hi there — interested in sponsored content for our product launch. Can we chat?',
        'Hello! Looking for an influencer for a social media promotion. Do you have availability?',
    ],

    /** Preset packages shown in the Quotation modal (Send My Packages tab). */
    'influencer_packages' => [
        [
            'name' => 'Starter Package',
            'description' => '1 feed post + 2 stories on one platform.',
            'price' => 'LKR 25,000',
        ],
        [
            'name' => 'Growth Package',
            'description' => '2 reels + 3 stories + link in bio for 7 days.',
            'price' => 'LKR 45,000',
        ],
        [
            'name' => 'Premium Campaign',
            'description' => 'Multi-platform bundle with usage rights for 30 days.',
            'price' => 'LKR 85,000',
        ],
    ],

    /** Platforms available on the Custom Quotation form. */
    'quotation_platforms' => [
        'facebook' => ['label' => 'Facebook', 'icon' => 'fa-brands fa-facebook-f'],
        'instagram' => ['label' => 'Instagram', 'icon' => 'fa-brands fa-instagram'],
        'tiktok' => ['label' => 'TikTok', 'icon' => 'fa-brands fa-tiktok'],
        'youtube' => ['label' => 'YouTube', 'icon' => 'fa-brands fa-youtube'],
        'twitter' => ['label' => 'X (Twitter)', 'icon' => 'fa-brands fa-x-twitter'],
        'linkedin' => ['label' => 'LinkedIn', 'icon' => 'fa-brands fa-linkedin-in'],
    ],

    'influencer_agreement_path' => 'agreements/influencer-profile.txt',

    'max_voice_seconds' => 120,

    'max_voice_upload_kb' => 5120,
];
