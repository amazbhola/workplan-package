<?php

declare(strict_types=1);

namespace WorkPlanner\Http\Controllers;

use WorkPlanner\Contracts\AuthorizationInterface;
use WorkPlanner\Contracts\Http\RequestInterface;
use WorkPlanner\Contracts\Http\ResponseInterface;
use WorkPlanner\Contracts\SessionInterface;
use WorkPlanner\Contracts\ValidationExceptionInterface;
use WorkPlanner\Contracts\View\ViewFactoryInterface;

final class ProjectController
{
    public function __construct(
        private readonly RequestInterface $request,
        private readonly ResponseInterface $response,
        private readonly ViewFactoryInterface $views,
        private readonly AuthorizationInterface $authorization,
        private readonly SessionInterface $session,
        /** @var \Closure(int, int, string|null, bool): array<string, mixed> */
        private readonly \Closure $paginateProvider,
        /** @var \Closure(int): array<string, mixed>|null */
        private readonly \Closure $findWithRelationsProvider,
        /** @return list<array<string, mixed>> */
        private readonly \Closure $activitiesProvider,
        /** @return list<array<string, mixed>> */
        private readonly \Closure $workTypeOptionsProvider,
        /** @return list<array{id: int, name: string, work_type_id: int}> */
        private readonly \Closure $publishedTemplatesProvider,
        /** @var \Closure(int, bool): array<string, mixed>|null */
        private readonly \Closure $findProjectProvider,
        /** @var \Closure(array<string, mixed>): int */
        private readonly \Closure $createProvider,
        /** @var \Closure(int, array<string, mixed>): int */
        private readonly \Closure $updateProvider,
        /** @var \Closure(int): array<string, mixed>|null */
        private readonly \Closure $findProjectForScheduleProvider,
        /** @var \Closure(int): void */
        private readonly \Closure $generateScheduleProvider,
        /** @var \Closure(int): mixed */
        private readonly \Closure $ganttChartProvider,
        /** @var \Closure(mixed): array<string, mixed> */
        private readonly \Closure $ganttChartToArrayProvider,
        /** @var \Closure(int): void */
        private readonly \Closure $deleteProvider,
        /** @var \Closure(int): void */
        private readonly \Closure $restoreProvider,
    ) {}

    public function index(): void
    {
        $page = max(1, (int) $this->request->get('page', 1));
        $search = $this->request->get('search');
        $trashed = $this->request->get('trashed') === '1';
        $perPage = 10;

        $result = ($this->paginateProvider)(
            $page,
            $perPage,
            is_string($search) ? $search : null,
            $trashed
        );

        $this->views->render('projects.index', [
            'title' => 'Projects - Work Planner',
            'pageTitle' => 'Projects',
            'result' => $result,
            'search' => $search,
            'trashed' => $trashed,
        ]);
    }

    public function show(int $id): void
    {
        $project = ($this->findWithRelationsProvider)($id);
        if ($project === null) {
            $this->session->flash('error', 'Project not found.');
            $this->response->redirect('/projects');

            return;
        }

        $activities = ($this->activitiesProvider)($id);

        $this->views->render('projects.show', [
            'title' => $project['name'] . ' - Work Planner',
            'pageTitle' => $project['name'],
            'project' => $project,
            'activities' => $activities,
        ]);
    }

    public function create(): void
    {
        if (!$this->authorization->can('projects.create')) {
            $this->response->redirect('/projects');

            return;
        }

        $this->views->render('projects.create', [
            'title' => 'Create Project - Work Planner',
            'pageTitle' => 'Create Project',
            'workTypeOptions' => ($this->workTypeOptionsProvider)(),
            'publishedTemplates' => ($this->publishedTemplatesProvider)(),
        ]);
    }

