<?php
$page = (int) ($page ?? 1);
$lastPage = (int) ($lastPage ?? 1);
$baseUrl = $baseUrl ?? '';
$query = $query ?? [];

if ($lastPage <= 1) {
    return;
}

$buildUrl = function (int $p) use ($baseUrl, $query): string {
    $params = array_merge($query, ['page' => $p]);
    $qs = http_build_query($params);
    return $baseUrl . ($qs !== '' ? '?' . $qs : '');
};
?>

<nav class="flex items-center justify-between mt-4" aria-label="Pagination">
    <p class="text-sm text-[var(--color-muted-foreground)]">
        Page <?= $page ?> of <?= $lastPage ?>
    </p>
    <div class="flex items-center gap-2">
        <?php if ($page > 1): ?>
            <?php component('button', [
                'label' => 'Previous',
                'href' => $buildUrl($page - 1),
                'variant' => 'secondary',
                'size' => 'sm',
            ]); ?>
        <?php endif; ?>
        <?php if ($page < $lastPage): ?>
            <?php component('button', [
                'label' => 'Next',
                'href' => $buildUrl($page + 1),
                'variant' => 'secondary',
                'size' => 'sm',
            ]); ?>
        <?php endif; ?>
    </div>
</nav>
