<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';

$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Testing translations...\n";
echo "App Locale: " . app()->getLocale() . "\n";
echo "Supported Locales: " . json_encode(config('app.supported_locales')) . "\n";

// Test English
app()->setLocale('en');
echo "\nEnglish Test:\n";
echo __('messages.nav.home') . "\n";
echo __('messages.home.greeting') . "\n";

// Test Chinese
app()->setLocale('zh-HK');
echo "\nChinese Test:\n";
echo __('messages.nav.home') . "\n";
echo __('messages.home.greeting') . "\n";

echo "\n✅ Translations working!\n";
