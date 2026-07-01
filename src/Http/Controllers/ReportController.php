<?php

declare(strict_types=1);

namespace WorkPlanner\Http\Controllers;

use WorkPlanner\Contracts\AuthorizationInterface;
use WorkPlanner\Contracts\Http\RequestInterface;
use WorkPlanner\Contracts\Http\ResponseInterface;
use WorkPlanner\Contracts\SessionInterface;
use WorkPlanner\Contracts\ValidationExceptionInterface;
use WorkPlanner\Contracts\View\ViewFactoryInterface;

final class ReportController
{
    public function __construct(
        private readonly RequestInterface $request,
        private readonly ResponseInterface $response,
        private readonly ViewFactoryInterface $views,
        private readonly AuthorizationInterface $authorization,
        private readonly SessionInterface $session,
        /** @var \Closure(): array<string, mixed> */
        private readonly \Closure $indexProvider,
        /** @var \Closure(int): array<string, mixed> */
        private readonly \Closure $projectSummaryProvider,
        /** @var \Closure(int): array<string, mixed> */
        private readonly \Closure $progressProvider,
        /** @var \Closure(int): array<string, mixed> */
        private readonly \Closure $criticalPathProvider,
        /** @var \Closure(int, int|null): array<string, mixed> */
        private readonly \Closure $upcomingMilestonesProvider,
    ) {}

    public function index(): void
    {
        if (!$this->authorization->can('reports.view')) {
            $this->response->redirect('/dashboard');

            return;
        }

        $data = ($this->indexProvider)();

        $this->views->render('reports.index', [
            'title' => 'Work Planner - Reports',
            'pageTitle' => 'Reports',
            'projects' => $data['projects'],
        ]);
    }

    public function summary(int $id): void
    {
        if (!$this->authorization->can('reports.view')) {
            $this->response->redirect('/dashboard');

            return;
        }

        try {
            $data = ($this->projectSummaryProvider)($id);
        } catch (ValidationExceptionInterface $e) {
            $this->session->flash('error', $e->getMessage());
            $this->response->redirect('/reports');

            return;
        }

        $this->views->render('reports.summary', [
            'title' => 'Project Summary Report',
            'pageTitle' => 'Project Summary Report',
            'project' => $data['project'],
            'stats' => $data['stats'],
            'generatedAt' => $data['generatedAt'],
        ]);
    }

    public function progress(int $id): void
    {
        if (!$this->authorization->can('reports.view')) {
            $this->response->redirect('/dashboard');

            return;
        }

        try {
            $data = ($this->progressProvider)($id);
        } catch (ValidationExceptionInterface $e) {
            $this->session->flash('error', $e->getMessage());
            $this->response->redirect('/reports');

            return;
        }

        $this->views->render('reports.progress', [
            'title' => 'Progress Report',
            'pageTitle' => 'Progress Report',
            'project' => $data['project'],
            'stats' => $data['stats'],
            'activities' => $data['activities'],
            'generatedAt' => $data['generatedAt'],
        ]);
    }

    public function criticalPath(int $id): void
    {
        if (!$this->authorization->can('reports.view')) {
            $this->response->redirect('/dashboard');

            return;
        }

        try {
            $data = ($this->criticalPathProvider)($id);
        } catch (ValidationExceptionInterface $e) {
            $this->session->flash('error', $e->getMessage());
            $this->response->redirect('/reports');

            return;
        }

        $this->views->render('reports.critical-path', [
            'title' => 'Critical Path Report',
            'pageTitle' => 'Critical Path Report',
            'project' => $data['project'],
            'activities' => $data['activities'],
            'dependencies' => $data['dependencies'],
            'generatedAt' => $data['generatedAt'],
        ]);
    }

    public function milestones(): void
    {
        if (!$this->authorization->can('reports.view')) {
            $this->response->redirect('/dashboard');

            return;
        }

        $days = $this->request->has('days')
            ? (int) $this->request->get('days')
            : 7;
        $rawProjectId = $this->request->get('project_id');
        $projectId = $rawProjectId !== null && $rawProjectId !== ''
            ? (int) $rawProjectId
            : null;

        try {
            $data = ($this->upcomingMilestonesProvider)($days, $projectId);
        } catch (ValidationExceptionInterface $e) {
            $this->session->flash('error', $e->getMessage());
            $this->response->redirect('/reports');

            return;
        }

        $indexData = ($this->indexProvider)();

        $this->views->render('reports.milestones', [
            'title' => 'Upcoming Milestones Report',
            'pageTitle' => 'Upcoming Milestones Report',
            'days' => $data['days'],
            'projectId' => $data['projectId'],
            'milestones' => $data['milestones'],
            'projects' => $indexData['projects'],
            'generatedAt' => $data['generatedAt'],
        ]);
    }
}
