<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use App\Auth;

class TestAuth extends TestCase
{
    private $auth;
    private $request;
    private $response;

    protected function setUp(): void
    {
        $this->auth = new Auth();
        $this->request = $this->createMock(ServerRequestInterface::class);
        $this->response = $this->createMock(ResponseInterface::class);
    }

    public function testLoginSuccess()
    {
        // Mock database connection
        $dbMock = $this->createMock(\PDO::class);
        $dbMock->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM users WHERE username = :username AND password = :password')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->auth->setDatabase($dbMock);

        // Mock request data
        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn(['username' => 'test', 'password' => 'test']);

        // Test login
        $result = $this->auth->login($this->request, $this->response);

        // Assert session is set
        $this->assertTrue(isset($_SESSION['username']));
        $this->assertEquals('test', $_SESSION['username']);
    }

    public function testLoginFailure()
    {
        // Mock database connection
        $dbMock = $this->createMock(\PDO::class);
        $dbMock->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM users WHERE username = :username AND password = :password')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->auth->setDatabase($dbMock);

        // Mock request data
        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn(['username' => 'test', 'password' => 'wrong']);

        // Test login
        $result = $this->auth->login($this->request, $this->response);

        // Assert session is not set
        $this->assertFalse(isset($_SESSION['username']));
    }

    public function testRegisterSuccess()
    {
        // Mock database connection
        $dbMock = $this->createMock(\PDO::class);
        $dbMock->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO users (username, password) VALUES (:username, :password)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->auth->setDatabase($dbMock);

        // Mock request data
        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn(['username' => 'test', 'password' => 'test']);

        // Test register
        $result = $this->auth->register($this->request, $this->response);

        // Assert session is set
        $this->assertTrue(isset($_SESSION['username']));
        $this->assertEquals('test', $_SESSION['username']);
    }

    public function testRegisterFailure()
    {
        // Mock database connection
        $dbMock = $this->createMock(\PDO::class);
        $dbMock->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO users (username, password) VALUES (:username, :password)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->auth->setDatabase($dbMock);

        // Mock request data
        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn(['username' => '', 'password' => 'test']);

        // Test register
        $result = $this->auth->register($this->request, $this->response);

        // Assert session is not set
        $this->assertFalse(isset($_SESSION['username']));
    }
}