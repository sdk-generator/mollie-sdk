<?php

declare(strict_types=1);

namespace MollieSDK\Profiles;

final class Me extends \MollieSDK\MollieAPISDK
{
    /** GET /profiles/me [operationId: getCurrentProfile] */
    /**
     * Get current profile
     */
    public static function get(): \MollieSDK\Responses\Profiles\Me\Get
    {
        return self::client()->resource(\MollieSDK\Resources\Profiles\Me::class)->get();
    }
}
