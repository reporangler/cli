<?php

namespace RepoRangler\Cli\Commands;

use RepoRangler\Cli\CommandParser;
use RepoRangler\Cli\Config;
use RepoRangler\Cli\Request;

class PackageGroupCommands
{
    public static function listPackageGroup()
    {
        $endpoint = Config::getEndpoint('metadata');

        $response = Request::get("$endpoint/package-group");

        print("Package Groups: \n");
        if (!empty($response['data'])) {
            foreach ($response['data'] as $packageGroup) {
                print("  - {$packageGroup['name']}\n");
            }
        } else {
            print("  **EMPTY**\n");
        }
    }

    public static function createPackageGroup()
    {
        $packageGroup = CommandParser::askArg('name', 'Enter the name of a package group to create');

        $endpoint = Config::getEndpoint('metadata');

        Request::post("$endpoint/package-group", ['name' => $packageGroup]);

        print("The Package group '$packageGroup' was created successfully\n");
    }

    public static function deletePackageGroup()
    {
        $packageGroup = CommandParser::askArg('name', 'Enter the name of a package group to delete');

        $endpoint = Config::getEndpoint('metadata');

        // Bug fix: was /package-group/name/$packageGroup, should be /package-group/$packageGroup
        $response = Request::get("$endpoint/package-group/$packageGroup");

        Request::delete("$endpoint/package-group/{$response['id']}");

        print("The Package group '$packageGroup' was deleted successfully\n");
    }
}
