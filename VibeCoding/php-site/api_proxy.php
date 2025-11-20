<?php
// api_proxy.php - eenvoudige proxy naar LMStudio/OpenAI-compatibele API
// Veiligheidsopmerking: bewaar je API-key in config.php en deel deze niet.

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Only POST allowed']);
    exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!is_array($data) || empty($data['message'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing message in request']);
    exit;
}

$config = require __DIR__ . '/config.php';

$userMessage = trim($data['message']);

// Bepaal system prompt volgens de gebruikerswens (Nederlands, kort, duidelijke taal)
$systemPrompt = "Je bent een behulpzame Nederlandse assistent. Antwoord altijd in het Nederlands tenzij anders gevraagd. Maak antwoorden kort, duidelijk en in begrijpelijke taal. Geef stap-voor-stap uitleg als de gebruiker daarom vraagt. Als de gebruiker om code vraagt, geef volledige codeblokken. Gebruik geen onnodige technische termen.\n";

$payload = [
    'model' => $config['model'],
    'messages' => [
        ['role' => 'system', 'content' => $systemPrompt],
        ['role' => 'user', 'content' => $userMessage]
    ],
    'temperature' => (float)$config['temperature'],
    'max_tokens' => (int)$config['max_tokens'],
];

$ch = curl_init($config['lmstudio_api_url']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer ' . $config['api_key'],
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

// Optioneel: timeouts
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);

$response = curl_exec($ch);
$err = curl_error($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($response === false) {
    http_response_code(500);
    echo json_encode(['error' => 'cURL error: ' . $err]);
    exit;
}

// Stuur de API-respons door. We proberen de assistant-tekst te extraheren voor eenvoud.
$respJson = json_decode($response, true);

$assistantText = null;
// Ondersteun enkele bekende response-structuren
if (isset($respJson['choices']) && is_array($respJson['choices']) && isset($respJson['choices'][0]['message']['content'])) {
    $assistantText = $respJson['choices'][0]['message']['content'];
} elseif (isset($respJson['result']) && is_string($respJson['result'])) {
    $assistantText = $respJson['result'];
}

// Fallback: return volledige respons
if ($assistantText === null) {
    echo $response;
    exit;
}

echo json_encode(['assistant' => $assistantText, 'raw' => $respJson]);

