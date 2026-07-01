<?php

declare(strict_types=1);

namespace WorkPlanner\Contracts;

use WorkPlanner\Template\TemplateCollection;

interface TemplateLoaderInterface
{
    public function load(int $workTypeId, ?int $versionId = null): TemplateCollection;
}
