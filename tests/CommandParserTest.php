<?php

namespace RepoRangler\Cli\Tests;

use PHPUnit\Framework\TestCase;
use RepoRangler\Cli\CommandParser;
use RepoRangler\Cli\Commands\HealthCheckCommand;
use RepoRangler\Cli\Commands\LoginCommand;
use RepoRangler\Cli\Commands\PackageGroupCommands;

class CommandParserTest extends TestCase
{
    protected function setUp()
    {
        parent::setUp();
        CommandParser::setArgList([]);
        CommandParser::registerCommands([
            'healthCheck' => [HealthCheckCommand::class, 'healthCheck'],
            'login' => [LoginCommand::class, 'login'],
            'createPackageGroup' => [PackageGroupCommands::class, 'createPackageGroup'],
        ]);
    }

    public function testMethodToCommandSimple()
    {
        $this->assertEquals('login', CommandParser::methodToCommand('login'));
    }

    public function testMethodToCommandTwoWords()
    {
        $this->assertEquals('health-check', CommandParser::methodToCommand('healthCheck'));
    }

    public function testMethodToCommandMultiWord()
    {
        $this->assertEquals('create-package-group', CommandParser::methodToCommand('createPackageGroup'));
    }

    public function testResolveCommandValid()
    {
        $result = CommandParser::resolveCommand('health-check');
        $this->assertEquals([HealthCheckCommand::class, 'healthCheck'], $result);
    }

    public function testResolveCommandLogin()
    {
        $result = CommandParser::resolveCommand('login');
        $this->assertEquals([LoginCommand::class, 'login'], $result);
    }

    public function testResolveCommandInvalid()
    {
        $this->assertNull(CommandParser::resolveCommand('nonexistent-xyz-abc'));
    }

    public function testExtractArgWithValue()
    {
        $result = CommandParser::extractArg('--name=value');
        $this->assertEquals('name', $result[0]);
        $this->assertEquals('value', $result[1]);
    }

    public function testExtractArgWithoutValue()
    {
        $result = CommandParser::extractArg('--flag');
        $this->assertEquals('flag', $result[0]);
        $this->assertNull($result[1]);
    }

    public function testGetArgFindsValue()
    {
        CommandParser::setArgList(['--user=chris', '--email=test@example.com']);
        $this->assertEquals('chris', CommandParser::getArg('user'));
    }

    public function testGetArgReturnsDefaultWhenMissing()
    {
        CommandParser::setArgList(['--other=value']);
        $this->assertNull(CommandParser::getArg('missing'));
    }

    public function testHasHelpReturnsTrueWhenPresent()
    {
        CommandParser::setArgList(['--help']);
        $this->assertTrue(CommandParser::hasHelp());
    }

    public function testHasHelpReturnsFalseWhenAbsent()
    {
        CommandParser::setArgList(['--name=test']);
        $this->assertFalse(CommandParser::hasHelp());
    }
}
