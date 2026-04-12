<?php

use PHPUnit\Framework\TestCase;

class CommandTest extends TestCase
{
    public function testMethodToCommandSimple()
    {
        $this->assertEquals('login', Command::methodToCommand('login'));
    }

    public function testMethodToCommandTwoWords()
    {
        $this->assertEquals('health-check', Command::methodToCommand('healthCheck'));
    }

    public function testMethodToCommandMultiWord()
    {
        $this->assertEquals('create-package-group', Command::methodToCommand('createPackageGroup'));
    }

    public function testCommandToMethodValid()
    {
        Command::setArgList([]);
        $this->assertEquals('RepoRangler::healthCheck', Command::commandToMethod('health-check'));
    }

    public function testCommandToMethodLogin()
    {
        Command::setArgList([]);
        $this->assertEquals('RepoRangler::login', Command::commandToMethod('login'));
    }

    public function testCommandToMethodInvalid()
    {
        $this->assertNull(Command::commandToMethod('nonexistent-xyz-abc'));
    }

    public function testExtractArgWithValue()
    {
        $result = Command::extractArg('--name=value');
        $this->assertEquals('name', $result[0]);
        $this->assertEquals('value', $result[1]);
    }

    public function testExtractArgWithoutValue()
    {
        $result = Command::extractArg('--flag');
        $this->assertEquals('flag', $result[0]);
        $this->assertNull($result[1]);
    }

    public function testGetArgFindsValue()
    {
        Command::setArgList(['--user=chris', '--email=test@example.com']);
        $this->assertEquals('chris', Command::getArg('user'));
    }

    public function testGetArgReturnsDefaultWhenMissing()
    {
        Command::setArgList(['--other=value']);
        $this->assertNull(Command::getArg('missing'));
    }
}
