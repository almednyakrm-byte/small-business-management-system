<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\المبيعاتController;
use App\Repository\المبيعاتRepository;
use App\Entity\المبيعات;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class Testالمبيعات extends TestCase
{
    private $controller;
    private $repository;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock('PDO');
        $this->repository = $this->createMock(المبيعاتRepository::class);
        $this->controller = new المبيعاتController($this->repository);
    }

    public function testGetAll()
    {
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([new المبيعات()]);

        $response = $this->controller->getAll();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testGetOne()
    {
        $id = 1;
        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn(new المبيعات());

        $response = $this->controller->getOne($id);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testCreate()
    {
        $data = ['name' => 'test'];
        $this->repository->expects($this->once())
            ->method('save')
            ->with(new المبيعات($data));

        $request = new Request([], [], [], [], [], json_encode($data));
        $response = $this->controller->create($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdate()
    {
        $id = 1;
        $data = ['name' => 'test'];
        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn(new المبيعات($data));
        $this->repository->expects($this->once())
            ->method('save')
            ->with(new المبيعات($data));

        $request = new Request([], [], [], [], [], json_encode($data));
        $response = $this->controller->update($id, $request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDelete()
    {
        $id = 1;
        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn(new المبيعات());

        $response = $this->controller->delete($id);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }
}



// المبيعاتController.php
namespace App\Controller;

use App\Repository\المبيعاتRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class المبيعاتController
{
    private $repository;

    public function __construct(المبيعاتRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAll()
    {
        return new Response($this->repository->findAll());
    }

    public function getOne($id)
    {
        return new Response($this->repository->find($id));
    }

    public function create(Request $request)
    {
        $data = json_decode($request->getContent(), true);
        $this->repository->save(new المبيعات($data));
        return new Response('', Response::HTTP_CREATED);
    }

    public function update($id, Request $request)
    {
        $data = json_decode($request->getContent(), true);
        $entity = $this->repository->find($id);
        $entity->setName($data['name']);
        $this->repository->save($entity);
        return new Response('', Response::HTTP_OK);
    }

    public function delete($id)
    {
        $this->repository->remove($this->repository->find($id));
        return new Response('', Response::HTTP_OK);
    }
}