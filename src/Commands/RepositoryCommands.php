<?php

namespace RepoRangler\Cli\Commands;

use RepoRangler\Cli\CommandParser;
use RepoRangler\Cli\Config;
use RepoRangler\Cli\Request;

class RepositoryCommands
{
    public static function listRepository()
    {
        $endpoint = Config::getEndpoint('metadata');
        $response = Request::get("$endpoint/repository");

        print("List of Supported Repositories: \n");
        foreach ($response['data'] as $repo) {
            print("  - {$repo['name']}\n");
        }
    }

    public static function createRepository()
    {
        $repo = CommandParser::askArg('name', 'What is the name of the repository?');

        $endpoint = Config::getEndpoint('metadata');

        $response = Request::post("$endpoint/repository", ['name' => $repo]);

        print("Repository '{$response['name']}' was successfully created\n");
    }

    public static function updateRepository()
    {
        $from = CommandParser::askArg('from', 'What repository would you like to rename?');
        $to = CommandParser::askArg('to', 'What is the new name you\'d like to give to this repository?');

        $endpoint = Config::getEndpoint('metadata');

        try {
            $repo = Request::get("$endpoint/repository/$from");

            $response = Request::put("$endpoint/repository/{$repo['id']}", ['name' => $to]);
            print("Repository '{$repo['name']}' was renamed to '{$response['name']}' successfully\n");
        } catch (\Exception $e) {
            switch ($e->getCode()) {
                case 404:
                    die("The repository named '$from' was not found\n");
            }

            throw $e;
        }
    }

    public static function deleteRepository()
    {
        $repo = CommandParser::askArg('name', 'What is the name of the repository to delete?');

        $endpoint = Config::getEndpoint('metadata');

        try {
            $response = Request::get("$endpoint/repository/$repo");

            Request::delete("$endpoint/repository/{$response['id']}");
            print("Repository '{$response['name']}' was deleted successfully\n");
        } catch (\Exception $e) {
            switch ($e->getCode()) {
                case 404:
                    die("The repository named '$repo' was not found\n");
            }

            throw $e;
        }
    }
}
