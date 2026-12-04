<?php

use GuzzleHttp\Client;

require 'vendor/autoload.php';
$token = trim(getenv('MAILTRAP_API_TOKEN') ?: '');
if (! $token) {
    foreach (file('.env', FILE_IGNORE_NEW_LINES) as $line) {
        if (str_starts_with($line, 'MAILTRAP_API_TOKEN=')) {
            $token = trim(substr($line, strlen('MAILTRAP_API_TOKEN=')));
        }
    }
}
$client = new Client([
    'headers' => ['Api-Token' => $token, 'Accept' => 'application/json'],
]);
$res = $client->get('https://mailtrap.io/api/accounts');
$accounts = json_decode((string) $res->getBody(), true);
foreach ($accounts as $acc) {
    echo 'account id: ', $acc['id'], ' name: ', $acc['name'], PHP_EOL;
    try {
        $users = json_decode((string) $client->get("https://mailtrap.io/api/accounts/{$acc['id']}/users")->getBody(), true);
        echo '  users: ', json_encode($users), PHP_EOL;
    } catch (Throwable $e) {
        echo '  users lookup failed: ', $e->getMessage(), PHP_EOL;
    }
    try {
        $domains = json_decode((string) $client->get("https://mailtrap.io/api/accounts/{$acc['id']}/domains")->getBody(), true);
        foreach ($domains as $d) {
            echo '  domain: ', json_encode($d), PHP_EOL;
        }
    } catch (Throwable $e) {
        echo '  domains lookup failed: ', $e->getMessage(), PHP_EOL;
    }
}
