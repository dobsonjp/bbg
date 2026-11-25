<?php

declare(strict_types=1);

const COUNTER_DIRECTORY = '/tmp/mock-provider-counters';

function respondJson(int $status, array $body, array $headers = []): never
{
    http_response_code($status);
    header('Content-Type: application/json');

    foreach ($headers as $name => $value) {
        header(sprintf('%s: %s', $name, $value));
    }

    echo json_encode($body, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

    exit;
}

function requestPath(): string
{
    return parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
}

function nextRequestNumber(string $key): int
{
    if (!is_dir(COUNTER_DIRECTORY)) {
        mkdir(COUNTER_DIRECTORY, 0777, true);
    }

    $handle = fopen(sprintf('%s/%s', COUNTER_DIRECTORY, $key), 'c+');
    flock($handle, LOCK_EX);
    $count = (int) stream_get_contents($handle) + 1;
    ftruncate($handle, 0);
    rewind($handle);
    fwrite($handle, (string) $count);
    flock($handle, LOCK_UN);
    fclose($handle);

    return $count;
}

function resetCountersIfRequested(): void
{
    if (requestPath() !== '/__reset') {
        return;
    }

    foreach (glob(sprintf('%s/*', COUNTER_DIRECTORY)) ?: [] as $file) {
        unlink($file);
    }

    respondJson(200, ['reset' => true]);
}
