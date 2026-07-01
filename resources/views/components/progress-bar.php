<?php
$percent = max(0, min(100, (float) ($percent ?? 0)));
$showLabel = !empty($showLabel);
$label = $label ?? null;
?>

<div class="flex items-center gap-2 min-w-[120px]">
    <div class="flex-1 h-2 rounded-full bg-[var(--color-muted)] overflow-hidden">
        <div
            class="h-full rounded-full bg-[var(--color-primary)] transition-all"
            style="width: <?= htmlspecialchars((string) $percent) ?>%"
        ></div>
    </div>
    <?php if ($showLabel): ?>
        <span class="text-xs text-[var(--color-muted-foreground)] w-10 text-right"><?= round($percent) ?>%</span>
    <?php endif; ?>
</div>
