<?php
// Editor page: webcam, overlays, and the user's own pictures.

class EditorController
{
    // GET /editor : only for logged-in users
    public function index()
    {
        requireLogin();

        View::render('editor/index', [
            'title'    => 'Editor',
            'overlays' => Image::overlays(),
            'images'   => Image::findByUser(Session::userId()),
        ]);
    }
}
