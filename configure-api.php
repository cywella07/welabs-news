<?php

echo "🔧 News Aggregator API Configuration\n";
echo "=====================================\n\n";

$envFile = '.env';
$apiKey = 'a7b8f647f45343c5b64a4b820f2f498e';

// Check if .env file exists
if (!file_exists($envFile)) {
    echo "❌ .env file not found. Please create it first.\n";
    echo "You can copy from .env.example:\n";
    echo "cp .env.example .env\n";
    exit(1);
}

// Read current .env content
$envContent = file_get_contents($envFile);

// Check if NEWSAPI_KEY already exists
if (strpos($envContent, 'NEWSAPI_KEY') !== false) {
    echo "✅ NEWSAPI_KEY already configured in .env file\n";

    // Extract current key
    preg_match('/NEWSAPI_KEY=(.+)/', $envContent, $matches);
    if (isset($matches[1])) {
        $currentKey = trim($matches[1]);
        echo "Current key: " . substr($currentKey, 0, 8) . "...\n";

        if ($currentKey === $apiKey) {
            echo "✅ API key is already set correctly!\n";
        } else {
            echo "⚠️  Different API key found. Updating...\n";
            $envContent = preg_replace('/NEWSAPI_KEY=.+/', "NEWSAPI_KEY={$apiKey}", $envContent);
            file_put_contents($envFile, $envContent);
            echo "✅ API key updated!\n";
        }
    }
} else {
    echo "📝 Adding NEWSAPI_KEY to .env file...\n";

    // Add the API key configuration
    $envContent .= "\n# NewsAPI Configuration\n";
    $envContent .= "NEWSAPI_KEY={$apiKey}\n";
    $envContent .= "NEWSAPI_BASE_URL=https://newsapi.org/v2\n";

    file_put_contents($envFile, $envContent);
    echo "✅ API key added to .env file!\n";
}

echo "\n🎯 Next Steps:\n";
echo "1. Test the API connection: php test-api.php\n";
echo "2. Fetch some articles: php artisan news:fetch --limit=5\n";
echo "3. Start the server: php artisan serve\n";
echo "4. Visit: http://localhost:8000\n\n";

echo "🚀 Your News Aggregator is ready to go!\n";
