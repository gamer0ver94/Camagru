<!-- Editor page: main section (webcam + overlays + buttons) and side section (my pictures) -->
<h1>Editor</h1>

<div class="editor">

    <!-- ===== Main section ===== -->
    <section class="card editor-main">
        <!-- enctype="multipart/form-data" is needed to send a file -->
        <form id="editor-form" action="/image/create" method="post" enctype="multipart/form-data">
            <?= Csrf::field() ?>

            <!-- Webcam preview, with the chosen overlay shown on top -->
            <div class="preview">
                <video id="video" autoplay playsinline muted></video>
                <img id="preview-overlay" class="preview-overlay" alt="" hidden>
            </div>
            <p id="webcam-error" class="flash flash-error" hidden>
                Webcam not available. You can upload a photo instead.
            </p>

            <h2>1. Choose an overlay</h2>
            <div class="overlays">
                <?php foreach ($overlays as $overlay): ?>
                    <!-- Clicking the picture selects the hidden radio button -->
                    <label class="overlay-choice">
                        <input type="radio" name="overlay" value="<?= e($overlay) ?>">
                        <img src="/overlays/<?= e($overlay) ?>" alt="<?= e($overlay) ?>">
                    </label>
                <?php endforeach; ?>
            </div>

            <h2>2. Take a picture or upload one</h2>

            <!-- Filled by editor.js with the webcam picture -->
            <input type="hidden" name="photo" id="photo">

            <div class="actions">
                <!-- Disabled until an overlay is chosen (and the webcam works) -->
                <button type="button" id="capture" class="btn" disabled>Take picture</button>

                <span class="muted">or</span>

                <input type="file" name="upload" id="upload" accept="image/jpeg,image/png">
                <!-- Disabled until an overlay AND a file are chosen -->
                <button type="submit" id="upload-button" class="btn btn-secondary" disabled>Upload</button>
            </div>
        </form>
    </section>

    <!-- ===== Side section: my pictures ===== -->
    <aside class="card editor-side">
        <h2>My pictures</h2>

        <?php if (!$images): ?>
            <p class="muted">No pictures yet.</p>
        <?php endif; ?>

        <!-- Grid of thumbnails -->
        <div class="thumbs">
        <?php foreach ($images as $image): ?>
            <div class="thumb">
                <img src="/uploads/<?= e($image['filename']) ?>" alt="My picture">
                <!-- Delete form (POST + CSRF) -->
                <form action="/image/delete" method="post">
                    <?= Csrf::field() ?>
                    <input type="hidden" name="id" value="<?= e($image['id']) ?>">
                    <button type="submit" class="btn btn-danger btn-small">Delete</button>
                </form>
            </div>
        <?php endforeach; ?>
        </div>
    </aside>

</div>

<!-- Invisible canvas used to grab a frame from the webcam -->
<canvas id="canvas" hidden></canvas>

<script src="/js/editor.js"></script>
