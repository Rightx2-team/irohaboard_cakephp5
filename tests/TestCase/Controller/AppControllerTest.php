<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use App\Controller\AppController;
use App\Model\Entity\User;
use Authentication\Identity;
use Cake\Event\Event;
use Cake\Http\Exception\BadRequestException;
use Cake\Http\Exception\UnauthorizedException;
use Cake\Http\ServerRequest;
use Cake\TestSuite\TestCase;

class AppControllerTest extends TestCase
{
    public function testEntityIdentityIsPassedToTheViewAsAnArray(): void
    {
        $this->assertIdentityData(new User(['id' => 1, 'name' => 'Learner', 'role' => 'user']));
    }

    public function testArrayIdentityIsPassedToTheView(): void
    {
        $this->assertIdentityData(['id' => 1, 'name' => 'Learner', 'role' => 'user']);
    }

    public function testUserIdAcceptsIntegerAndDatabaseStringValues(): void
    {
        foreach ([1, '1'] as $id) {
            $request = (new ServerRequest())->withAttribute('identity', new Identity(['id' => $id]));
            $controller = new class ($request) extends AppController {
                public function userId(): int
                {
                    return $this->requireUserId();
                }
            };
            $this->assertSame(1, $controller->userId());
        }
    }

    public function testCompositeIdentifierIsRejected(): void
    {
        $request = (new ServerRequest())->withAttribute('identity', new Identity(['id' => ['invalid']]));
        $controller = new class ($request) extends AppController {
            public function userId(): int
            {
                return $this->requireUserId();
            }
        };

        $this->expectException(UnauthorizedException::class);
        $controller->userId();
    }

    public function testOrderIdsPreserveTheSubmittedOrder(): void
    {
        $request = (new ServerRequest())->withParsedBody(['id_list' => ['3', 1, '2']]);
        $controller = new class ($request) extends AppController {
            public function orderIds(): array
            {
                return $this->getOrderIds();
            }
        };

        $this->assertSame([3, 1, 2], $controller->orderIds());
    }

    public function testNestedOrderIdsAreRejected(): void
    {
        $request = (new ServerRequest())->withParsedBody(['id_list' => ['1', ['2']]]);
        $controller = new class ($request) extends AppController {
            public function orderIds(): array
            {
                return $this->getOrderIds();
            }
        };

        $this->expectException(BadRequestException::class);
        $controller->orderIds();
    }

    private function assertIdentityData(User|array $data): void
    {
        $request = new ServerRequest();
        $request->getSession()->write('Setting.app_dir', APP);
        $request = $request->withAttribute('identity', new Identity($data));
        $controller = new AppController($request);

        $controller->beforeFilter(new Event('Controller.beforeFilter', $controller));

        $this->assertSame(
            ['id' => 1, 'name' => 'Learner', 'role' => 'user'],
            $controller->viewBuilder()->getVar('loginedUser'),
        );
    }
}
