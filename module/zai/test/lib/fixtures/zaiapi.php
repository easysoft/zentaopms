<?php
/** Return controlled upstream responses and record the actual HTTP request. */
$request = array(
    'uri'           => $_SERVER['REQUEST_URI'],
    'method'        => $_SERVER['REQUEST_METHOD'],
    'authorization' => $_SERVER['HTTP_AUTHORIZATION'] ?? '',
    'contentType'   => $_SERVER['CONTENT_TYPE'] ?? '',
    'body'          => file_get_contents('php://input'),
);
file_put_contents(getenv('ZAI_TEST_REQUESTS_FILE'), json_encode($request) . "\n", FILE_APPEND | LOCK_EX);

$responseFile = getenv('ZAI_TEST_RESPONSE_FILE');
$responses = json_decode(file_get_contents($responseFile), true);
header('Content-Type: application/json');
if(!empty($responses))
{
    $response = array_shift($responses);
    file_put_contents($responseFile, json_encode($responses));
    if(!empty($response['location'])) header('Location: ' . $response['location']);
    http_response_code($response['status']);
    echo json_encode($response['data']);
}
elseif($request['uri'] === '/v1/zai/signing_secret' && $request['method'] === 'GET')
{
    echo json_encode(array('signing_secret' => 'test-signing-secret'));
}
else
{
    echo json_encode($request);
}
