<?php

namespace RepoRangler\Cli\Commands;

use RepoRangler\Cli\CommandParser;
use RepoRangler\Cli\Config;
use RepoRangler\Cli\Request;

class PublishCommand
{
    public static function publish()
    {
        $scannerTypes = ['github', 'gitlab', 'vcs'];

        if (CommandParser::hasHelp()) {
            print("Example: publish --(repository|repo)=php --package-group=public --url=https://github.com/reporangler/lib-reporangler\n");
            print("  --(repository|repo)=php: The name of the repository that this package will be published into\n");
            print("  --package-group=public: The name of the package group that this package will be associated with\n");
            print("  --url=https://...: The url of the project from where to obtain packages from\n");
            print("  --scanner=(" . implode("|", $scannerTypes) . "): The type of repository scanner to use, must be one of the listed types\n\n");
            print("NOTE: It's true that not all packages come from a VCS, but at the moment, it's the only supported type\n");
            print("NOTE: The scanner will default to using the type coming from the url if you do not specify any, if the url is not github or gitlab, vcs will be used\n");
            die();
        }

        $repository = CommandParser::askArg(['repo', 'repository'], 'Enter the repository to publish to');
        $packageGroup = CommandParser::askArg('package-group', "Enter a package-group for repository '$repository' to publish to");
        $url = CommandParser::askArg('url', 'What is the url to scan for packages?');
        $scanner = CommandParser::getArg('scanner', false);

        if ($scanner === null) {
            $scanner = 'vcs';

            foreach ($scannerTypes as $type) {
                if (strpos($url, $type) !== false) {
                    $scanner = $type;
                }
            }
        }

        $endpoint = Config::getEndpoint($repository);

        $response = Request::post($endpoint, [
            'url' => $url,
            'type' => $scanner,
            'package_group' => $packageGroup,
        ]);

        foreach ($response as $package => $data) {
            print("Published Package: '$package' from '{$url}'\n");
            foreach (array_keys($data) as $version) {
                print("  - $version\n");
            }
        }
    }
}
