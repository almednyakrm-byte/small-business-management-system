<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;

class Testالمشتريات extends TestCase
{
    private $request;
    private $response;
    private $pdo;

    protected function setUp(): void
    {
        $this->request = $this->createMock(ServerRequestInterface::class);
        $this->response = $this->createMock(ResponseInterface::class);
        $this->pdo = $this->createMock(\PDO::class);
    }

    public function testGetالمشتريات()
    {
        $stmt = $this->createMock(\PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with($this->equalTo([]));
        $stmt->expects($this->once())
            ->method('fetchAll')
            ->willReturn([
                ['id' => 1, 'name' => 'test'],
            ]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with($this->equalTo('SELECT * FROM المشتريات'))
            ->willReturn($stmt);

        $controller = new المشترياتController($this->pdo);
        $result = $controller->getالمشتريات($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $result);
        $this->assertEquals(200, $result->getStatusCode());
    }

    public function testPostالمشتريات()
    {
        $data = ['name' => 'test'];
        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn($data);

        $stmt = $this->createMock(\PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with($this->equalTo($data));
        $stmt->expects($this->once())
            ->method('rowCount')
            ->willReturn(1);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with($this->equalTo('INSERT INTO المشتريات (name) VALUES (:name)'))
            ->willReturn($stmt);

        $controller = new المشترياتController($this->pdo);
        $result = $controller->postالمشتريات($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $result);
        $this->assertEquals(201, $result->getStatusCode());
    }

    public function testPutالمشتريات()
    {
        $id = 1;
        $data = ['name' => 'test'];
        $this->request->expects($this->once())
            ->method('getAttribute')
            ->with($this->equalTo('id'))
            ->willReturn($id);
        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn($data);

        $stmt = $this->createMock(\PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with($this->equalTo(['id' => $id] + $data));
        $stmt->expects($this->once())
            ->method('rowCount')
            ->willReturn(1);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with($this->equalTo('UPDATE المشتريات SET name = :name WHERE id = :id'))
            ->willReturn($stmt);

        $controller = new المشترياتController($this->pdo);
        $result = $controller->putالمشتريات($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $result);
        $this->assertEquals(200, $result->getStatusCode());
    }

    public function testDeleteالمشتريات()
    {
        $id = 1;
        $this->request->expects($this->once())
            ->method('getAttribute')
            ->with($this->equalTo('id'))
            ->willReturn($id);

        $stmt = $this->createMock(\PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with($this->equalTo(['id' => $id]));
        $stmt->expects($this->once())
            ->method('rowCount')
            ->willReturn(1);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with($this->equalTo('DELETE FROM المشتريات WHERE id = :id'))
            ->willReturn($stmt);

        $controller = new المشترياتController($this->pdo);
        $result = $controller->deleteالمشتريات($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $result);
        $this->assertEquals(204, $result->getStatusCode());
    }
}