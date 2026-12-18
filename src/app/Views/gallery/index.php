<?php
$images = $data['images'];
$page   = $data['page'];
$pages  = $data['pages'];
?>
<div class="feed">
<h1>Gallery</h1>

<?php if (!$images): ?>
    <div class="card empty">
        <p>No pictures yet. <a href="/editor">Be the first!</a></p>
    </div>
<?php endif; ?>

<?php foreach ($images as $image): ?>
    <article class="card post" id="image-<?= e($image['id']) ?>">

        <div class="info">
            <strong><?= e($image['username']) ?></strong>
            <span class="muted"><?= e($image['created_date']) ?></span>
        </div>

        <img class="photo" src="/uploads/<?= e($image['filename']) ?>"
             alt="Picture by <?= e($image['username']) ?>">

        <?php if (Session::isLoggedIn()): ?>
            <form action="/image/like" method="post" class="like">
                <?= Csrf::field() ?>
                <input type="hidden" name="id" value="<?= e($image['id']) ?>">
                <input type="hidden" name="page" value="<?= e($page) ?>">
                <button type="submit" class="heart <?= $image['liked'] ? 'liked' : '' ?>">
                    &hearts; <span class="count"><?= e($image['like_count']) ?></span>
                </button>
            </form>
        <?php else: ?>
            <p class="likes">&hearts; <?= e($image['like_count']) ?></p>
        <?php endif; ?>

        <ul class="comments">
            <?php foreach ($image['comments'] as $comment): ?>
                <li><strong><?= e($comment['username']) ?></strong> <?= e($comment['body']) ?></li>
            <?php endforeach; ?>
        </ul>

        <?php if (Session::isLoggedIn()): ?>
            <form action="/image/comment" method="post" class="comment">
                <?= Csrf::field() ?>
                <input type="hidden" name="id" value="<?= e($image['id']) ?>">
                <input type="hidden" name="page" value="<?= e($page) ?>">
                <input type="text" name="body" placeholder="Add a comment..." required
                       maxlength="<?= Comment::MAX_LENGTH ?>">
                <button type="submit" class="btn small">Send</button>
            </form>
        <?php else: ?>
            <p class="muted"><a href="/login">Log in</a> to like and comment.</p>
        <?php endif; ?>

    </article>
<?php endforeach; ?>
</div>

<?php if ($pages > 1): ?>
    <nav class="pages">
        <?php if ($page > 1): ?>
            <a class="btn white small" href="/gallery?page=<?= $page - 1 ?>">&larr; Newer</a>
        <?php endif; ?>

        <span class="muted">Page <?= e($page) ?> of <?= e($pages) ?></span>

        <?php if ($page < $pages): ?>
            <a class="btn white small" href="/gallery?page=<?= $page + 1 ?>">Older &rarr;</a>
        <?php endif; ?>
    </nav>
<?php endif; ?>
