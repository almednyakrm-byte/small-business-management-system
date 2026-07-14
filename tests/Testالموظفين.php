<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\الموظفينController;
use App\Repository\الموظفينRepository;
use App\Entity\الموظفين;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class Testالموظفين extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(mوظفينRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->entityManager->method('getRepository')->willReturn($this->repository);
        $this->controller = new الموظفينController($this->entityManager);
    }

    public function testGetAll()
    {
        $this->repository->method('findAll')->willReturn([
            new الموظفين(),
            new الموظفين(),
        ]);

        $response = $this->controller->getAll();

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertCount(2, $response->getContent());
    }

    public function testGetOne()
    {
        $id = 1;
        $this->repository->method('find')->willReturn(new الموظفين());

        $response = $this->controller->getOne($id);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($id, $response->getContent()->getId());
    }

    public function testGetOneNotFound()
    {
        $id = 1;
        $this->repository->method('find')->willReturn(null);

        $this->expectException(NotFoundHttpException::class);

        $this->controller->getOne($id);
    }

    public function testCreate()
    {
        $data = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
        ];

        $this->repository->method('save')->willReturn(new الموظفين());

        $response = $this->controller->create($data);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals($data['name'], $response->getContent()->getName());
    }

    public function testUpdate()
    {
        $id = 1;
        $data = [
            'name' => 'John Doe Updated',
            'email' => 'john@example.com',
        ];

        $this->repository->method('find')->willReturn(new الموظفين());
        $this->repository->method('save')->willReturn(new الموظفين());

        $response = $this->controller->update($id, $data);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($data['name'], $response->getContent()->getName());
    }

    public function testUpdateNotFound()
    {
        $id = 1;
        $data = [
            'name' => 'John Doe Updated',
            'email' => 'john@example.com',
        ];

        $this->repository->method('find')->willReturn(null);

        $this->expectException(NotFoundHttpException::class);

        $this->controller->update($id, $data);
    }

    public function testDelete()
    {
        $id = 1;

        $this->repository->method('find')->willReturn(new الموظفين());
        $this->repository->method('remove')->willReturn(null);

        $response = $this->controller->delete($id);

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeleteNotFound()
    {
        $id = 1;

        $this->repository->method('find')->willReturn(null);

        $this->expectException(NotFoundHttpException::class);

        $this->controller->delete($id);
    }
}



// App\Controller\الموظفينController.php

namespace App\Controller;

use App\Repository\الموظفينRepository;
use App\Entity\الموظفين;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class الموظفينController
{
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function getAll()
    {
        $repository = $this->entityManager->getRepository(الموظفين::class);
        $employees = $repository->findAll();

        return new Response(json_encode($employees));
    }

    public function getOne($id)
    {
        $repository = $this->entityManager->getRepository(الموظفين::class);
        $employee = $repository->find($id);

        if (!$employee) {
            throw new NotFoundHttpException('Employee not found');
        }

        return new Response(json_encode($employee));
    }

    public function create(Request $request)
    {
        $data = json_decode($request->getContent(), true);
        $employee = new الموظفين();
        $employee->setName($data['name']);
        $employee->setEmail($data['email']);

        $repository = $this->entityManager->getRepository(الموظفين::class);
        $repository->save($employee);

        return new Response('', Response::HTTP_CREATED);
    }

    public function update($id, Request $request)
    {
        $data = json_decode($request->getContent(), true);
        $repository = $this->entityManager->getRepository(الموظفين::class);
        $employee = $repository->find($id);

        if (!$employee) {
            throw new NotFoundHttpException('Employee not found');
        }

        $employee->setName($data['name']);
        $employee->setEmail($data['email']);

        $repository->save($employee);

        return new Response('', Response::HTTP_OK);
    }

    public function delete($id)
    {
        $repository = $this->entityManager->getRepository(الموظفين::class);
        $employee = $repository->find($id);

        if (!$employee) {
            throw new NotFoundHttpException('Employee not found');
        }

        $repository->remove($employee);

        return new Response('', Response::HTTP_NO_CONTENT);
    }
}