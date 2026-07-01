<?php
$headers = $headers ?? [];
$rows = $rows ?? [];
?>

<div class="overflow-x-auto border border-[var(--color-border)] rounded-[var(--radius)]">
    <table class="w-full text-sm">
        <thead class="bg-[var(--color-muted)] border-b border-[var(--color-border)]">
            <tr>
                <?php foreach ($headers as $header): ?>
                    <th class="px-4 py-3 text-left font-semibold text-[var(--color-foreground)]">
                        <?= htmlspecialchars((string) $header) ?>
                    </th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody class="divide-y divide-[var(--color-border)]">
            <?= $slot ?? '' ?>
        </tbody>
    </table>
</div>
