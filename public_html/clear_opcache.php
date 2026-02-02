<?php
/**
 * One-time script: clears PHP OPcache so updated PHP files are loaded.
 * Visit this URL in browser once, then DELETE this file for security.
 */
header('Content-Type: text/plain');
if (function_exists('opcache_reset')) {
    opcache_reset();
    echo "OPcache cleared. Updated PHP files will now be used.\n";
    echo "DELETE this file (clear_opcache.php) for security.";
} else {
    echo "OPcache is not enabled. Restart PHP-FPM or Apache instead:\n";
    echo "  sudo systemctl restart apache2\n";
    echo "  or: sudo systemctl restart php*-fpm";
}
