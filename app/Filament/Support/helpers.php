<?php

use App\Models\Master\Currency;
use App\Settings\GeneralSettings;

if (!function_exists('spa_mode')) {
    /**
     * Get the Filament instance
     */
    function spa_mode()
    {
        return app(GeneralSettings::class)->spa_mode;
    }

}


