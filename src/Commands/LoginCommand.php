<?php

namespace RepoRangler\Cli\Commands;

use RepoRangler\Cli\CommandParser;
use RepoRangler\Cli\Config;
use RepoRangler\Cli\Request;

class LoginCommand
{
    public static function login()
    {
        $username = CommandParser::askArg(['user', 'username'], 'Enter Username');
        $password = CommandParser::askArg('password', 'Enter Password');

        try {
            $endpoint = Config::getEndpoint('auth');
            $headers = Request::getLoginHeaders($username, $password);
            $response = Request::get("$endpoint/login/api", $headers);

            if (array_key_exists('token', $response)) {
                Config::setToken($response['token']);
                Config::setUserId($response['id']);
                print("Login was successful, token: {$response['token']}\n");
            } else {
                print("Login has failed\n");
            }
        } catch (\Exception $e) {
            print("Login was not successful: " . $e->getMessage() . "\n");
        }
    }
}
