<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use PDOStatement;

class Testمخازن extends TestCase
{
    private $pdo;
    private $stmt;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->stmt = $this->createMock(PDOStatement::class);
    }

    public function testGetمخازن()
    {
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM مخازن')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $this->stmt->expects($this->once())
            ->method('fetchAll')
            ->willReturn([['id' => 1, 'name' => 'مخزن 1']]);

        $result = $this->getمخازن($this->pdo);
        $this->assertEquals([['id' => 1, 'name' => 'مخزن 1']], $result);
    }

    public function testPostمخازن()
    {
        $data = ['name' => 'مخزن 2'];

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO مخازن (name) VALUES (:name)')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':name', $data['name']);

        $this->stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $this->pdo->expects($this->once())
            ->method('lastInsertId')
            ->willReturn(2);

        $result = $this->postمخازن($this->pdo, $data);
        $this->assertEquals(2, $result);
    }

    public function testPutمخازن()
    {
        $id = 1;
        $data = ['name' => 'مخزن 1 updated'];

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE مخازن SET name = :name WHERE id = :id')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':name', $data['name']);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':id', $id);

        $this->stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $result = $this->putمخازن($this->pdo, $id, $data);
        $this->assertEquals(true, $result);
    }

    public function testDeleteمخازن()
    {
        $id = 1;

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM مخازن WHERE id = :id')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':id', $id);

        $this->stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $result = $this->deleteمخازن($this->pdo, $id);
        $this->assertEquals(true, $result);
    }

    private function getمخازن(PDO $pdo)
    {
        $stmt = $pdo->prepare('SELECT * FROM مخازن');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    private function postمخازن(PDO $pdo, array $data)
    {
        $stmt = $pdo->prepare('INSERT INTO مخازن (name) VALUES (:name)');
        $stmt->bindParam(':name', $data['name']);
        $stmt->execute();
        return $pdo->lastInsertId();
    }

    private function putمخازن(PDO $pdo, int $id, array $data)
    {
        $stmt = $pdo->prepare('UPDATE مخازن SET name = :name WHERE id = :id');
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    private function deleteمخازن(PDO $pdo, int $id)
    {
        $stmt = $pdo->prepare('DELETE FROM مخازن WHERE id = :id');
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}