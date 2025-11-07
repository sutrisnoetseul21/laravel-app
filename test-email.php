<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Mail;

echo "🚀 Mengirim test email...\n\n";

try {
    Mail::raw('Test email dari Bimbel Excellent - Setup berhasil! 🎉', function($message) {
        $message->to('sutrisnoetseul@gmail.com')
                ->subject('Test Email dari Laravel Bimbel Excellent');
    });
    
    echo "✅ Email berhasil dikirim ke sutrisnoetseul@gmail.com\n";
    echo "📧 Silakan cek inbox atau folder spam Anda!\n";
    echo "⏱️  Email biasanya sampai dalam 1-5 detik.\n\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n\n";
}
