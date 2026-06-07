<?php

class TestCase
{
    protected function assertTrue(bool $condition, string $message = 'Expected condition to be true.'): void
    {
        if (!$condition) {
            throw new Exception($message);
        }
    }

    protected function assertFalse(bool $condition, string $message = 'Expected condition to be false.'): void
    {
        if ($condition) {
            throw new Exception($message);
        }
    }

    protected function assertEquals($expected, $actual, string $message = ''): void
    {
        if ($expected != $actual) {
            $details = $message ?: sprintf('Expected %s, got %s.', var_export($expected, true), var_export($actual, true));
            throw new Exception($details);
        }
    }

    protected function assertSame($expected, $actual, string $message = ''): void
    {
        if ($expected !== $actual) {
            $details = $message ?: sprintf('Expected %s, got %s.', var_export($expected, true), var_export($actual, true));
            throw new Exception($details);
        }
    }

    protected function assertStringContains(string $needle, string $haystack, string $message = ''): void
    {
        if (strpos($haystack, $needle) === false) {
            $details = $message ?: sprintf('Expected "%s" to contain "%s".', $haystack, $needle);
            throw new Exception($details);
        }
    }

    protected function assertArrayHasKey(string $key, array $array, string $message = ''): void
    {
        if (!array_key_exists($key, $array)) {
            $details = $message ?: sprintf('Expected array to contain key "%s".', $key);
            throw new Exception($details);
        }
    }

    protected function expectException(callable $callback, string $expectedMessagePart = ''): Throwable
    {
        try {
            $callback();
        } catch (Throwable $throwable) {
            if ($expectedMessagePart !== '') {
                $this->assertStringContains($expectedMessagePart, $throwable->getMessage());
            }
            return $throwable;
        }

        throw new Exception('Expected an exception to be thrown.');
    }
}
