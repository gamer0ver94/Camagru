<?php

class Mailer
{
    public static function send(string $to, string $subject, string $body)
    {
        $headers = 'From: ' . getenv('MAIL_FROM') . "\r\n"
                 . "Content-Type: text/plain; charset=UTF-8";

        return mail($to, $subject, $body, $headers);
    }
}
