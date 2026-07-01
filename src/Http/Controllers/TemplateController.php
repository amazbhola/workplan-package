<?php

declare(strict_types=1);

namespace WorkPlanner\Http\Controllers;

use WorkPlanner\Contracts\AuthorizationInterface;
use WorkPlanner\Contracts\Http\RequestInterface;
use WorkPlanner\Contracts\Http\ResponseInterface;
use WorkPlanner\Contracts\SessionInterface;
use WorkPlanner\Contracts\ValidationExceptionInterface;
use WorkPlanner\Contracts\View\ViewFactoryInterface;

final class TemplateController
{
    public function __construct(
        private readonly RequestInterface $request,
        private readonly ResponseInterface $response,
        private readonly ViewFactoryInterface $views,
        private readonly AuthorizationInterface $authorization,
        private readonly SessionInterface $session,
        /** @var \Closure(int, int, string|null, bool, int|null): array<string, mixed> */
        private readonly \Closure $paginateProvider,
        /** @return list<array<string, mixed>> */
        private readonly \Closure $workTypeOptionsProvider,
        /** @var \Closure(array<string, mixed>): int */
        private readonly \Closure $createProvider,
        /** @var \Closure(int, array<string, mixed>): int */
        private readonly \Closure $updateProvider,
        /** @var \Closure(int): int */
        private readonly \Closure $deleteProvider,
        /** @var \Closure(int, bool): array<string, mixed>|null */
        private readonly \Closure $findProvider,
    ) {}

    public function index(): void
    {
        $page = max(1, (int) $this->request->get('page', 1));
        $search = $this->request->get('search');
        $trashed = $this->request->get('trashed') === '1';
        $workTypeId = $this->request->get('work_type_id');
        $workTypeFilter = is_numeric($workTypeId) ? (int) $workTypeId : null;
        $perPage = 10;

        $result = ($this->paginateProvider)(
            $page,
            $perPage,
            is_string($search) ? $search : null,
            $trashed,
            $workTypeFilter
        );

        $workTypeOptions = ($this->workTypeOptionsProvider)();

        $this->views->render('templates.index', [
            'title' => 'Templates - Work Planner',
            'pageTitle' => 'Templates',
            'result' => $result,
            'search' => $search,
            'trashed' => $trashed,
            'workTypeFilter' => $workTypeFilter,
            'workTypeOptions' => $workTypeOptions,
        ]);
    }

    public function create(): void
    {
        if (!$this->authorization->can('templates.create')) {
            $this->response->redirect('/templates');

            return;
        }

        $this->views->render('templates.create', [
            'title' => 'Create Template - Work Planner',
            'pageTitle' => 'Create Template',
            'workTypeOptions' => ($this->workTypeOptionsProvider)(),
        ]);
    }

    public function store(): void
    {
        if (!$this->authorization->can('templates.create')) {
            $this->response->redirect('/templates');

            return;
        }

        try {
            $data = $this->request->all();
            $userId = $this->authorization->id();
            if ($userId !== null) {
                $data['created_by'] = $userId;
            }

            ($this->createProvider)($data);
            $this->session->flash('success', 'Template created successfully.');
            $this->response->redirect('/templates');
        } catch (ValidationExceptionInterface $e) {
            $this->session->flash('errors', $e->getErrors());
            $this->session->flash('_old_input', $this->request->all());
            $this->response->redirect('/templates/create');
        }
    }

    public function edit(int $id): void
    {
        if (!$this->authorization->can('templates.update')) {
            $this->response->redirect('/templates');

            return;
        }

        $template = ($this->findProvider)($id, $this->request->get('trashed') === '1');
        if ($template === null) {
            $this->session->flash('error', 'Template not found.');
            $this->response->redirect('/templates');

            return;
        }

        $this->views->render('templates.edit', [
            'title' => 'Edit Template - Work Planner',
            'pageTitle' => 'Edit Template',
            'template' => $template,
            'workTypeOptions' => ($this->workTypeOptionsProvider)(),
        ]);
    }

    public function update(int $id): void
    {
        if (!$this->authorization->can('templates.update')) {
            $this->response->redirect('/templates');

            return;
        }

        try {
            ($this->updateProvider)($id, $this->request->all());
            $this->session->flash('success', 'Template updated successfully.');
            $this->response->redirect('/templates');
        } catch (ValidationExceptionInterface $e) {
            $this->session->flash('errors', $e->getErrors());
            $this->session->flash('_old_input', $this->request->all());
            $this->response->redirect("/templates/{$id}/edit");
        }
    }

    public function destroy(int $id): void
    {
        if (!$this->authorization->can('templates.delete')) {
            $this->response->redirect('/templates');

            return;
        }

        try {
            ($this->deleteProvider)($id);
            $this->session->flash('success', 'Template deleted successfully.');
        } catch (ValidationExceptionInterface $e) {
            $this->session->flash('error', $e->getMessage());
        }

        $this->response->redirect('/templates');
    }
}
