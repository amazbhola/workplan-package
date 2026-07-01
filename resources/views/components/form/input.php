<?php
$name = $name ?? 'field';
$label = $label ?? '';
$type = $type ?? 'text';
$value = $value ?? old($name, '');
$placeholder = $placeholder ?? '';
$error = error($name);
$required = !empty($required);
$id = $id ?? $name;
?>

<?php component('form.form-group', [
    'label' => $label,
    'name' => $name,
    'error' => $error,
    'required' => $required,
    'slot' => '<input
        type="' . htmlspecialchars($type) . '"
        name="' . htmlspecialchars($name) . '"
        id="' . htmlspecialchars($id) . '"
        value="' . htmlspecialchars((string) $value) . '"
        placeholder="' . htmlspecialchars((string) $placeholder) . '"
        ' . ($required ? 'required' : '') . '
        class="w-full px-3 py-2 rounded-[var(--radius)] border border-[var(--color-border)] bg-[var(--color-background)] text-[var(--color-foreground)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)]"
    />',
]); ?>
