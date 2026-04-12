<?php

namespace RepoRangler\Cli\Commands;

use RepoRangler\Cli\CommandParser;
use RepoRangler\Cli\Config;
use RepoRangler\Cli\Request;
use RepoRangler\Cli\Exceptions\RepoRanglerException;

class UserCommands
{
    public static function listUser()
    {
        $endpoint = Config::getEndpoint('auth');

        $response = Request::get("$endpoint/user");

        print("User List: \n");
        if (!empty($response['data'])) {
            foreach ($response['data'] as $user) {
                print("  - {$user['username']}\n");
            }
        } else {
            print("** EMPTY **\n");
        }
    }

    public static function createUser()
    {
        $username = CommandParser::askArg(['user', 'username'], 'Enter Username');
        $email = CommandParser::askArg('email', 'Enter Email');
        $password = CommandParser::askArg('password', 'Enter Password');

        $endpoint = Config::getEndpoint('auth');

        Request::post("$endpoint/user", [
            'username' => $username,
            'email' => $email,
            'password' => $password,
        ]);

        print("The User was created successfully\n");
    }

    public static function deleteUser()
    {
        $username = CommandParser::askArg(['user', 'username'], 'Enter a username to delete');

        $user = self::getUserByUsername($username);

        $endpoint = Config::getEndpoint('auth');
        Request::delete("$endpoint/user/{$user['id']}");

        print("The user was deleted successfully\n");
    }

    public static function getUserByUsername($username)
    {
        if (empty($username)) {
            throw new \Exception("username was empty");
        }

        $endpoint = Config::getEndpoint('auth');

        return Request::get("$endpoint/user/$username");
    }

    public static function userInfo()
    {
        $username = CommandParser::getArg(['user', 'username']);

        if (!empty($username) && is_string($username)) {
            try {
                $response = self::getUserByUsername($username);
            } catch (RepoRanglerException $e) {
                die("The user with the username '$username' was not found\n");
            }
        } else {
            $user_id = Config::getUserId();
            $endpoint = Config::getEndpoint('auth');
            $response = Request::get("$endpoint/user/$user_id");
        }

        $is = [
            'admin' => $response['is_admin_user'] ? 'yes' : 'no',
            'rest' => $response['is_rest_user'] ? 'yes' : 'no'
        ];

        print("The user '{$response['username']}' was found:\n");
        print("  Username: {$response['username']}\n");
        print("  Email: {$response['email']}\n");
        print("  Type: \n");
        print("    Admin: {$is['admin']}\n");
        print("    Rest Access: {$is['rest']}\n");
        print("  Package Groups: \n");
        if (!empty($response['package_groups'])) {
            foreach ($response['package_groups'] as $name => $access) {
                $access = $access === "PACKAGE_GROUP_ADMIN" ? 'admin' : 'member';
                print("    $name: $access\n");
            }
        } else {
            print("    ** EMPTY **\n");
        }

        print("  Access Tokens: (TODO: hide if not your own tokens)\n");
        if (!empty($response['access_tokens'])) {
            foreach ($response['access_tokens'] as $token) {
                print("    {$token['type']}: {$token['token']}\n");
            }
        } else {
            print("    ** EMPTY **\n");
        }

        print("  Raw Capability List: (TODO: We should remove this eventually)\n");
        if (!empty($response['capability'])) {
            foreach ($response['capability'] as $cap) {
                $constraint = $cap['constraint'] !== null ? json_encode($cap['constraint']) : "No Constraints given";
                print("    {$cap['name']}: $constraint\n");
            }
        } else {
            print("    ** EMPTY **\n");
        }
        print("  Created At: {$response['created_at']}\n");
        print("  Updated At: {$response['updated_at']}\n");
    }
}
