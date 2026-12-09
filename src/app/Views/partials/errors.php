<!-- List of form errors (used by every form page) -->
<?php foreach ($errors ?? [] as $error): ?>
    <p class="flash flash-error"><?= e($error) ?></p>
<?php endforeach; ?>
