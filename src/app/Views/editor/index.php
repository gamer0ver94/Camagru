<?php
$overlays = $data['overlays'];
$images   = $data['images'];
?>
<h1>Editor</h1>

<div class="editor">

    <section class="card camera">
        <form id="editor-form" action="/image/create" method="post" enctype="multipart/form-data">
            <?= Csrf::field() ?>

            <div class="preview">
                <video id="video" autoplay playsinline muted></video>
                <img id="preview-overlay" class="overlay" alt="" hidden>
            </div>
            <p id="webcam-error" class="flash error" hidden>
                Webcam not available. You can upload a photo instead.
            </p>

            <h2>1. Choose an overlay</h2>
            <div class="overlays">
                <?php foreach ($overlays as $overlay): ?>
                    <label class="choice">
                        <input type="radio" name="overlay" value="<?= e($overlay) ?>">
                        <img src="/overlays/<?= e($overlay) ?>" alt="<?= e($overlay) ?>">
                    </label>
                <?php endforeach; ?>
            </div>

            <h2>2. Take a picture or upload one</h2>

            <input type="hidden" name="photo" id="photo">

            <div class="actions">
                <button type="button" id="capture" class="btn" disabled>Take picture</button>

                <span class="muted">or</span>

                <input type="file" name="upload" id="upload" accept="image/jpeg,image/png">
                <button type="submit" id="upload-button" class="btn white" disabled>Upload</button>
            </div>
        </form>
    </section>

    <aside class="card side">
        <h2>My pictures</h2>

        <?php if (!$images): ?>
            <p class="muted">No pictures yet.</p>
        <?php endif; ?>

        <div class="thumbs">
        <?php foreach ($images as $image): ?>
            <div class="thumb">
                <img src="/uploads/<?= e($image['filename']) ?>" alt="My picture">
                <form action="/image/delete" method="post">
                    <?= Csrf::field() ?>
                    <input type="hidden" name="id" value="<?= e($image['id']) ?>">
                    <button type="submit" class="btn red small">Delete</button>
                </form>
            </div>
        <?php endforeach; ?>
        </div>
    </aside>

</div>

<canvas id="canvas" hidden></canvas>

<script src="/js/editor.js"></script>
