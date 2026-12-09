<!-- Gallery page: one card per picture (newest first), then the page links -->
<div class="feed">
<h1>Gallery</h1>

<?php if (!$images): ?>
    <div class="card empty">
        <p>No pictures yet. <a href="/editor">Be the first!</a></p>
    </div>
<?php endif; ?>

<?php foreach ($images as $image): ?>
    <!-- id="image-5" lets the page jump back to this picture after a form -->
    <article class="card post" id="image-<?= e($image['id']) ?>">

        <!-- Author and date -->
        <div class="post-meta">
            <strong><?= e($image['username']) ?></strong>
            <!-- STRTOTIME(): TURNS A DATE TEXT INTO A TIMESTAMP ; DATE('M j, Y'): FORMATS IT ("Dec 9, 2026") -->
            <span class="muted"><?= date('M j, Y', strtotime($image['created_at'])) ?></span>
        </div>

        <img class="post-image" src="/uploads/<?= e($image['filename']) ?>"
             alt="Picture by <?= e($image['username']) ?>">

        <!-- Like button (logged in) or just the number of likes (visitors) -->
        <?php if (Session::isLoggedIn()): ?>
            <form action="/image/like" method="post" class="like-form">
                <?= Csrf::field() ?>
                <input type="hidden" name="id" value="<?= e($image['id']) ?>">
                <input type="hidden" name="page" value="<?= e($page) ?>">
                <!-- "liked" class = colored heart -->
                <button type="submit" class="like-button <?= $image['liked'] ? 'liked' : '' ?>">
                    &hearts; <span class="like-count"><?= e($image['like_count']) ?></span>
                </button>
            </form>
        <?php else: ?>
            <p class="like-static">&hearts; <?= e($image['like_count']) ?></p>
        <?php endif; ?>

        <!-- Comments (e() escapes them: HTML written in a comment is shown as plain text) -->
        <ul class="comments">
            <?php foreach ($image['comments'] as $comment): ?>
                <li><strong><?= e($comment['username']) ?></strong> <?= e($comment['body']) ?></li>
            <?php endforeach; ?>
        </ul>

        <!-- New comment (logged in) or a hint (visitors) -->
        <?php if (Session::isLoggedIn()): ?>
            <form action="/image/comment" method="post" class="comment-form">
                <?= Csrf::field() ?>
                <input type="hidden" name="id" value="<?= e($image['id']) ?>">
                <input type="hidden" name="page" value="<?= e($page) ?>">
                <input type="text" name="body" placeholder="Add a comment..." required
                       maxlength="<?= Comment::MAX_LENGTH ?>">
                <button type="submit" class="btn btn-small">Send</button>
            </form>
        <?php else: ?>
            <p class="muted"><a href="/login">Log in</a> to like and comment.</p>
        <?php endif; ?>

    </article>
<?php endforeach; ?>
</div>

<!-- Page links: only shown when there is more than one page -->
<?php if ($pages > 1): ?>
    <nav class="pagination">
        <?php if ($page > 1): ?>
            <a class="btn btn-secondary btn-small" href="/gallery?page=<?= $page - 1 ?>">&larr; Newer</a>
        <?php endif; ?>

        <span class="muted">Page <?= e($page) ?> of <?= e($pages) ?></span>

        <?php if ($page < $pages): ?>
            <a class="btn btn-secondary btn-small" href="/gallery?page=<?= $page + 1 ?>">Older &rarr;</a>
        <?php endif; ?>
    </nav>
<?php endif; ?>

<script src="/js/gallery.js"></script>
