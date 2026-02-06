<?php

$username = isset($_GET['username']) ? $_GET['username'] : null;

if (!$username) {
    echo json_encode(['error' => 'No username provided']);
    exit;
}

$client = new SoapClient(null, [
    'uri' => 'urn:UserService',
    'location' => 'http://localhost/phpAPIs/soap/soap_server.php',
    'trace' => 1,
]);

try {
    $user = $client->__soapCall('getUserByUsername', [$username]);

    if ($user) {
        echo json_encode($user);
    } else {
        echo json_encode(['error' => 'User not found']);
    }
} catch (SoapFault $e) {
    echo json_encode(['error' => 'SOAP Error: ' . $e->getMessage()]);
}

