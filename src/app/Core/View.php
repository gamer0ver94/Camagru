<?php

class View
{
    public static function render(string $view, array $data = [])
    {
        require APP . '/Views/layout/header.php';
        require APP . "/Views/$view.php";
        require APP . '/Views/layout/footer.php';
    }
}
