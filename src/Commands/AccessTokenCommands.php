<?php

namespace RepoRangler\Cli\Commands;

use RepoRangler\Cli\CommandParser;
use RepoRangler\Cli\Config;
use RepoRangler\Cli\Request;

class AccessTokenCommands
{
    public static function addAccessToken()
    {
        $username = CommandParser::getArg('username');
        $user_id = Config::getUserId();
        try {
            $user = UserCommands::getUserByUsername($username);
            $user_id = $user['id'];
        } catch (\Exception $e) { /* do nothing, just continue */ }

        $type = CommandParser::askArg('type', 'Enter a name for this token (e.g: github, gitlab, maven)');
        $token = CommandParser::askArg('token', 'Enter the token to assign');

        $endpoint = Config::getEndpoint('auth');

        $response = Request::post("$endpoint/access-token/$user_id", [
            'user_id' => $user_id,
            'type' => $type,
            'token' => $token,
        ]);

        if (empty($response)) {
            die("An unexpected empty response was returned\n");
        }

        if (!array_key_exists('type', $response) || $response['type'] !== $type) {
            die("The type of this response was not found, or not the requested type\n");
        }

        if (!array_key_exists('token', $response) || $response['token'] !== $token) {
            die("The token of this response was not found, or not the requested text\n");
        }

        print("Token '{$response['type']}' with key '{$response['token']}' was successfully created\n");
    }

    public static function listAccessToken()
    {
        $username = CommandParser::getArg('username');
        $user_id = Config::getUserId();
        try {
            $user = UserCommands::getUserByUsername($username);
            $user_id = $user['id'];
        } catch (\Exception $e) { /* do nothing, just continue */ }

        $endpoint = Config::getEndpoint('auth');

        $response = Request::get("$endpoint/access-token/$user_id");

        if (empty($response['data'])) {
            print("There were no tokens by this user to list\n");
            return;
        }

        print("The following tokens were found:\n");
        foreach ($response['data'] as $index => $token) {
            print("  " . ($index + 1) . ": {$token['type']}\n");
        }
    }

    public static function removeAccessToken()
    {
        $username = CommandParser::getArg('username');
        $user_id = Config::getUserId();
        try {
            $user = UserCommands::getUserByUsername($username);
            $user_id = $user['id'];
        } catch (\Exception $e) { /* do nothing, just continue */ }

        $endpoint = Config::getEndpoint('auth');

        $response = Request::get("$endpoint/access-token/$user_id");

        if (empty($response['data'])) {
            print("There were no tokens by this user to delete\n");
            return;
        }

        print("Please choose a token to delete:\n");
        foreach ($response['data'] as $index => $token) {
            print("  " . ($index + 1) . ": {$token['type']}\n");
        }
        $id = readline("Enter id: ");
        $id = intval($id);
        if ($id < 1) {
            die("The Id given was not a positive integer");
        }

        // Bug fix: was using $response[$id-1] but data is in $response['data']
        $tokenData = $response['data'][$id - 1];
        $deleteResponse = Request::delete("$endpoint/access-token/$user_id/{$tokenData['id']}");

        if (array_key_exists('deleted', $deleteResponse) && count($deleteResponse['deleted']) === 1) {
            $deleted = current($deleteResponse['deleted']);
            print("Token '{$deleted['type']}' with key '{$deleted['token']}' was successfully deleted\n");
        } else {
            print("Something went wrong, but the expected response was not found\n");
        }
    }
}
