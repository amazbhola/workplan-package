<?php

declare(strict_types=1);

namespace WorkPlanner\Http\Controllers;

use WorkPlanner\Contracts\AuthorizationInterface;
use WorkPlanner\Contracts\Http\RequestInterface;
use WorkPlanner\Contracts\Http\ResponseInterface;
use WorkPlanner\Contracts\SessionInterface;
use WorkPlanner\Contracts\ValidationExceptionInterface;
use WorkPlanner\Contracts\View\ViewFactoryInterface;

final class ProjectActivityController
{
    public function __construct(
        private readonly RequestInterface $request,
        private readonly ResponseInterface $response,
        private readonly ViewFactoryInterface $views,
        private readonly AuthorizationInterface $authorization,
        private readonly SessionInterface $session,
        /** @var \Closure(int): array<string, mixed>|null */
        private readonly \Closure $findProjectProvider,
        /** @var \Closure(int, int): array<string, mixed>|null */
        private readonly \Closure $findActivityProvider,
        /** @var \Closure(int, int, array<string, mixed>): void */
        private readonly \Closure $updateProgressProvider,
    ) {}

    public function edit(int $projectId, int $id): void
    {
        if (!$this->authorization->can('projects.update')) {
            $this->response->redirect("/projects/{$projectId}");

            return;
        }

        $project = ($this->findProjectProvider)($projectId);
        if ($project === null) {
            $this->session->flash('error', 'Project not found.');
            $this->response->redirect('/projects');

            return;
        }

        $activity = ($this->findActivityProvider)($id, $projectId);
        if ($activity === null) {
            $this->session->flash('error', 'Activity not found.');
            $this->response->redirect("/projects/{$projectId}");

            return;
        }

        $this->views->render('projects.activities.edit', [
            'title' => 'Update Progress - Work Planner',
            'pageTitle' => 'Update Progress',
            'project' => $project,
            'activity' => $activity,
        ]);
    }

    public function update(int $projectId, int $id): void
    {
        if (!$this->authorization->can('projects.update')) {
            $this->response->redirect("/projects/{$projectId}");

            return;
        }

        try {
            ($this->updateProgressProvider)($id, $projectId, $this->request->all());
            $this->session->flash('success', 'Activity progress updated successfully.');
            $this->response->redirect("/projects/{$projectId}");
        } catch (ValidationExceptionInterface $e) {
            $this->session->flash('errors', $e->getErrors());
            $this->session->flash('_old_input', $this->request->all());
            $this->response->redirect("/projects/{$projectId}/activities/{$id}/edit");
        }
    }
}
