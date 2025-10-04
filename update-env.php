<?php

$envFile = __DIR__ . '/.env';
$envContent = file_get_contents($envFile);

// Update session driver to file
$envContent = preg_replace('/SESSION_DRIVER=.*/', 'SESSION_DRIVER=file', $envContent);

// Update database connection to sqlite
$envContent = preg_replace('/DB_CONNECTION=.*/', 'DB_CONNECTION=sqlite', $envContent);

// Write the updated content back to the .env file
file_put_contents($envFile, $envContent);

echo "Environment file updated successfully.\n";





