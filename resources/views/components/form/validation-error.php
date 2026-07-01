<?php
$message = $message ?? '';
if (!$message) {
    return;
}
?>

<p class="text-sm text-red-600 dark:text-red-400" role="alert"><?= htmlspecialchars($message) ?></p>
