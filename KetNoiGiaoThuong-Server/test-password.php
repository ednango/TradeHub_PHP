<?php
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$user = User::where('email', 'admin@tradehub.com')->first();

if (!$user) {
    echo "❌ User not found!\n";
    exit(1);
}

echo "Testing passwords for: {$user->email}\n";
echo "Role: {$user->role}\n\n";

$passwords = ['admin123', 'password123', 'Admin123'];

foreach ($passwords as $password) {
    $result = Hash::check($password, $user->password_hash);
    echo ($result ? '✅' : '❌') . " Password '{$password}': " . ($result ? 'CORRECT' : 'WRONG') . "\n";
}
