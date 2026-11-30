<?php
if (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) === '/health') {
    echo 'ok';
    return;
}
echo '<h1>cloudploy-matrix-php</h1><p>PHP ' . PHP_VERSION . '</p>';
