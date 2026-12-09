<?php
// View: shows a page inside the common layout (header + footer).

class View
{
    // $view = file in app/Views without ".php" (e.g. 'gallery/index')
    // $data = variables for the page (e.g. ['title' => 'Gallery'])
    public static function render($view, $data = [])
    {
        // EXTRACT(): TURNS ['TITLE' => 'GALLERY'] INTO THE VARIABLE $TITLE
        extract($data);

        // Run the page and keep its HTML in $content
        // OB_START(): STARTS "OUTPUT BUFFERING": WHAT IS PRINTED IS KEPT, NOT SENT
        ob_start();
        require APP . "/Views/$view.php";
        // OB_GET_CLEAN(): GIVES BACK THE KEPT TEXT AND STOPS BUFFERING
        $content = ob_get_clean();

        // Show the layout, which prints $content in the middle
        require APP . '/Views/layout.php';
    }
}
