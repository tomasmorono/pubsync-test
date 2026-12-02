<?php

/**
 * Plugin de ejemplo para probar el CI de sincronizacion a repo publico.
 */

define('PLUGIN_PUBSYNC_VERSION', '1.0.1');

function plugin_version_pubsync(): array
{
    return [
        'name'    => 'PubSync Test',
        'version' => PLUGIN_PUBSYNC_VERSION,
        'author'  => 'TICGAL',
        'license' => 'GPLv2+',
    ];
}