    public function store(): void
    {
        if (!$this->authorization->can('projects.create')) {
            $this->response->redirect('/projects');

            return;
        }

        try {
            ($this->createProvider)($this->request->all());
            $this->session->flash('success', 'Project created successfully.');
            $this->response->redirect('/projects');
        } catch (ValidationExceptionInterface $e) {
            $this->session->flash('errors', $e->getErrors());
            $this->session->flash('_old_input', $this->request->all());
            $this->response->redirect('/projects/create');
        }
    }

    public function edit(int $id): void
    {
        if (!$this->authorization->can('projects.update')) {
            $this->response->redirect('/projects');

            return;
        }

        $project = ($this->findProjectProvider)($id, $this->request->get('trashed') === '1');
        if ($project === null) {
            $this->session->flash('error', 'Project not found.');
            $this->response->redirect('/projects');

            return;
        }

        $this->views->render('projects.edit', [
            'title' => 'Edit Project - Work Planner',
            'pageTitle' => 'Edit Project',
            'project' => $project,
            'workTypeOptions' => ($this->workTypeOptionsProvider)(),
            'publishedTemplates' => ($this->publishedTemplatesProvider)(),
        ]);
    }

    public function update(int $id): void
    {
        if (!$this->authorization->can('projects.update')) {
            $this->response->redirect('/projects');

            return;
        }

        try {
            ($this->updateProvider)($id, $this->request->all());
            $this->session->flash('success', 'Project updated successfully.');
            $this->response->redirect('/projects');
        } catch (ValidationExceptionInterface $e) {
            $this->session->flash('errors', $e->getErrors());
            $this->session->flash('_old_input', $this->request->all());
            $this->response->redirect("/projects/{$id}/edit");
        }
    }

    public function generateSchedule(int $id): void
    {
        if (!$this->authorization->can('projects.regenerate')) {
            $this->response->redirect('/projects');

            return;
        }

        if (($this->findProjectForScheduleProvider)($id) === null) {
            $this->session->flash('error', 'Project not found.');
            $this->response->redirect("/projects/{$id}");

            return;
        }

        try {
            ($this->generateScheduleProvider)($id);
            $this->session->flash('success', 'Schedule generated successfully.');
            $this->response->redirect("/projects/{$id}");
        } catch (ValidationExceptionInterface $e) {
            $message = $e->getMessage();
            $errors = $e->getErrors();
            $first = reset($errors);
            if (is_array($first) && isset($first[0])) {
                $message = (string) $first[0];
            }
            $this->session->flash('error', $message);
            $this->response->redirect("/projects/{$id}");
        }
    }

    public function gantt(int $id): void
    {
        $project = ($this->findWithRelationsProvider)($id);
        if ($project === null) {
            $this->session->flash('error', 'Project not found.');
            $this->response->redirect('/projects');

            return;
        }

        try {
            $chart = ($this->ganttChartProvider)($id);
            $ganttChart = ($this->ganttChartToArrayProvider)($chart);
        } catch (ValidationExceptionInterface $e) {
            $this->session->flash('error', $e->getMessage());
            $this->response->redirect("/projects/{$id}");

            return;
        }

        $this->views->render('projects.gantt', [
            'title' => $project['name'] . ' — Gantt - Work Planner',
            'pageTitle' => 'Gantt: ' . $project['name'],
            'project' => $project,
            'ganttChart' => $ganttChart,
        ]);
    }

    public function destroy(int $id): void
    {
        if (!$this->authorization->can('projects.delete')) {
            $this->response->redirect('/projects');

            return;
        }

        ($this->deleteProvider)($id);
        $this->session->flash('success', 'Project deleted successfully.');
        $this->response->redirect('/projects');
    }

    public function restore(int $id): void
    {
        if (!$this->authorization->can('projects.delete')) {
            $this->response->redirect('/projects');

            return;
        }

        try {
            ($this->restoreProvider)($id);
            $this->session->flash('success', 'Project restored successfully.');
        } catch (ValidationExceptionInterface $e) {
            $this->session->flash('error', $e->getMessage());
        }

        $this->response->redirect('/projects?trashed=1');
    }
}
