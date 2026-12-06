<?php
putenv('QUEUE_CONNECTION=sync');
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Imports\UsersImport;
use App\Models\User;
use App\Models\ImportError;
use Maatwebsite\Excel\Facades\Excel;

// 1. Delete previous test data
User::whereIn('email', ['johndoe@example.com', 'janedoe@example.com'])->delete();
ImportError::truncate();

echo "Starting import test...\n";

// 2. Run Import
$batchId = 'test-batch-123';
Excel::import(new UsersImport($batchId), storage_path('app/test_import.csv'));

// 3. Verify Results
echo "Import finished.\n\n";

echo "--- Inserted Users ---\n";
$users = User::whereIn('email', ['johndoe@example.com', 'janedoe@example.com'])->get();
foreach ($users as $user) {
    echo "- Username: {$user->username}, Email: {$user->email}\n";
}
echo "Total Valid Users Inserted: " . $users->count() . "\n\n";

echo "--- Logged Errors ---\n";
$errors = ImportError::all();
foreach ($errors as $err) {
    echo "- Error: {$err->error_message} | Row Data: " . json_encode($err->row_data) . "\n";
}
echo "Total Errors Logged: " . $errors->count() . "\n";
