<?php

declare(strict_types=1);

namespace Waynestate\Creed\Tests\Bot;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase as PHPUnitTestCase;
use RuntimeException;
use Waynestate\Creed\Bot\GitLabClient;

/**
 * The GitLab client against the real stream transport, over real HTTP:
 * PHP's built-in server plays GitLab, and the client must read the JSON
 * answers back as arrays. This is the path the policy bot takes in CI,
 * where a decoded stdClass used to empty the issue list and open a
 * duplicate alert issue on every run.
 */
final class StreamTransportTest extends PHPUnitTestCase
{
    private const PROJECT_ID = '42';

    private const TOKEN = 'stream-transport-test-token';

    /** @var resource|null */
    private static $server = null;

    private static string $baseUrl = '';

    private static string $tempFolder = '';

    public static function setUpBeforeClass(): void
    {
        self::$tempFolder = sys_get_temp_dir() . '/creed-stream-transport-' . bin2hex(random_bytes(6));
        if (!mkdir(self::$tempFolder, 0777, true)) {
            self::fail('could not create the temp folder ' . self::$tempFolder);
        }
        $router = self::$tempFolder . '/router.php';
        if (file_put_contents($router, self::routerScript()) === false) {
            self::removeTempFolder();
            self::fail('could not write the router script ' . $router);
        }

        $port = self::freePort();
        $log = self::$tempFolder . '/server.log';
        self::$server = proc_open(
            [PHP_BINARY, '-S', '127.0.0.1:' . $port, $router],
            [1 => ['file', $log, 'a'], 2 => ['file', $log, 'a']],
            $pipes,
            self::$tempFolder,
        );
        if (!is_resource(self::$server)) {
            self::removeTempFolder();
            self::fail("could not start PHP's built-in server on 127.0.0.1:{$port}");
        }

        $deadline = microtime(true) + 5.0;
        while (microtime(true) < $deadline) {
            $probe = @fsockopen('127.0.0.1', $port, $errno, $errstr, 0.2);
            if ($probe !== false) {
                fclose($probe);
                self::$baseUrl = 'http://127.0.0.1:' . $port . '/api/v4';
                return;
            }
            usleep(50_000);
        }
        self::stopServer();
        self::removeTempFolder();
        self::fail("PHP's built-in server on 127.0.0.1:{$port} did not accept a connection within 5 s");
    }

    public static function tearDownAfterClass(): void
    {
        self::stopServer();
        self::removeTempFolder();
    }

    #[Test]
    public function openIssuesReadsARealJsonList(): void
    {
        $issues = $this->makeClient()->openIssues('');

        self::assertSame([
            ['iid' => 7, 'title' => '[auto-alert] held:php:8.3:security_until'],
            ['iid' => 8, 'title' => '[auto-alert] held:laravel:12:latest_patch'],
        ], $issues);
        self::assertIsArray($issues[0]);
        self::assertSame(7, $issues[0]['iid']);
        self::assertSame('[auto-alert] held:php:8.3:security_until', $issues[0]['title']);
        self::assertIsArray($issues[1]);
        self::assertSame(8, $issues[1]['iid']);
        self::assertSame('[auto-alert] held:laravel:12:latest_patch', $issues[1]['title']);
    }

    #[Test]
    public function createIssueReadsARealJsonObject(): void
    {
        $issue = $this->makeClient()->createIssue('[auto-alert] held:x', 'held php 8.3: security_until', ['auto-alert']);

        self::assertIsArray($issue);
        self::assertSame(3, $issue['iid']);
    }

    #[Test]
    public function anErrorAnswerStillThrows(): void
    {
        try {
            $this->makeClient()->closeIssue(9);
            self::fail('expected a RuntimeException for a 404 answer');
        } catch (RuntimeException $e) {
            self::assertStringContainsString('404', $e->getMessage());
            self::assertStringNotContainsString(self::TOKEN, $e->getMessage());
        }
    }

    private function makeClient(): GitLabClient
    {
        return new GitLabClient(GitLabClient::streamTransport(), self::$baseUrl, self::PROJECT_ID, self::TOKEN);
    }

    /**
     * A free TCP port: bind to port 0, take the port the OS picked, and
     * close the socket again.
     */
    private static function freePort(): int
    {
        $socket = stream_socket_server('tcp://127.0.0.1:0', $errno, $errstr);
        if ($socket === false) {
            self::fail('could not bind a socket to find a free port: ' . $errstr);
        }
        $name = (string) stream_socket_get_name($socket, false);
        fclose($socket);

        return (int) substr($name, strrpos($name, ':') + 1);
    }

    private static function stopServer(): void
    {
        if (is_resource(self::$server)) {
            proc_terminate(self::$server);
            proc_close(self::$server);
        }
        self::$server = null;
    }

    private static function removeTempFolder(): void
    {
        if (self::$tempFolder === '') {
            return;
        }
        foreach (glob(self::$tempFolder . '/*') ?: [] as $file) {
            if (is_dir($file)) {
                rmdir($file);
            } else {
                unlink($file);
            }
        }
        if (is_dir(self::$tempFolder)) {
            rmdir(self::$tempFolder);
        }
        self::$tempFolder = '';
    }

    /**
     * The fake GitLab: a JSON list of two issues on GET, a created issue
     * on POST, and a JSON error object anywhere else.
     */
    private static function routerScript(): string
    {
        return <<<'PHP'
<?php

$path = (string) (parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/');
$method = (string) ($_SERVER['REQUEST_METHOD'] ?? 'GET');

header('Content-Type: application/json');

if ($method === 'GET' && str_ends_with($path, '/issues')) {
    echo json_encode([
        ['iid' => 7, 'title' => '[auto-alert] held:php:8.3:security_until'],
        ['iid' => 8, 'title' => '[auto-alert] held:laravel:12:latest_patch'],
    ]);
    return true;
}

if ($method === 'POST' && str_ends_with($path, '/issues')) {
    http_response_code(201);
    echo json_encode(['iid' => 3, 'title' => '[auto-alert] held:x']);
    return true;
}

http_response_code(404);
echo json_encode(['message' => ['404 Not Found']]);
return true;
PHP;
    }
}
