<?php

$testsDir = __DIR__;
$candidates = [
    dirname($testsDir),            // root/tests -> project root OR backend/tests -> backend root
    dirname(dirname($testsDir)),   // backend/tests -> project root
];

$projectRoot = null;
$backendRoot = null;

foreach ($candidates as $candidate) {
    if (file_exists($candidate . '/backend/dao/config.php')) {
        $projectRoot = $candidate;
        $backendRoot = $candidate . '/backend';
        break;
    }

    if (file_exists($candidate . '/dao/config.php')) {
        $backendRoot = $candidate;
        $projectRoot = dirname($candidate);
        break;
    }
}

if ($backendRoot === null) {
    throw new RuntimeException('Could not locate backend root from tests/bootstrap.php');
}

define('PROJECT_ROOT', $projectRoot);
define('BACKEND_ROOT', $backendRoot);

$vendorAutoload = BACKEND_ROOT . '/vendor/autoload.php';
if (!file_exists($vendorAutoload)) {
    @mkdir(dirname($vendorAutoload), 0777, true);
    file_put_contents($vendorAutoload, "<?php\n// Temporary autoload stub for local unit tests.\n");
}
require_once $vendorAutoload;

require_once BACKEND_ROOT . '/dao/config.php';
require_once BACKEND_ROOT . '/data/roles.php';
require_once BACKEND_ROOT . '/services/BaseService.php';
require_once BACKEND_ROOT . '/services/AuthService.php';
require_once BACKEND_ROOT . '/services/UserService.php';
require_once BACKEND_ROOT . '/services/AvailabilityCalendarService.php';
require_once BACKEND_ROOT . '/services/BookingService.php';
require_once BACKEND_ROOT . '/services/ReviewsService.php';

function setObjectProperty(object $object, string $declaringClass, string $property, $value): void
{
    $reflection = new ReflectionProperty($declaringClass, $property);
    $reflection->setAccessible(true);
    $reflection->setValue($object, $value);
}