<?php

namespace RepoRangler\Cli;

use RepoRangler\Cli\Exceptions\RepoRanglerException;
use RepoRangler\Cli\Exceptions\ValidationException;
use RepoRangler\Cli\Exceptions\AlreadyExistsException;

class Request
{
    public static $statusCode = 500;

    private static function exec($method, $url, $data, $headers)
    {
        $curl = curl_init();

        if (empty($headers)) {
            $headers = self::getTokenHeaders();
        }

        $headers[] = 'Content-Type: application/json';

        $method = in_array($method, ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS']) ? $method : 'GET';

        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, $method);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_USERAGENT, Config::USER_AGENT);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

        if (!empty($data)) {
            curl_setopt($curl, CURLOPT_POST, true);
            curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
        }

        self::$statusCode = 500;

        $result = curl_exec($curl);

        $statusCode = self::$statusCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        curl_close($curl);

        if (!strlen($result)) {
            throw new \Exception('The api request returned an empty response');
        }

        $json = json_decode($result, true);

        switch (self::$statusCode) {
            case 200:
                return $json;

            case 401:
                throw new RepoRanglerException("Unauthorized", $json);

            case 404:
                throw new RepoRanglerException("The resource was not found ($statusCode)", $json);

            case 422:
                switch ($json['exception']) {
                    case 'Illuminate\Validation\ValidationException':
                        throw new ValidationException($json);

                    case 'Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException':
                        throw new AlreadyExistsException($json['message']);
                }
        }

        throw new RepoRanglerException("There was a generic unknown error ($statusCode)", $json);
    }

    public static function get($url, $headers = [])
    {
        return self::exec('GET', $url, null, $headers);
    }

    public static function post($url, $data, $headers = [])
    {
        return self::exec('POST', $url, $data, $headers);
    }

    public static function put($url, $data, $headers = [])
    {
        return self::exec('PUT', $url, $data, $headers);
    }

    public static function delete($url, $headers = [])
    {
        return self::exec('DELETE', $url, null, $headers);
    }

    public static function options($url, $headers = [])
    {
        return self::exec('OPTIONS', $url, null, $headers);
    }

    public static function getLoginHeaders($username, $password)
    {
        return [
            "reporangler-login-type: database",
            "reporangler-login-username: $username",
            "reporangler-login-password: $password",
        ];
    }

    public static function getTokenHeaders()
    {
        $token = Config::getToken();

        if (empty($token)) {
            die("Token was empty, you must login first\n");
        }

        return ["Authorization: Bearer {$token}"];
    }
}
