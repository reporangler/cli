<?php

namespace RepoRangler\Cli\Commands;

use RepoRangler\Cli\Config;
use RepoRangler\Cli\Request;

class HealthCheckCommand
{
    public static function healthCheck()
    {
        $list = Config::getEndpoint();

        foreach ($list as $service => $endpoint) {
            try {
                print("Checking '$service': ");
                $response = Request::get($endpoint);
                if (!empty($response) && array_key_exists('statusCode', $response)) {
                    print(($response['statusCode'] === 200 ? "OK" : "FAIL") . "\n");
                } else {
                    print("FAIL - Unknown reason\n");
                }
            } catch (\Exception $e) {
                print("FAIL - Exception Thrown, message = '" . $e->getMessage() . "'\n");
            }
        }
    }
}
