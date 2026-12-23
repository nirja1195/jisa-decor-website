<?php
/**
 * Public Read-Only Active Festival Config API (/api/festival/active)
 */

declare(strict_types=1);

json_response(festival_resolve_active_payload(), 200, [
    'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
]);
