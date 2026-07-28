<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\clientsController;
use App\Repository\clientsRepository;
use App\Service\clientsService;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;

class TestClients extends TestCase
{
    private $clientsController;
    private $clientsRepository;
    private $clientsService;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->clientsRepository = $this->createMock(clientsRepository::class);
        $this->clientsService = $this->createMock(clientsService::class);
        $this->clientsController = new clientsController($this->clientsRepository, $this->clientsService);
    }

    public function testGetClients()
    {
        $expectedResponse = ['clients' => []];
        $this->clientsRepository->expects($this->once())
            ->method('getAllClients')
            ->willReturn($expectedResponse);
        $response = $this->clientsController->getClients();
        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetClientById()
    {
        $clientId = 1;
        $expectedResponse = ['client' => []];
        $this->clientsRepository->expects($this->once())
            ->method('getClientById')
            ->with($clientId)
            ->willReturn($expectedResponse);
        $response = $this->clientsController->getClientById($clientId);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreateClient()
    {
        $clientData = ['name' => 'John Doe', 'email' => 'john@example.com'];
        $expectedResponse = ['client' => $clientData];
        $this->clientsService->expects($this->once())
            ->method('createClient')
            ->with($clientData)
            ->willReturn($expectedResponse);
        $response = $this->clientsController->createClient($clientData);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdateClient()
    {
        $clientId = 1;
        $clientData = ['name' => 'Jane Doe', 'email' => 'jane@example.com'];
        $expectedResponse = ['client' => $clientData];
        $this->clientsService->expects($this->once())
            ->method('updateClient')
            ->with($clientId, $clientData)
            ->willReturn($expectedResponse);
        $response = $this->clientsController->updateClient($clientId, $clientData);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDeleteClient()
    {
        $clientId = 1;
        $this->clientsRepository->expects($this->once())
            ->method('deleteClient')
            ->with($clientId);
        $response = $this->clientsController->deleteClient($clientId);
        $this->assertTrue($response);
    }
}



// App\Controller\clientsController.php

namespace App\Controller;

use App\Repository\clientsRepository;
use App\Service\clientsService;

class clientsController
{
    private $clientsRepository;
    private $clientsService;

    public function __construct(clientsRepository $clientsRepository, clientsService $clientsService)
    {
        $this->clientsRepository = $clientsRepository;
        $this->clientsService = $clientsService;
    }

    public function getClients()
    {
        return $this->clientsRepository->getAllClients();
    }

    public function getClientById($id)
    {
        return $this->clientsRepository->getClientById($id);
    }

    public function createClient($data)
    {
        return $this->clientsService->createClient($data);
    }

    public function updateClient($id, $data)
    {
        return $this->clientsService->updateClient($id, $data);
    }

    public function deleteClient($id)
    {
        return $this->clientsRepository->deleteClient($id);
    }
}