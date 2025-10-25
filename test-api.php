<?php

// Simple test script to verify NewsAPI integration
require_once 'vendor/autoload.php';

// Load environment variables
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

$apiKey = $_ENV['NEWSAPI_KEY'] ?? null;

if (!$apiKey) {
    echo "❌ NEWSAPI_KEY not found in .env file\n";
    echo "Please add the following to your .env file:\n";
    echo "NEWSAPI_KEY=a7b8f647f45343c5b64a4b820f2f498e\n";
    exit(1);
}

echo "✅ API Key found: " . substr($apiKey, 0, 8) . "...\n";

// Test API call
$url = "https://newsapi.org/v2/everything?apiKey={$apiKey}&q=technology&pageSize=1";

$context = stream_context_create([
    'http' => [
        'timeout' => 30,
        'header' => "User-Agent: NewsAggregator/1.0\r\n"
    ]
]);

$response = file_get_contents($url, false, $context);

if ($response === false) {
    echo "❌ Failed to fetch from NewsAPI\n";
    exit(1);
}

$data = json_decode($response, true);

if (isset($data['status']) && $data['status'] === 'ok') {
    echo "✅ NewsAPI connection successful!\n";
    echo "📰 Found " . ($data['totalResults'] ?? 0) . " articles\n";
    if (isset($data['articles'][0])) {
        echo "📄 Sample article: " . $data['articles'][0]['title'] . "\n";
    }
} else {
    echo "❌ NewsAPI error: " . ($data['message'] ?? 'Unknown error') . "\n";
    echo "Response: " . $response . "\n";
}
