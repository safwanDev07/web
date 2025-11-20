<?php
// config.php - configureer hier je LMStudio/OpenAI-compatibele endpoint en API key
return [
    // Zet dit naar de LMStudio of OpenAI-compatibele URL die je gebruikt.
    // Bijvoorbeeld: 'http://127.0.0.1:8080/v1/chat/completions' of de LMStudio cloud endpoint.
    'lmstudio_api_url' => 'http://127.0.0.1:8080/v1/chat/completions',

    // Plaats hier je API key (houd dit bestand privé, voeg toe aan .gitignore)
    'api_key' => 'VUL_HIER_JE_API_KEY_IN',

    // Model en standaard parameters
    'model' => 'qwen3-4b',
    'temperature' => 0.7,
    'max_tokens' => 500,
];
