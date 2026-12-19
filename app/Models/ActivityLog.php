<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Jenssegers\Agent\Agent;
use Spatie\Activitylog\Models\Activity as SpatieActivity;

/**
 * @property int $id
 * @property string|null $log_name
 * @property string $description
 * @property string|null $subject_type
 * @property int|null $subject_id
 * @property string|null $causer_type
 * @property int|null $causer_id
 * @property string|null $event
 * @property Collection|null $attribute_changes
 * @property Collection|null $properties
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property string|null $device
 * @property string|null $browser
 * @property string|null $platform
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class ActivityLog extends SpatieActivity
{
    protected $table = 'activity_log';

    protected static function booted(): void
    {
        static::creating(function (self $activity): void {
            if (! app()->runningInConsole() || app()->runningUnitTests()) {
                $request = request();

                if ($activity->ip_address === null) {
                    $activity->ip_address = $request->ip();
                }

                if ($activity->user_agent === null) {
                    $userAgentString = $request->header('User-Agent');
                    $activity->user_agent = $userAgentString;

                    if ($userAgentString) {
                        $agent = new Agent;
                        $agent->setUserAgent($userAgentString);

                        $browser = $agent->browser();
                        $browserVersion = $browser ? $agent->version($browser) : '';
                        $platform = $agent->platform();
                        $platformVersion = $platform ? $agent->version($platform) : '';

                        $activity->device = $activity->device ?? ($agent->device() ?: null);
                        $activity->browser = $activity->browser ?? (trim($browser.' '.$browserVersion) ?: null);
                        $activity->platform = $activity->platform ?? (trim($platform.' '.$platformVersion) ?: null);
                    }
                }
            }
        });
    }
}
