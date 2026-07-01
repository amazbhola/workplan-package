<?php
$name = $name ?? 'field';
$label = $label ?? '';
$value = $value ?? old($name, '');
$options = $options ?? [];
$placeholder = $placeholder ?? 'Select...';
$error = error($name);
$required = !empty($required);
$id = $id ?? $name;

$optionsHtml = '<option value="">' . htmlspecialchars((string) $placeholder) . '</option>';
foreach ($options as $optionValue => $optionLabel) {
    $selected = (string) $optionValue === (string) $value ? ' selected' : '';
    $optionsHtml .= '<option value="' . htmlspecialchars((string) $optionValue) . '"' . $selected . '>'
        . htmlspecialchars((string) $optionLabel) . '</option>';
}
?>

<?php component('form.form-group', [
    'label' => $label,
    'name' => $name,
    'error' => $error,
    'required' => $required,
    'slot' => '<select
        name="' . htmlspecialchars($name) . '"
        id="' . htmlspecialchars($id) . '"
        ' . ($required ? 'required' : '') . '
        class="w-full px-3 py-2 rounded-[var(--radius)] border border-[var(--color-border)] bg-[var(--color-background)] text-[var(--color-foreground)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)]"
    >' . $optionsHtml . '</select>',
]); ?>
