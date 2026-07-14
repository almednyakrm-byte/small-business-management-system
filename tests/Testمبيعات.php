<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use GuzzleHttp\Psr7\Response;

class Testمبيعات extends TestCase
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

    public function testGetمبيعات()
    {
        $this->mockPDO->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM مبيعات')
            ->willReturn($this->createMock(\PDOStatement::class));

        $مبيعاتController = new مبيعاتController($this->mockPDO);
        $response = $مبيعاتController->getمبيعات($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testPostمبيعات()
    {
        $data = ['name' => 'Test مبيعات', 'price' => 10.99];
        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn($data);

        $this->mockPDO->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO مبيعات (name, price) VALUES (:name, :price)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $مبيعاتController = new مبيعاتController($this->mockPDO);
        $response = $مبيعاتController->postمبيعات($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(201, $response->getStatusCode());
    }

    public function testPutمبيعات()
    {
        $data = ['name' => 'Updated Test مبيعات', 'price' => 12.99];
        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn($data);

        $this->mockPDO->expects($this->once())
            ->method('prepare')
            ->with('UPDATE مبيعات SET name = :name, price = :price WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $مبيعاتController = new مبيعاتController($this->mockPDO);
        $response = $مبيعاتController->putمبيعات($this->request, $this->response, ['id' => 1]);

        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testDeleteمبيعات()
    {
        $this->mockPDO->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM مبيعات WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $مبيعاتController = new مبيعاتController($this->mockPDO);
        $response = $مبيعاتController->deleteمبيعات($this->request, $this->response, ['id' => 1]);

        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(204, $response->getStatusCode());
    }
}