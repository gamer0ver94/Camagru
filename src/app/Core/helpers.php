<?php
// Small global helpers, usable everywhere (mostly in views).

// Escape text before printing it in HTML (protects against XSS)
function e($text)
{
    // HTMLSPECIALCHARS(): TURNS < > & " ' INTO SAFE HTML CODES (&lt; &gt; ...)
    // (STRING): TURNS THE VALUE INTO TEXT (NUMBERS, NULL...)
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

// Send the browser to another page and stop
function redirect($url)
{
    // HEADER(): SENDS AN HTTP HEADER ; "LOCATION" TELLS THE BROWSER TO GO TO ANOTHER URL
    header('Location: ' . $url);
    // EXIT: STOPS THE SCRIPT HERE
    exit;
}

// Pages for logged-in users only: others are sent to the login page
function requireLogin()
{
    if (!Session::isLoggedIn()) {
        Session::flash('error', 'Please log in to see this page.');
        redirect('/login');
    }
}

// Pages for visitors only (login, register...): logged-in users go home
function requireGuest()
{
    if (Session::isLoggedIn()) {
        redirect('/');
    }
}
