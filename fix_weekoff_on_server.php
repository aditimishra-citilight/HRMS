<?php
/**
 * RUN THIS ON THE SERVER ONCE (via SSH):
 *   cd /srv/webapps/hrm/citilight/app/Repositories
 *   php /path/to/fix_weekoff_on_server.php
 *
 * Or put this file in Repositories/ and run: php fix_weekoff_on_server.php
 *
 * This patches AttendanceRepository2.php in place so "Undefined variable: weekoff" is fixed.
 * Delete this file after use.
 */

$file = __DIR__ . '/AttendanceRepository2.php';
if (!is_file($file)) {
    $file = '/srv/webapps/hrm/citilight/app/Repositories/AttendanceRepository2.php';
}
if (!is_file($file)) {
    echo "Error: AttendanceRepository2.php not found. Set \$file in this script.\n";
    exit(1);
}

$code = file_get_contents($file);

// Replace OLD (undefined $weekoff) with NEW ($weekoffList always defined)
$old1 = '$weeklyoffHolidayArray = [];
       // var_dump';
$new1 = '$weeklyoffHolidayArray = [];
        $weekoffList = [];
       // var_dump';

// If $weekoffList = [] is already there, skip; else add it (only one occurrence per block might be missing)
$code = str_replace(
    '$weeklyoffHolidayArray = [];
       // var_dump(\'call Sp_weeklyoff',
    '$weeklyoffHolidayArray = [];
        $weekoffList = [];
       // var_dump(\'call Sp_weeklyoff',
    $code
);

$code = str_replace(
    '$weekoff = explode (",", $weeklyoffHoliday->weekoff_day);',
    '$weekoffList = explode (",", $weeklyoffHoliday->weekoff_day);',
    $code
);

$code = str_replace(
    'foreach($weekoff as $weekdays)',
    'foreach ($weekoffList as $weekdays)',
    $code
);

if ($code === file_get_contents($file)) {
    echo "No changes needed (file may already be fixed).\n";
    exit(0);
}

if (!is_writable($file)) {
    echo "Error: Cannot write to $file. Run with sudo or fix permissions.\n";
    exit(1);
}

file_put_contents($file, $code);
echo "Patched: $file\n";
echo "Done. Restart PHP to clear OPcache: sudo systemctl restart apache2 OR sudo systemctl restart php*-fpm\n";
