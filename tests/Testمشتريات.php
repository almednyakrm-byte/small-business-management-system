<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use GuzzleHttp\Psr7\Response;

class Testمشتريات extends TestCase
{
    private $mockPDO;
    private $request;
    private $response;

    protected function setUp(): void
    {
        $this->mockPDO = $this->createMock(\PDO::class);
        $this->request = $this->createMock(ServerRequestInterface::class);
        $this->response = $this->createMock(ResponseInterface::class);
    }

    public function testGetAllمشتريات()
    {
        $this->mockPDO->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM مشتريات')
            ->willReturn($this->createMock(\PDOStatement::class));

        $controller = new المشترياتController($this->mockPDO);
        $response = $controller->getAllمشتريات($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testGetمشترياتById()
    {
        $id = 1;
        $this->mockPDO->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM مشتريات WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $controller = new المشترياتController($this->mockPDO);
        $response = $controller->getمشترياتById($this->request, $this->response, $id);

        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testCreateمشتريات()
    {
        $data = ['name' => 'Test', 'price' => 10.99];
        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn($data);

        $this->mockPDO->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO مشتريات (name, price) VALUES (:name, :price)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $controller = new المشترياتController($this->mockPDO);
        $response = $controller->createمشتريات($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(201, $response->getStatusCode());
    }

    public function testUpdateمشتريات()
    {
        $id = 1;
        $data = ['name' => 'Test', 'price' => 10.99];
        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn($data);

        $this->mockPDO->expects($this->once())
            ->method('prepare')
            ->with('UPDATE مشتريات SET name = :name, price = :price WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $controller = new المشترياتController($this->mockPDO);
        $response = $controller->updateمشتريات($this->request, $this->response, $id);

        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testDeleteمشتريات()
    {
        $id = 1;
        $this->mockPDO->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM مشتريات WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $controller = new المشترياتController($this->mockPDO);
        $response = $controller->deleteمشتريات($this->request, $this->response, $id);

        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(204, $response->getStatusCode());
    }
}