<?php
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/TestCase.php';

foreach (glob(__DIR__ . '/*Test.php') as $testFile) {
    require_once $testFile;
}

$declaredClasses = get_declared_classes();
$testClasses = array_filter($declaredClasses, function ($className) {
    return is_subclass_of($className, TestCase::class);
});

$total = 0;
$passed = 0;
$failed = 0;

foreach ($testClasses as $className) {
    $instance = new $className();
    $reflection = new ReflectionClass($className);

    foreach ($reflection->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
        if (str_starts_with($method->getName(), 'test')) {
            $total++;
            try {
                $instance->{$method->getName()}();
                $passed++;
                echo "[PASS] {$className}::{$method->getName()}\n";
            } catch (Throwable $t) {
                $failed++;
                echo "[FAIL] {$className}::{$method->getName()}\n";
                echo "       " . $t->getMessage() . "\n";
            }
        }
    }
}

echo "\nTotal: {$total}, Passed: {$passed}, Failed: {$failed}\n";
exit($failed > 0 ? 1 : 0);
