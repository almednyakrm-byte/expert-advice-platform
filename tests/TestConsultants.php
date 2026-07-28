<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\ConsultantsController;
use App\Repository\ConsultantsRepository;
use App\Service\ConsultantsService;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class TestConsultants extends TestCase
{
    private $controller;
    private $repository;
    private $service;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock('PDO');
        $this->repository = $this->createMock(ConsultantsRepository::class);
        $this->service = $this->createMock(ConsultantsService::class);
        $this->controller = new ConsultantsController($this->repository, $this->service);
    }

    public function testGetConsultants()
    {
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([
                ['id' => 1, 'name' => 'John Doe'],
                ['id' => 2, 'name' => 'Jane Doe'],
            ]);

        $response = $this->controller->getConsultants();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(['consultants' => [
            ['id' => 1, 'name' => 'John Doe'],
            ['id' => 2, 'name' => 'Jane Doe'],
        ]], $response->getContent());
    }

    public function testGetConsultantNotFound()
    {
        $this->expectException(NotFoundHttpException::class);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->controller->getConsultant(1);
    }

    public function testGetConsultant()
    {
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(['id' => 1, 'name' => 'John Doe']);

        $response = $this->controller->getConsultant(1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(['consultant' => ['id' => 1, 'name' => 'John Doe']], $response->getContent());
    }

    public function testPostConsultant()
    {
        $this->service->expects($this->once())
            ->method('create')
            ->with(['name' => 'John Doe'])
            ->willReturn(['id' => 1, 'name' => 'John Doe']);

        $request = new Request([], [], ['consultant' => ['name' => 'John Doe']]);
        $response = $this->controller->postConsultant($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals(['consultant' => ['id' => 1, 'name' => 'John Doe']], $response->getContent());
    }

    public function testPutConsultant()
    {
        $this->service->expects($this->once())
            ->method('update')
            ->with(1, ['name' => 'John Doe'])
            ->willReturn(['id' => 1, 'name' => 'John Doe']);

        $request = new Request([], [], ['consultant' => ['name' => 'John Doe']]);
        $response = $this->controller->putConsultant(1, $request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(['consultant' => ['id' => 1, 'name' => 'John Doe']], $response->getContent());
    }

    public function testDeleteConsultant()
    {
        $this->service->expects($this->once())
            ->method('delete')
            ->with(1);

        $response = $this->controller->deleteConsultant(1);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}



// ConsultantsController.php

namespace App\Controller;

use App\Repository\ConsultantsRepository;
use App\Service\ConsultantsService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class ConsultantsController
{
    private $repository;
    private $service;

    public function __construct(ConsultantsRepository $repository, ConsultantsService $service)
    {
        $this->repository = $repository;
        $this->service = $service;
    }

    public function getConsultants()
    {
        $consultants = $this->repository->findAll();
        return new Response(json_encode(['consultants' => $consultants]));
    }

    public function getConsultant($id)
    {
        $consultant = $this->repository->find($id);
        if (!$consultant) {
            throw new NotFoundHttpException('Consultant not found');
        }
        return new Response(json_encode(['consultant' => $consultant]));
    }

    public function postConsultant(Request $request)
    {
        $consultant = $this->service->create($request->request->all());
        return new Response(json_encode(['consultant' => $consultant]), Response::HTTP_CREATED);
    }

    public function putConsultant($id, Request $request)
    {
        $consultant = $this->service->update($id, $request->request->all());
        return new Response(json_encode(['consultant' => $consultant]));
    }

    public function deleteConsultant($id)
    {
        $this->service->delete($id);
        return new Response('', Response::HTTP_NO_CONTENT);
    }
}