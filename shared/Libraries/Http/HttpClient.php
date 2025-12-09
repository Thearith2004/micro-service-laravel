<?php

namespace Shared\Libraries\Http;


use GuzzleHttp\Client;


class HttpClient
{
    protected $client;
    public function __construct()
    {
        $this->client = new Client(['http_errors' => false]);
    }


    public function forward($url, $method = 'GET', $body = [], $headers = [])
    {
        $options = [];
        if (!empty($body)) $options['json'] = $body;
        if (!empty($headers)) $options['headers'] = $headers;
        return $this->client->request($method, $url, $options);
    }
}
