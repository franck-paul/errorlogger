<?php

/**
 * @brief errorLogger, a plugin for Dotclear 2
 *
 * @package Dotclear
 * @subpackage Plugins
 *
 * @author Bruno Hondelatte and contributors
 *
 * @copyright GPL-2.0 https://www.gnu.org/licenses/gpl-2.0.html
 */

declare(strict_types=1);

if (isset($this) && is_object($this) && method_exists($this, 'registerModule') && isset($this->id) && is_string($this->id)) {
    $this->registerModule(
        'ErrorLogger',
        'Error logger for Dotclear2',
        'Bruno Hondelatte',
        '8.3',
        [
            'date'        => '2026-12-21T08:12:21+0100',
            'type'        => 'plugin',
            'requires'    => [['core', '2.39']],
            'permissions' => 'My',

            'priority' => 1,

            'details'    => 'https://open-time.net/?q=errorlogger',
            'support'    => 'https://github.com/franck-paul/errorlogger',
            'repository' => 'https://raw.githubusercontent.com/franck-paul/errorlogger/main/dcstore.xml',
            'license'    => 'gpl2',
        ]
    );
}
