<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;

class ErrorController extends AppController
{
    /**
     * Keep error handling independent of application components.
     */
    public function initialize(): void
    {
    }

    /**
     * Skip application authentication and settings when displaying an error.
     */
    public function beforeFilter(EventInterface $event): void
    {
    }

    /**
     * Apply the error response headers and template path.
     */
    public function beforeRender(EventInterface $event): void
    {
        parent::beforeRender($event);
        $this->viewBuilder()->setTemplatePath('Error');
    }

    /**
     * Keep error-response cleanup independent of application filters.
     */
    public function afterFilter(EventInterface $event): void
    {
    }
}
