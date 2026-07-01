<?php
$name = $name ?? 'field';
$label = $label ?? '';
$value = $value ?? old($name, '');
$rows = (int) ($rows ?? 4);
$error = error($name);
$required = !empty($required);
$id = $id ?? $name;
?>

<?php component('form.form-group', [
    'label' => $label,
    'name' => $name,
    'error' => $error,
    'required' => $required,
    'slot' => '<textarea
        name="' . htmlspecialchars($name) . '"
        id="' . htmlspecialchars($id) . '"
        rows="' . $rows . '"
        ' . ($required ? 'required' : '') . '
        class="w-full px-3 py-2 rounded-[var(--radius)] border border-[var(--color-border)] bg-[var(--color-background)] text-[var(--color-foreground)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)]"
    >' . htmlspecialchars((string) $value) . '</textarea>',
]); ?>
