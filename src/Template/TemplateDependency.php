<?php

declare(strict_types=1);

namespace WorkPlanner\Template;

class TemplateDependency
{
    public const TYPE_FS = 'FS';
    public const TYPE_SS = 'SS';
    public const TYPE_FF = 'FF';
    public const TYPE_SF = 'SF';

    public function __construct(
        public readonly int $predecessorId,
        public readonly int $successorId,
        public readonly string $type = self::TYPE_FS,
        public readonly int $lagDays = 0
    ) {}
}
