// File: TestSessions.php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\SessionsController;
use App\Repository\SessionsRepository;
use App\Entity\Session;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class TestSessions extends TestCase
{
    private $sessionsController;
    private $sessionsRepository;
    private $router;
    private $pdo;

    protected function setUp(): void
    {
        $this->sessionsRepository = $this->createMock(SessionsRepository::class);
        $this->router = $this->createMock(RouterInterface::class);
        $this->pdo = $this->createMock(\PDO::class);

        $this->sessionsController = new SessionsController(
            $this->sessionsRepository,
            $this->router,
            $this->pdo
        );
    }

    public function testGetSessions(): void
    {
        $this->sessionsRepository->expects($this->once())
            ->method('findAll')
            ->willReturn([new Session()]);

        $request = new Request();
        $response = $this->sessionsController->getSessions($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testCreateSession(): void
    {
        $session = new Session();
        $session->setName('Test Session');
        $session->setDescription('Test Description');

        $this->sessionsRepository->expects($this->once())
            ->method('save')
            ->with($this->equalTo($session));

        $request = new Request();
        $request->request->set('name', 'Test Session');
        $request->request->set('description', 'Test Description');

        $response = $this->sessionsController->createSession($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdateSession(): void
    {
        $session = new Session();
        $session->setId(1);
        $session->setName('Test Session');
        $session->setDescription('Test Description');

        $this->sessionsRepository->expects($this->once())
            ->method('find')
            ->with($this->equalTo(1))
            ->willReturn($session);

        $this->sessionsRepository->expects($this->once())
            ->method('save')
            ->with($this->equalTo($session));

        $request = new Request();
        $request->request->set('name', 'Updated Test Session');
        $request->request->set('description', 'Updated Test Description');

        $response = $this->sessionsController->updateSession($request, 1);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteSession(): void
    {
        $session = new Session();
        $session->setId(1);

        $this->sessionsRepository->expects($this->once())
            ->method('find')
            ->with($this->equalTo(1))
            ->willReturn($session);

        $this->sessionsRepository->expects($this->once())
            ->method('remove')
            ->with($this->equalTo($session));

        $request = new Request();
        $response = $this->sessionsController->deleteSession($request, 1);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}



// File: SessionsController.php

namespace App\Controller;

use App\Repository\SessionsRepository;
use App\Entity\Session;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\HttpFoundation\JsonResponse;

class SessionsController
{
    private $sessionsRepository;
    private $router;
    private $pdo;

    public function __construct(
        SessionsRepository $sessionsRepository,
        RouterInterface $router,
        \PDO $pdo
    ) {
        $this->sessionsRepository = $sessionsRepository;
        $this->router = $router;
        $this->pdo = $pdo;
    }

    public function getSessions(Request $request): Response
    {
        $sessions = $this->sessionsRepository->findAll();

        return new JsonResponse($sessions);
    }

    public function createSession(Request $request): Response
    {
        $session = new Session();
        $session->setName($request->request->get('name'));
        $session->setDescription($request->request->get('description'));

        $this->sessionsRepository->save($session);

        return new JsonResponse($session, Response::HTTP_CREATED);
    }

    public function updateSession(Request $request, int $id): Response
    {
        $session = $this->sessionsRepository->find($id);

        if (!$session) {
            return new JsonResponse(['error' => 'Session not found'], Response::HTTP_NOT_FOUND);
        }

        $session->setName($request->request->get('name'));
        $session->setDescription($request->request->get('description'));

        $this->sessionsRepository->save($session);

        return new JsonResponse($session);
    }

    public function deleteSession(Request $request, int $id): Response
    {
        $session = $this->sessionsRepository->find($id);

        if (!$session) {
            return new JsonResponse(['error' => 'Session not found'], Response::HTTP_NOT_FOUND);
        }

        $this->sessionsRepository->remove($session);

        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }
}