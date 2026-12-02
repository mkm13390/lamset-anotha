<?php
return [
    'api_key' => env('OPENAI_API_KEY'),
    'model' => env('SHOPPING_ASSISTANT_MODEL', 'gpt-4.1-mini'),
    'daily_request_limit' => (int) env('SHOPPING_ASSISTANT_DAILY_LIMIT', 300),
    'timeout' => 20,
];
