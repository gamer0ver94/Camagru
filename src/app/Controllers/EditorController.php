<?php

class EditorController
{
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
