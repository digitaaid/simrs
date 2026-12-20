<?php

declare(strict_types=1);

namespace App\Support\Health;

use Spatie\Health\Checks\Checks\UsedDiskSpaceCheck;

class DiskSpaceCheck extends UsedDiskSpaceCheck
{
    protected function getDiskUsagePercentage(): int
    {
        if (PHP_OS_FAMILY !== 'Windows') {
            return parent::getDiskUsagePercentage();
        }

        $path = $this->filesystemName ?: base_path();
        $total = @disk_total_space($path);
        $free = @disk_free_space($path);

        if (! is_float($total) || ! is_float($free) || $total <= 0) {
            return 0;
        }

        $used = $total - $free;

        return (int) round(($used / $total) * 100);
    }
}
