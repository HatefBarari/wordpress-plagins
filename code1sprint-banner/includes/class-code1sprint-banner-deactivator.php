<?php

/**
 * Plugin Deactivator Class
 */
class Code1Sprint_Banner_Deactivator
{
    /**
     * Plugin deactivation tasks
     */
    public static function deactivate()
    {
        // We don't delete the tables on deactivation for data preservation
        // Tables will only be removed on uninstall
    }
}
