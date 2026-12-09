<?php
// Mailer: sends plain-text emails with PHP's mail() (goes through msmtp to Mailpit).

class Mailer
{
    // Send an email, returns true if it was handed to the mail server
    public static function send($to, $subject, $body)
    {
        // GETENV(): READS A VALUE FROM THE ENVIRONMENT (OUR .ENV FILE)
        // "\r\n": LINE BREAK BETWEEN TWO EMAIL HEADERS
        $headers = 'From: ' . getenv('MAIL_FROM') . "\r\n"
                 . "Content-Type: text/plain; charset=UTF-8";

        // MAIL(): PHP FUNCTION THAT SENDS AN EMAIL (TO, SUBJECT, TEXT, HEADERS)
        return mail($to, $subject, $body, $headers);
    }
}
