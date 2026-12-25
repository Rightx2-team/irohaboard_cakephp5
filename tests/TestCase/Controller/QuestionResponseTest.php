<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use App\Controller\ContentsQuestionsController;
use App\Controller\EnquetesQuestionsController;
use Cake\Http\Response;
use Cake\Http\ServerRequest;
use Cake\TestSuite\TestCase;

class QuestionResponseTest extends TestCase
{
    public function testAddingAQuestionPreservesTheSaveRedirect(): void
    {
        foreach ([ContentsQuestionsController::class, EnquetesQuestionsController::class] as $class) {
            $response = (new Response())->withStatus(302)->withHeader('Location', '/saved');
            $controller = $this->getMockBuilder($class)
                ->setConstructorArgs([new ServerRequest()])
                ->onlyMethods(['adminEdit', 'render'])
                ->getMock();
            $controller->expects($this->once())->method('adminEdit')->with(5)->willReturn($response);
            $controller->expects($this->never())->method('render');

            $this->assertSame($response, $controller->adminAdd(5));
        }
    }

    public function testRecordActionPreservesTheSubmissionRedirect(): void
    {
        foreach ([ContentsQuestionsController::class, EnquetesQuestionsController::class] as $class) {
            $response = (new Response())->withStatus(302)->withHeader('Location', '/submitted');
            $controller = $this->getMockBuilder($class)
                ->setConstructorArgs([new ServerRequest()])
                ->onlyMethods(['index', 'render'])
                ->getMock();
            $controller->expects($this->once())->method('index')->with(5, 7)->willReturn($response);
            $controller->expects($this->never())->method('render');

            $this->assertSame($response, $controller->record(5, 7));
        }
    }
}
