<?php
$class = $class ?? '';
?>

<div class="bg-[var(--color-card)] border border-[var(--color-border)] rounded-[var(--radius)] shadow-sm p-6 <?= htmlspecialchars($class) ?>">
    <?php if (isset($title)): ?>
        <div class="<?= isset($slot) && $slot !== '' ? 'mb-4' : '' ?>">
            <h3 class="text-lg font-semibold"><?= htmlspecialchars($title) ?></h3>
        </div>
    <?php endif; ?>
    <?= $slot ?? '' ?>
</div>
