<?php
$variant = $variant ?? 'default';

$variantClasses = [
    'default' => 'bg-[var(--color-muted)] text-[var(--color-foreground)]',
    'critical' => 'bg-[var(--color-critical)] text-white',
    'primary' => 'bg-[var(--color-primary)] text-white',
];
?>

<span class="px-2.5 py-0.5 rounded-full text-xs font-medium <?= $variantClasses[$variant] ?>">
    <?= $text ?? '' ?>
</span>
