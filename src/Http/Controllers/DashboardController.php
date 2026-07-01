<?php

declare(strict_types=1);

namespace WorkPlanner\Http\Controllers;

use WorkPlanner\Contracts\AuthorizationInterface;
use WorkPlanner\Contracts\Http\RequestInterface;
use WorkPlanner\Contracts\Http\ResponseInterface;
use WorkPlanner\Contracts\View\ViewFactoryInterface;

final class DashboardController
{
    public function __construct(
        private readonly RequestInterface $request,
        private readonly ResponseInterface $response,
        private readonly ViewFactoryInterface $views,
        private readonly AuthorizationInterface $authorization,
        private readonly \Closure $overviewProvider,
    ) {}

    public function index(): void
    {
        $overview = ($this->overviewProvider)();

        $title = 'Work Planner - Dashboard';
        $pageTitle = 'Dashboard';

        $this->views->render('dashboard.index', [
            'title' => $title,
            'pageTitle' => $pageTitle,
            'overview' => $overview,
        ]);
    }
}
