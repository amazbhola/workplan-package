<?php
$variant = $variant ?? 'primary';
$size = $size ?? 'md';
$href = $href ?? null;
$type = $type ?? 'button';

$variantClasses = [
    'primary' => 'bg-[var(--color-primary)] text-white hover:opacity-90',
    'secondary' => 'bg-[var(--color-muted)] text-[var(--color-foreground)] hover:bg-[var(--color-border)]',
    'ghost' => 'text-[var(--color-foreground)] hover:bg-[var(--color-muted)]',
    'destructive' => 'bg-red-500 text-white hover:bg-red-600',
];

$sizeClasses = [
    'sm' => 'px-3 py-1.5 text-sm',
    'md' => 'px-4 py-2 text-sm',
    'lg' => 'px-6 py-3 text-base',
];

$class = $class ?? '';
?>

<?php if ($href): ?>
    <a href="<?= htmlspecialchars($href) ?>"
       class="inline-flex items-center justify-center rounded-[var(--radius)] font-medium transition-all <?= $variantClasses[$variant] ?> <?= $sizeClasses[$size] ?> <?= $class ?>">
        <?= $label ?? 'Button' ?>
    </a>
<?php else: ?>
    <button type="<?= htmlspecialchars($type) ?>"
            class="inline-flex items-center justify-center rounded-[var(--radius)] font-medium transition-all <?= $variantClasses[$variant] ?> <?= $sizeClasses[$size] ?> <?= $class ?>">
        <?= $label ?? 'Button' ?>
    </button>
<?php endif; ?>
