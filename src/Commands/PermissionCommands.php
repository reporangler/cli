<?php

namespace RepoRangler\Cli\Commands;

use RepoRangler\Cli\CommandParser;
use RepoRangler\Cli\Config;
use RepoRangler\Cli\Request;
use RepoRangler\Cli\Exceptions\RepoRanglerException;

class PermissionCommands
{
    public static function joinPackageGroup()
    {
        $user = CommandParser::askArg('user', 'Enter a username to join the group');
        $group = CommandParser::askArg(['group', 'package-group'], 'Enter the package group to join');
        $repo = CommandParser::askArg(['repo', 'repository'], 'Enter the name of the repository to join');

        $fields = CommandParser::pluckArgs(['access' => null, 'admin' => null]);

        $data = [];

        $auth = Config::getEndpoint('auth');
        $metadata = Config::getEndpoint('metadata');

        try {
            $response = Request::get("$auth/user/$user");
            $data['user_id'] = $response['id'];
        } catch (\Exception $e) {
            throw new RepoRanglerException("The user '$user' does not exist\n");
        }

        try {
            $response = Request::get("$metadata/package-group/$group");
            $data['package_group_id'] = $response['id'];
        } catch (\Exception $e) {
            throw new RepoRanglerException("The package group '$group' does not exist\n");
        }

        try {
            $response = Request::get("$metadata/repository/$repo");
            $data['repository_id'] = $response['id'];
        } catch (\Exception $e) {
            throw new RepoRanglerException("The repository '$repo' does not exist\n");
        }

        if ($fields['access']) $data['access'] = $fields['access'];
        if ($fields['admin']) $data['admin'] = $fields['admin'];

        Request::post("$auth/permission/user/package-group/join", $data);

        $access = array_key_exists('admin', $data) ? "admin" : "normal access";

        print("Access to package group '$group' in repository '$repo' with $access level for user '$user' was granted\n");
    }

    public static function leavePackageGroup()
    {
        $user = CommandParser::askArg('user', 'Enter a username to leave the group');
        $group = CommandParser::askArg(['group', 'package-group'], 'Enter the package group to leave');
        $repo = CommandParser::askArg(['repo', 'repository'], 'Enter the name of the repository to leave');

        $data = [];

        $auth = Config::getEndpoint('auth');
        $metadata = Config::getEndpoint('metadata');

        try {
            $response = Request::get("$auth/user/$user");
            $data['user_id'] = $response['id'];
        } catch (\Exception $e) {
            throw new RepoRanglerException("The user '$user' does not exist\n");
        }

        try {
            $response = Request::get("$metadata/package-group/$group");
            $data['package_group_id'] = $response['id'];
        } catch (\Exception $e) {
            throw new RepoRanglerException("The package group '$group' does not exist\n");
        }

        try {
            $response = Request::get("$metadata/repository/$repo");
            $data['repository_id'] = $response['id'];
        } catch (\Exception $e) {
            throw new RepoRanglerException("The repository '$repo' does not exist\n");
        }

        Request::post("$auth/permission/user/package-group/leave", $data);

        print("Access to package group '$group' in repository '$repo' for user '$user' was removed\n");
    }

    public static function requestJoinPackageGroup()
    {
        print("request-join-package-group: This command is not yet implemented. Backend API support is required.\n");
    }

    public static function joinRepository()
    {
        $user = CommandParser::askArg('user', 'Enter a username to join the repository');
        $repo = CommandParser::askArg(['repo', 'repository'], 'Enter the name of the repository to join');

        $fields = CommandParser::pluckArgs(['access' => null, 'admin' => null]);

        $data = [];

        $auth = Config::getEndpoint('auth');
        $metadata = Config::getEndpoint('metadata');

        try {
            $response = Request::get("$auth/user/$user");
            $data['user_id'] = $response['id'];
        } catch (\Exception $e) {
            throw new RepoRanglerException("The user '$user' does not exist\n");
        }

        try {
            $response = Request::get("$metadata/repository/$repo");
            $data['repository_id'] = $response['id'];
        } catch (\Exception $e) {
            throw new RepoRanglerException("The repository '$repo' does not exist\n");
        }

        if ($fields['access']) $data['access'] = $fields['access'];
        if ($fields['admin']) $data['admin'] = $fields['admin'];

        Request::post("$auth/permission/user/repository/join", $data);

        $access = array_key_exists('admin', $data) ? "admin" : "normal access";

        print("Access to repository '$repo' with $access level for user '$user' was granted\n");
    }

    public static function leaveRepository()
    {
        $user = CommandParser::askArg('user', 'Enter a username to leave the repository');
        $repo = CommandParser::askArg(['repo', 'repository'], 'Enter the name of the repository to leave');

        $data = [];

        $auth = Config::getEndpoint('auth');
        $metadata = Config::getEndpoint('metadata');

        try {
            $response = Request::get("$auth/user/$user");
            $data['user_id'] = $response['id'];
        } catch (\Exception $e) {
            throw new RepoRanglerException("The user '$user' does not exist\n");
        }

        try {
            $response = Request::get("$metadata/repository/$repo");
            $data['repository_id'] = $response['id'];
        } catch (\Exception $e) {
            throw new RepoRanglerException("The repository '$repo' does not exist\n");
        }

        Request::post("$auth/permission/user/repository/leave", $data);

        print("Access to repository '$repo' for user '$user' was removed\n");
    }

    public static function requestRepository()
    {
        print("request-repository: This command is not yet implemented. Backend API support is required.\n");
    }

    public static function protectPackageGroup()
    {
        $group = CommandParser::askArg(['group', 'package-group', 'name'], 'Enter the package group name to protect');

        $metadata = Config::getEndpoint('metadata');

        $response = Request::get("$metadata/package-group/$group");

        Request::put("$metadata/package-group/{$response['id']}", ['protected' => true]);

        print("Package group '$group' is now protected\n");
    }

    public static function unprotectPackageGroup()
    {
        $group = CommandParser::askArg(['group', 'package-group', 'name'], 'Enter the package group name to unprotect');

        $metadata = Config::getEndpoint('metadata');

        $response = Request::get("$metadata/package-group/$group");

        Request::put("$metadata/package-group/{$response['id']}", ['protected' => false]);

        print("Package group '$group' is now unprotected\n");
    }

    public static function protectRepository()
    {
        print("protect-repository: This command is not yet implemented. Backend API support is required.\n");
    }

    public static function unprotectRepository()
    {
        print("unprotect-repository: This command is not yet implemented. Backend API support is required.\n");
    }
}
