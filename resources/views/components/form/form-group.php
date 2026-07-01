<?php
$label = $label ?? '';
$name = $name ?? '';
$error = $error ?? null;
$required = !empty($required);
?>

<div class="space-y-1.5">
    <?php if ($label): ?>
        <label for="<?= htmlspecialchars($name) ?>" class="block text-sm font-medium text-[var(--color-foreground)]">
            <?= htmlspecialchars($label) ?>
            <?php if ($required): ?><span class="text-red-500">*</span><?php endif; ?>
        </label>
    <?php endif; ?>
    <?= $slot ?? '' ?>
    <?php if ($error): ?>
        <?php component('form.validation-error', ['message' => $error]); ?>
    <?php endif; ?>
</div>
