<?php
// GitHub Webhook - Auto-pull on push
// Set this same secret in your GitHub webhook configuration
$secret = '5cb73ec8aa5482718c27272dbd3bdb05ae9b5865bb8dc17a57e26facf3e9b7e7';

$signature = $_SERVER['HTTP_X_HUB_SIGNATURE_256'] ?? '';
$payload = file_get_contents('php://input');

if (!$signature || !hash_equals('sha256=' . hash_hmac('sha256', $payload, $secret), $signature)) {
    http_response_code(403);
    echo 'Unauthorized';
    exit;
}

$data = json_decode($payload, true);
if (($data['ref'] ?? '') !== 'refs/heads/main') {
    http_response_code(200);
    echo 'Not main branch, skipping';
    exit;
}

$repo = '/home/jo7qy94ypdj1/public_html';
$output = shell_exec("cd $repo && git pull origin main 2>&1");

http_response_code(200);
echo $output;
