<?php
$variant = $variant ?? 'info';
$message = $message ?? '';

$classes = [
    'info' => 'bg-[var(--color-muted)] border-[var(--color-border)] text-[var(--color-foreground)]',
    'success' => 'bg-green-50 dark:bg-green-950/30 border-green-200 dark:border-green-900 text-green-700 dark:text-green-300',
    'error' => 'bg-red-50 dark:bg-red-950/30 border-red-200 dark:border-red-900 text-red-700 dark:text-red-300',
    'warning' => 'bg-amber-50 dark:bg-amber-950/30 border-amber-200 dark:border-amber-900 text-amber-800 dark:text-amber-200',
];
?>

<?php if ($message): ?>
<div class="mb-4 p-3 rounded-[var(--radius)] border text-sm <?= $classes[$variant] ?? $classes['info'] ?>" role="alert">
    <?= htmlspecialchars((string) $message) ?>
</div>
<?php endif; ?>
