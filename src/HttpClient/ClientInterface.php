<?php

namespace NewTik\SmartAccounts\HttpClient;

interface ClientInterface {
    
    public function request($method, $url, $headers, $data);
}
