<?php

namespace RepoRangler\Cli;

class Config
{
    const FILE = __DIR__ . '/../.reporangler.config';
    const USER_AGENT = 'reporangler-cli';

    const DEFAULTS = [
        'endpoints' => [
            'auth' => 'http://auth.reporangler.localhost',
            'metadata' => 'http://metadata.reporangler.localhost',
            'php' => 'http://php.reporangler.localhost',
            'npm' => 'http://npm.reporangler.localhost',
            'storage' => 'http://storage.reporangler.localhost',
        ]
    ];

    public static $state = [];

    public static function read()
    {
        self::$state = file_exists(self::FILE)
            ? json_decode(file_get_contents(self::FILE), true)
            : self::DEFAULTS;
    }

    public static function write()
    {
        return file_put_contents(self::FILE, json_encode(self::$state, JSON_PRETTY_PRINT));
    }

    public static function getEndpoint($name = null)
    {
        if (empty(self::$state)) {
            die("State: Was empty\n");
        }

        if (!array_key_exists('endpoints', self::$state)) {
            die("State: Endpoints are not configured\n");
        }

        if ($name && !array_key_exists($name, self::$state['endpoints'])) {
            die("State: Endpoint '$name' does not exist\n");
        }

        return $name ? self::$state['endpoints'][$name] : self::$state['endpoints'];
    }

    public static function setToken($token)
    {
        self::$state['login_token'] = $token;
    }

    public static function getToken()
    {
        return array_key_exists('login_token', self::$state)
            ? self::$state['login_token']
            : null;
    }

    public static function setUserId($userId)
    {
        self::$state['user_id'] = $userId;
    }

    public static function getUserId()
    {
        return self::$state['user_id'];
    }
}
