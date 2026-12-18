<?php foreach ($data['errors'] ?? [] as $error): ?>
    <p class="flash error"><?= e($error) ?></p>
<?php endforeach; ?>
