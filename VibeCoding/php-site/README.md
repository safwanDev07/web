# PHP Chatbot met LMStudio (qwen3-4b)

Korte uitleg en setup:

1. Plaats je LMStudio/OpenAI-compatibele API endpoint en API key in `config.php`.
   - `lmstudio_api_url`: voorbeeld `http://127.0.0.1:8080/v1/chat/completions` of je cloud endpoint.
   - `api_key`: je API key. Houd deze privé.
2. Start MAMP en zorg dat de map `php-site` wordt geserveerd.
3. Open in je browser: `http://localhost/php-site/` (pas pad aan naar jouw MAMP-configuratie).

Belangrijk:
- De proxy `api_proxy.php` zorgt dat je API-key niet in de browser verschijnt.
- Standaardmodel: `qwen3-4b`, temperature 0.7, max_tokens 500.

Aanpassen:
- Wil je andere standaardwaarden, wijzig `config.php`.

Veiligheid:
- Voeg `config.php` niet toe aan versiebeheer. Het bestand staat al in `.gitignore` als je dat hebt toegevoegd.

Als je wilt, kan ik ook automatisch de echte W3.CSS via CDN toevoegen of `git init` en een eerste commit voor je uitvoeren.
