<?php

declare(strict_types=1);

namespace WorkPlanner\Http\Controllers;

use WorkPlanner\Contracts\AuthorizationInterface;
use WorkPlanner\Contracts\Http\RequestInterface;
use WorkPlanner\Contracts\Http\ResponseInterface;
use WorkPlanner\Contracts\SessionInterface;
use WorkPlanner\Contracts\ValidationExceptionInterface;
use WorkPlanner\Contracts\View\ViewFactoryInterface;

final class CalendarController
{
    public function __construct(
        private readonly RequestInterface $request,
        private readonly ResponseInterface $response,
        private readonly ViewFactoryInterface $views,
        private readonly AuthorizationInterface $authorization,
        private readonly SessionInterface $session,
        /** @var \Closure(int, int, int|null): array<string, mixed> */
        private readonly \Closure $monthProvider,
        /** @return list<array<string, mixed>> */
        private readonly \Closure $projectsForFilterProvider,
    ) {}

    public function index(): void
    {
        if (!$this->authorization->can('projects.view')) {
            $this->response->redirect('/dashboard');

            return;
        }

        $year = $this->request->has('year')
            ? (int) $this->request->get('year')
            : (int) date('Y');
        $month = $this->request->has('month')
            ? (int) $this->request->get('month')
            : (int) date('n');
        $rawProjectId = $this->request->get('project_id');
        $projectId = $rawProjectId !== null && $rawProjectId !== ''
            ? (int) $rawProjectId
            : null;

        try {
            $calendarData = ($this->monthProvider)($year, $month, $projectId);
        } catch (ValidationExceptionInterface $e) {
            $this->session->flash('error', $e->getMessage());
            $this->response->redirect('/calendar');

            return;
        }

        $this->views->render('calendar.index', [
            'title' => 'Calendar - Work Planner',
            'pageTitle' => 'Calendar',
            'calendarData' => $calendarData,
            'projects' => ($this->projectsForFilterProvider)(),
        ]);
    }

    public function project(int $id): void
    {
        if (!$this->authorization->can('projects.view')) {
            $this->response->redirect('/dashboard');

            return;
        }

        $year = $this->request->has('year')
            ? (int) $this->request->get('year')
            : (int) date('Y');
        $month = $this->request->has('month')
            ? (int) $this->request->get('month')
            : (int) date('n');

        try {
            $calendarData = ($this->monthProvider)($year, $month, $id);
        } catch (ValidationExceptionInterface $e) {
            $this->session->flash('error', $e->getMessage());
            $this->response->redirect('/projects');

            return;
        }

        $project = $calendarData['project'] ?? null;
        $projectName = is_array($project) ? (string) ($project['name'] ?? 'Project') : 'Project';

        $this->views->render('calendar.index', [
            'title' => $projectName . ' — Calendar - Work Planner',
            'pageTitle' => 'Calendar: ' . $projectName,
            'calendarData' => $calendarData,
            'projects' => ($this->projectsForFilterProvider)(),
        ]);
    }
}
