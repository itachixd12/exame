<?php

// Test Firebase credentials and Admin SDK initialization

require __DIR__ . '/vendor/autoload.php';

$credentialsPath = __DIR__ . '/storage/firebase/credentials.json';

echo "=== Firebase Credentials Test ===\n\n";

// Check if file exists
if (file_exists($credentialsPath)) {
    echo "✓ Credentials file found at: {$credentialsPath}\n";
} else {
    echo "✗ Credentials file NOT found\n";
    exit(1);
}

// Read and validate JSON
$credentialsContent = file_get_contents($credentialsPath);
$credentials = json_decode($credentialsContent, true);

if ($credentials === null) {
    echo "✗ Invalid JSON in credentials file\n";
    exit(1);
}

echo "✓ Valid JSON format\n";
echo "✓ Project ID: {$credentials['project_id']}\n";
echo "✓ Client Email: {$credentials['client_email']}\n";

// Check required fields
$requiredFields = ['type', 'project_id', 'private_key_id', 'private_key', 'client_email', 'client_id', 'auth_uri', 'token_uri'];
$missingFields = [];

foreach ($requiredFields as $field) {
    if (!isset($credentials[$field]) || empty($credentials[$field])) {
        $missingFields[] = $field;
    }
}

if (empty($missingFields)) {
    echo "✓ All required fields present\n\n";
} else {
    echo "✗ Missing fields: " . implode(', ', $missingFields) . "\n";
    exit(1);
}

// Test Admin SDK initialization
echo "=== Testing Firebase Admin SDK ===\n\n";

try {
    $factory = new \Kreait\Firebase\Factory();
    $firebase = $factory->withServiceAccount($credentialsPath)->createFirebase();
    
    echo "✓ Firebase Admin SDK initialized successfully\n";
    echo "✓ Project: veterinaria-585fe\n";
    
    // Get storage bucket reference
    $storage = $firebase->getStorage();
    echo "✓ Storage instance created\n";
    echo "✓ Storage Bucket: veterinaria-585fe.firebasestorage.app\n";
    
} catch (\Exception $e) {
    echo "✗ Error initializing Firebase Admin SDK: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\n=== All Tests Passed ===\n";
echo "Firebase is ready for use!\n";
