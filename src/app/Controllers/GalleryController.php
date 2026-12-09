<?php
// Gallery: public list of all pictures, likes and comments.
// Likes and comments work with normal forms, and also without reloading the page
// when gallery.js sends them with fetch() (then we answer in JSON).

class GalleryController
{
    // Pictures per page (the subject asks for at least 5)
    const PER_PAGE = 6;

    // GET /gallery?page=2 : everybody can see it
    public function index()
    {
        // Number of pages (at least 1, even with no pictures)
        // CEIL(): ROUNDS UP (13 / 6 = 2.16 -> 3) ; MAX(): THE BIGGEST OF THE VALUES
        $pages = max(1, (int) ceil(Image::countAll() / self::PER_PAGE));

        // Page asked in the URL, kept between 1 and the last page
        // $_GET: PHP ARRAY WITH THE VALUES OF THE URL (?page=2) ; MIN(): THE SMALLEST OF THE VALUES
        $page = min($pages, max(1, (int) ($_GET['page'] ?? 1)));

        // Pictures of this page (userId 0 for visitors: they liked nothing)
        $images = Image::page(self::PER_PAGE, ($page - 1) * self::PER_PAGE, Session::userId() ?? 0);

        // Add the comments to each picture
        // &$IMAGE: CHANGES THE REAL ARRAY ITEM, NOT A COPY
        foreach ($images as &$image) {
            $image['comments'] = Comment::findByImage($image['id']);
        }
        // UNSET(): DELETES A VARIABLE (HERE THE & LINK, SO IT IS NOT REUSED BY MISTAKE)
        unset($image);

        View::render('gallery/index', [
            'title'  => 'Gallery',
            'images' => $images,
            'page'   => $page,
            'pages'  => $pages,
        ]);
    }

    // POST /image/like : like or unlike a picture (logged-in users only)
    public function like()
    {
        requireLogin();
        $image = $this->findImage();

        $liked = Like::toggle(Session::userId(), $image['id']);

        // fetch() from gallery.js: send back the new state
        if ($this->isAjax()) {
            $this->json(['liked' => $liked, 'count' => Like::count($image['id'])]);
        }
        $this->back($image['id']);
    }

    // POST /image/comment : write a comment (logged-in users only)
    public function comment()
    {
        requireLogin();
        $image = $this->findImage();

        // TRIM(): REMOVES SPACES AT THE START AND END
        $body = trim($_POST['body'] ?? '');

        // Check the comment on the server (never trust the browser)
        // MB_STRLEN(): NUMBER OF CHARACTERS (COUNTS "é" AS 1, UNLIKE STRLEN)
        if ($body === '' || mb_strlen($body) > Comment::MAX_LENGTH) {
            $error = 'A comment must be between 1 and ' . Comment::MAX_LENGTH . ' characters.';
            if ($this->isAjax()) {
                http_response_code(422); // 422 = THE SENT DATA IS NOT VALID
                $this->json(['error' => $error]);
            }
            Session::flash('error', $error);
            $this->back($image['id']);
        }

        Comment::create($image['id'], Session::userId(), $body);
        $me = User::findById(Session::userId());

        $this->notifyAuthor($image, $me['username'], $body);

        if ($this->isAjax()) {
            // The text is sent as plain data: gallery.js shows it with textContent (no HTML, no XSS)
            $this->json(['username' => $me['username'], 'body' => $body]);
        }
        $this->back($image['id']);
    }

    // ===== Helpers =====

    // Email the author of the picture about a new comment (if they want it, and if it's not their own)
    private function notifyAuthor($image, $commenter, $body)
    {
        $author = User::findById($image['user_id']);
        if (!$author['notify_comments'] || $author['id'] == Session::userId()) {
            return;
        }

        // GETENV(): READS A VALUE FROM THE ENVIRONMENT (OUR .ENV FILE)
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

    // The picture named in the form (id), or an error if it doesn't exist
    private function findImage()
    {
        // (INT): TURNS THE VALUE INTO A WHOLE NUMBER
        $image = Image::findById((int) ($_POST['id'] ?? 0));

        if (!$image) {
            if ($this->isAjax()) {
                http_response_code(404);
                $this->json(['error' => 'This picture does not exist.']);
            }
            Session::flash('error', 'This picture does not exist.');
            redirect('/gallery');
        }
        return $image;
    }

    // Was this request sent by gallery.js? (it adds this header)
    private function isAjax()
    {
        // $_SERVER['HTTP_X_REQUESTED_WITH']: THE "X-Requested-With" HEADER OF THE REQUEST
        return ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch';
    }

    // Answer with JSON data and stop
    private function json($data)
    {
        // HEADER(): SENDS AN HTTP HEADER (HERE: "THE ANSWER IS JSON")
        header('Content-Type: application/json');
        // JSON_ENCODE(): TURNS A PHP ARRAY INTO JSON TEXT
        echo json_encode($data);
        exit;
    }

    // Normal form (no JS): go back to the same gallery page, at the same picture
    private function back($imageId)
    {
        $page = max(1, (int) ($_POST['page'] ?? 1));
        redirect('/gallery?page=' . $page . '#image-' . $imageId);
    }
}
