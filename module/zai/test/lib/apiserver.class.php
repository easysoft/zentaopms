<?php
/**
 * Local HTTP fixture for ZAI protocol tests. The real model and cURL transport are used.
 * Each instance owns an ephemeral loopback port and removes its files on shutdown.
 */
class zaiTestAPIServer
{
    public int $port;
    private $process;
    private string $requestsFile;
    private string $responseFile;
    private string $logFile;

    public function __construct()
    {
        $socket = stream_socket_server('tcp://127.0.0.1:0', $errno, $error);
        if(!$socket) throw new RuntimeException("Cannot reserve a ZAI fixture port: $error");
        $address = stream_socket_get_name($socket, false);
        $this->port = (int)substr(strrchr($address, ':'), 1);
        fclose($socket);

        $this->requestsFile = tempnam(sys_get_temp_dir(), 'zai-requests-');
        $this->responseFile = tempnam(sys_get_temp_dir(), 'zai-response-');
        $this->logFile      = tempnam(sys_get_temp_dir(), 'zai-server-');
        register_shutdown_function(array($this, 'stop'));

        $environment = array_merge(getenv(), array('ZAI_TEST_REQUESTS_FILE' => $this->requestsFile, 'ZAI_TEST_RESPONSE_FILE' => $this->responseFile));
        $descriptors = array(0 => array('file', '/dev/null', 'r'), 1 => array('file', $this->logFile, 'a'), 2 => array('file', $this->logFile, 'a'));
        $this->process = proc_open(array(PHP_BINARY, '-S', $address, __DIR__ . '/fixtures/zaiapi.php'), $descriptors, $pipes, __DIR__, $environment);
        if(!is_resource($this->process)) throw new RuntimeException('Cannot start the ZAI HTTP fixture.');

        for($attempt = 0; $attempt < 100; $attempt++)
        {
            if(!proc_get_status($this->process)['running']) break;
            $connection = @stream_socket_client('tcp://' . $address, $errno, $error, 0.05);
            if($connection)
            {
                fclose($connection);
                return;
            }
            usleep(20000);
        }
        throw new RuntimeException('ZAI HTTP fixture did not start: ' . file_get_contents($this->logFile));
    }

    public function setting(bool $legacy = false): object
    {
        $setting = (object)array('host' => '127.0.0.1', 'port' => $this->port, 'appID' => 'test-app');
        if($legacy)
        {
            $setting->token      = 'legacy-user-secret';
            $setting->adminToken = 'legacy-admin-secret';
        }
        else
        {
            $setting->apiKey = 'test-api-key';
        }
        return $setting;
    }

    public function respond($data, int $status = 200, string $location = ''): void
    {
        $responses = json_decode(file_get_contents($this->responseFile), true) ?: array();
        $responses[] = array('status' => $status, 'data' => $data, 'location' => $location);
        file_put_contents($this->responseFile, json_encode($responses), LOCK_EX);
    }

    public function requests(): array
    {
        return array_map(fn($line) => json_decode($line, true), file($this->requestsFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES));
    }

    public function reset(): void
    {
        file_put_contents($this->requestsFile, '');
        file_put_contents($this->responseFile, '');
    }

    public function stop(): void
    {
        if(is_resource($this->process))
        {
            proc_terminate($this->process);
            proc_close($this->process);
        }
        foreach(array($this->requestsFile, $this->responseFile, $this->logFile) as $file)
        {
            if(is_file($file)) unlink($file);
        }
    }
}
