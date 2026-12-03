<?php
// Reads Mollie's Postman collection (APIKey authentication) and writes the copy the SDK is generated from:
// the collection named "Mollie API", and the saved answer of "List subscription" (a single subscription in the
// published collection) as the HAL list the live API answers, holding that subscription.
[$_, $in, $out] = $argv;
$c = json_decode(file_get_contents($in), true, flags: JSON_THROW_ON_ERROR);
$c['info']['name'] = 'Mollie API';
$fix = function (array &$items) use (&$fix): void {
    foreach ($items as &$item) {
        if (isset($item['item'])) { $fix($item['item']); continue; }
        if ($item['name'] !== 'List subscription') { continue; }
        foreach ($item['response'] as &$response) {
            $one = json_decode($response['body'], true, flags: JSON_THROW_ON_ERROR);
            $self = 'https://api.mollie.com/v2/customers/' . $one['customerId'] . '/subscriptions';
            $response['body'] = json_encode(['count' => 1, '_embedded' => ['subscriptions' => [$one]], '_links' => [
                'documentation' => ['href' => 'https://docs.mollie.com/reference/v2/subscriptions-api/list-subscriptions', 'type' => 'text/html'],
                'self' => ['href' => $self . '?limit=50', 'type' => 'application/hal+json'],
                'previous' => null, 'next' => null,
            ]], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        }
    }
};
$fix($c['item']);
file_put_contents($out, json_encode($c, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
