<?php
$name = $name ?? 'remember';
$label = $label ?? 'Remember me';
$checked = !empty(old($name)) || !empty($checked);
$id = $id ?? $name;
?>

<div class="flex items-center gap-2">
    <input
        type="checkbox"
        name="<?= htmlspecialchars($name) ?>"
        id="<?= htmlspecialchars($id) ?>"
        value="1"
        <?= $checked ? 'checked' : '' ?>
        class="rounded border-[var(--color-border)] text-[var(--color-primary)] focus:ring-[var(--color-primary)]"
    />
    <label for="<?= htmlspecialchars($id) ?>" class="text-sm text-[var(--color-muted-foreground)]">
        <?= htmlspecialchars($label) ?>
    </label>
</div>
