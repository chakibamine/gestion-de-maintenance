<?php

require_once 'vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

$app = require_once 'bootstrap/app.php';

$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Database State Check ===\n\n";

// Check users
echo "Users:\n";
$users = \App\Models\User::all();
foreach ($users as $user) {
    echo "- ID: {$user->id}, Name: {$user->name}, Email: {$user->email}\n";
}
echo "\n";

// Check auto ecoles
echo "Auto Ecoles:\n";
$autoEcoles = \App\Models\AutoEcole::all();
foreach ($autoEcoles as $ae) {
    echo "- ID: {$ae->id}, Name: {$ae->nom}\n";
}
echo "\n";

// Check auto ecole user relationships
echo "Auto Ecole User Relationships:\n";
$relationships = \DB::table('auto_ecole_user')->get();
foreach ($relationships as $rel) {
    echo "- User ID: {$rel->user_id}, Auto Ecole ID: {$rel->auto_ecole_id}, Role: {$rel->role}\n";
}
echo "\n";

// Check remainders
echo "Remainders:\n";
$remainders = \App\Models\Remainder::all();
foreach ($remainders as $rem) {
    echo "- ID: {$rem->id}, Name: {$rem->name}, Auto Ecole ID: {$rem->auto_ecole_id}\n";
}
echo "\n";

echo "=== End of Database State Check ===\n";
