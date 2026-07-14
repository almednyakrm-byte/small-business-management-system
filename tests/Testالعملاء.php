<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\العملاءController;
use App\Repository\العملاءRepository;
use App\Entity\العملاء;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class Testالعملاء extends TestCase
{
    private $controller;
    private $repository;
    private $pdoMock;

    protected function setUp(): void
    {
        $this->pdoMock = $this->createMock('PDO');
        $this->repository = $this->createMock('App\Repository\العملاءRepository');
        $this->controller = new العملاءController($this->repository);
    }

    public function testGetAll()
    {
        $this->pdoMock->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM العملاء')
            ->willReturn($this->createMock('PDOStatement'));

        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([$this->createMock('App\Entity\العملاء')]);

        $response = $this->controller->getAll();
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testGetOne()
    {
        $id = 1;
        $this->pdoMock->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM العملاء WHERE id = ?', [$id])
            ->willReturn($this->createMock('PDOStatement'));

        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn($this->createMock('App\Entity\العملاء'));

        $response = $this->controller->getOne($id);
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testGetOneNotFound()
    {
        $id = 1;
        $this->pdoMock->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM العملاء WHERE id = ?', [$id])
            ->willReturn($this->createMock('PDOStatement'));

        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn(null);

        $this->expectException(NotFoundHttpException::class);
        $this->controller->getOne($id);
    }

    public function testCreate()
    {
        $data = ['name' => 'John Doe', 'email' => 'john@example.com'];
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO العملاء (name, email) VALUES (?, ?)')
            ->willReturn($this->createMock('PDOStatement'));

        $this->repository->expects($this->once())
            ->method('create')
            ->with($data)
            ->willReturn($this->createMock('App\Entity\العملاء'));

        $response = $this->controller->create($data);
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdate()
    {
        $id = 1;
        $data = ['name' => 'John Doe', 'email' => 'john@example.com'];
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('UPDATE العملاء SET name = ?, email = ? WHERE id = ?')
            ->willReturn($this->createMock('PDOStatement'));

        $this->repository->expects($this->once())
            ->method('update')
            ->with($id, $data)
            ->willReturn($this->createMock('App\Entity\العملاء'));

        $response = $this->controller->update($id, $data);
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testUpdateNotFound()
    {
        $id = 1;
        $data = ['name' => 'John Doe', 'email' => 'john@example.com'];
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('UPDATE العملاء SET name = ?, email = ? WHERE id = ?')
            ->willReturn($this->createMock('PDOStatement'));

        $this->repository->expects($this->once())
            ->method('update')
            ->with($id, $data)
            ->willReturn(null);

        $this->expectException(NotFoundHttpException::class);
        $this->controller->update($id, $data);
    }

    public function testDelete()
    {
        $id = 1;
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM العملاء WHERE id = ?')
            ->willReturn($this->createMock('PDOStatement'));

        $this->repository->expects($this->once())
            ->method('delete')
            ->with($id)
            ->willReturn(true);

        $response = $this->controller->delete($id);
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteNotFound()
    {
        $id = 1;
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM العملاء WHERE id = ?')
            ->willReturn($this->createMock('PDOStatement'));

        $this->repository->expects($this->once())
            ->method('delete')
            ->with($id)
            ->willReturn(false);

        $this->expectException(NotFoundHttpException::class);
        $this->controller->delete($id);
    }
}


This test file covers the following scenarios:

*   `testGetAll`: Tests the `getAll` method to retrieve all customers.
*   `testGetOne`: Tests the `getOne` method to retrieve a single customer by ID.
*   `testGetOneNotFound`: Tests the `getOne` method to handle a non-existent customer.
*   `testCreate`: Tests the `create` method to add a new customer.
*   `testUpdate`: Tests the `update` method to update an existing customer.
*   `testUpdateNotFound`: Tests the `update` method to handle a non-existent customer.
*   `testDelete`: Tests the `delete` method to remove a customer.
*   `testDeleteNotFound`: Tests the `delete` method to handle a non-existent customer.

Each test method uses the `createMock` method to create mock objects for the `PDO` and `العملاءRepository` classes. The mock objects are configured to return specific values or throw exceptions when certain methods are called. The test methods then call the corresponding methods on the `العملاءController` instance and assert that the expected responses are returned.