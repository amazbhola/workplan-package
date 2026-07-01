<?php
$label = $label ?? '';
$value = $value ?? 0;
$hint = $hint ?? null;
?>

<div class="bg-[var(--color-card)] border border-[var(--color-border)] rounded-[var(--radius)] shadow-sm p-5">
    <p class="text-sm font-medium text-[var(--color-muted-foreground)]"><?= htmlspecialchars((string) $label) ?></p>
    <p class="mt-2 text-3xl font-bold tracking-tight"><?= htmlspecialchars((string) $value) ?></p>
    <?php if ($hint !== null && $hint !== ''): ?>
        <p class="mt-1 text-xs text-[var(--color-muted-foreground)]"><?= htmlspecialchars((string) $hint) ?></p>
    <?php endif; ?>
</div>
