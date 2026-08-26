<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use ZeroToProd\LaravelRector\Rector\ForbidKeywordUsageRector;

return RectorConfig::configure()
    ->withConfiguredRule(ForbidKeywordUsageRector::class, [
        ForbidKeywordUsageRector::KEYWORDS => ['switch', 'match'],
        ForbidKeywordUsageRector::LEAVE_TODO => true,
        ForbidKeywordUsageRector::TODO_COMMENT => '// FIXME: replace forbidden keyword usage',
    ]);
