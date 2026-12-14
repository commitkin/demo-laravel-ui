<?php
use PHPUnit\Framework\TestCase;

final class LaravelUiSuiteTest extends TestCase
{
    // A fatal error while composing a test class prevents PHPUnit writing JUnit.
    // Keep the real suite in a child process so its exit and output survive.
    public function testAuthenticatesUsersSuite(): void
    {
        $suite = 'tests/AuthBackend/AuthenticatesUsersTest.php';
        $report = sys_get_temp_dir().'/laravel-ui-'.bin2hex(random_bytes(8)).'.xml';
        $command = [PHP_BINARY, '-d', 'auto_prepend_file=demo/observe.php',
            'vendor/bin/phpunit', '--log-junit', $report, $suite];
        printf("Suite SHA256 %s\n%s\n", hash_file('sha256', $suite), implode(' ', $command));
        $child = proc_open($command, [1 => ['pipe', 'w'], 2 => ['redirect', 1]], $pipes);
        $output = stream_get_contents($pipes[1]);
        fclose($pipes[1]);
        $exit = proc_close($child);
        printf("%sExit %d, child JUnit bytes %s\n", $output, $exit, is_file($report) ? filesize($report) : 'absent');
        self::assertSame(0, $exit, trim($output));
        $xml = new DOMDocument();
        self::assertTrue($xml->load($report));
        $tests = $xml->getElementsByTagName('testcase');
        self::assertCount(6, $tests);
        foreach ($tests as $test) {
            self::assertSame(realpath($suite), realpath($test->getAttribute('file')));
            self::assertGreaterThan(0, (int) $test->getAttribute('assertions'));
            echo $test->getAttribute('name')." passed\n";
        }
    }
}
