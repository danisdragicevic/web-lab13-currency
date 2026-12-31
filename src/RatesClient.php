<?php
namespace App;

class RatesClient
{
    public function get(): array
    {
        $body = @file_get_contents('https://api.frankfurter.dev/v1/latest?base=EUR');
        $data = json_decode((string) $body, true);
        if (!is_array($data)) {
            throw new \RuntimeException('The currency API cannot be reached.');
        }
        return $data;
    }
}
