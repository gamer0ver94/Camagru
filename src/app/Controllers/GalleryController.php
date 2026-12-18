<?php

class GalleryController
{
    const PER_PAGE = 6;

    public function index()
    {
        $count = Image::countAll();
        $pages = (int) ($count / self::PER_PAGE);
        if ($count % self::PER_PAGE > 0) {
            $pages = $pages + 1;
        }
        if ($pages < 1) {
            $pages = 1;
        }

        $page = (int) input($_GET, 'page');
        if ($page < 1) {
            $page = 1;
        }
        if ($page > $pages) {
            $page = $pages;
        }

        $images = Image::page(self::PER_PAGE, ($page - 1) * self::PER_PAGE, Session::userId() ?? 0);

        foreach ($images as $i => $image) {
            $images[$i]['comments'] = Comment::findByImage($image['id']);
        }

        View::render('gallery/index', [
            'title'  => 'Gallery',
            'images' => $images,
            'page'   => $page,
            'pages'  => $pages,
        ]);
    }

    public function like()
    {
        requireLogin();
        $image = $this->findImage();

        Like::toggle(Session::userId(), $image['id']);
        $this->back($image['id']);
    }

    public function comment()
    {
        requireLogin();
        $image = $this->findImage();

        $body = trim(input($_POST, 'body'));

        if (!preg_match('/\A[^\x00]{1,' . Comment::MAX_LENGTH . '}\z/u', $body)) {
            Session::flash('error', 'A comment must be between 1 and ' . Comment::MAX_LENGTH . ' characters.');
            $this->back($image['id']);
        }

        Comment::create($image['id'], Session::userId(), $body);
        $me = User::findById(Session::userId());

        $this->notifyAuthor($image, $me['username'], $body);
        $this->back($image['id']);
    }

    private function notifyAuthor(array $image, string $commenter, string $body)
    {
        $author = User::findById($image['user_id']);
        if (!$author || !$author['notify_comments']) {
            return;
        }

        $link = getenv('APP_URL') . '/gallery';
        Mailer::send(
            $author['email'],
            'New comment on your picture',
            "Hi {$author['username']},\n\n"
            . "$commenter commented on your picture:\n\n"
            . "\"$body\"\n\n"
            . "See it here: $link\n\n"
            . "You can turn these emails off in your settings."
        );
    }

    private function findImage()
    {
        $image = Image::findById((int) input($_POST, 'id'));

        if (!$image) {
            Session::flash('error', 'This picture does not exist.');
            redirect('/gallery');
        }
        return $image;
    }

    private function back(int $imageId)
    {
        $page = (int) input($_POST, 'page');
        if ($page < 1) {
            $page = 1;
        }
        redirect('/gallery?page=' . $page . '#image-' . $imageId);
    }
}
