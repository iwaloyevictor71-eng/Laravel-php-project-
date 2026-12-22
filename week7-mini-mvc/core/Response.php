<?php

namespace Core;

class Response
{
    public function send(string $content): void
    {
        echo $content;
    }

    public function setStatusCode(int $code): void
    {
        http_response_code($code);
    }
}
