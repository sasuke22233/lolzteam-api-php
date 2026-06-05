<?php
require 'vendor/autoload.php';

use Lolzteam\Core\ApiClientFactory;
use Lolzteam\Forum\Configuration;
use Lolzteam\Forum\Api\UsersApi;

$token = 'тут токен';

$client = ApiClientFactory::create();
$config = Configuration::getDefaultConfiguration()->setAccessToken($token);
$usersApi = new UsersApi($client, $config);

try {
    $response = $usersApi->usersCurrent();
    echo "Success! Logged in as: " . $response->getUser()->getUsername() . "\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
