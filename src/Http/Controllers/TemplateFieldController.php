<?php

declare(strict_types=1);

namespace WorkPlanner\Http\Controllers;

use WorkPlanner\Contracts\AuthorizationInterface;
use WorkPlanner\Contracts\Http\RequestInterface;
use WorkPlanner\Contracts\Http\ResponseInterface;
use WorkPlanner\Contracts\SessionInterface;
use WorkPlanner\Contracts\ValidationExceptionInterface;
use WorkPlanner\Contracts\View\ViewFactoryInterface;

final class TemplateFieldController
{
    public function __construct(
        private readonly RequestInterface $request,
        private readonly ResponseInterface $response,
        private readonly ViewFactoryInterface $views,
        private readonly AuthorizationInterface $authorization,
        private readonly SessionInterface $session,
        /** @var \Closure(int): array<string, mixed>|null */
        private readonly \Closure $findTemplateProvider,
        /** @var \Closure(int): array<string, mixed>|null */
        private readonly \Closure $findFieldProvider,
        /** @return list<array<string, mixed>> */
        private readonly \Closure $listFieldsProvider,
        /** @var \Closure(int): float */
        private readonly \Closure $durationPercentTotalProvider,
        /** @return list<array<string, mixed>> */
        private readonly \Closure $listFieldTypesProvider,
        /** @var \Closure(array<string, mixed>): int */
        private readonly \Closure $createFieldProvider,
        /** @var \Closure(int, array<string, mixed>): int */
        private readonly \Closure $updateFieldProvider,
        /** @var \Closure(int): int */
        private readonly \Closure $deleteFieldProvider,
        /** @var \Closure(int, int): void */
        private readonly \Closure $moveFieldUpProvider,
        /** @var \Closure(int, int): void */
        private readonly \Closure $moveFieldDownProvider,
    ) {}

    public function index(int $templateId): void
    {
        $template = $this->requireTemplate($templateId);
        $fields = ($this->listFieldsProvider)($templateId);
        $durationTotal = ($this->durationPercentTotalProvider)($templateId);
        $fieldTypes = ($this->listFieldTypesProvider)();

        $this->views->render('templates.fields.index', [
            'title' => 'Field Builder - ' . $template['name'],
            'pageTitle' => 'Field Builder',
            'template' => $template,
            'fields' => $fields,
            'durationTotal' => $durationTotal,
            'fieldTypes' => $fieldTypes,
        ]);
    }

    public function create(int $templateId): void
    {
        if (!$this->authorization->can('templates.update')) {
            $this->response->redirect('/templates');

            return;
        }

        $template = $this->requireTemplate($templateId);

        $this->views->render('templates.fields.create', [
            'title' => 'Add Field - ' . $template['name'],
            'pageTitle' => 'Add Field',
            'template' => $template,
            'fieldTypes' => ($this->listFieldTypesProvider)(),
        ]);
    }

    public function store(int $templateId): void
    {
        if (!$this->authorization->can('templates.update')) {
            $this->response->redirect('/templates');

            return;
        }

        $this->requireTemplate($templateId);

        try {
            $data = $this->request->all();
            $data['template_id'] = $templateId;
            ($this->createFieldProvider)($data);
            $this->session->flash('success', 'Field added successfully.');
            $this->response->redirect("/templates/{$templateId}/fields");
        } catch (ValidationExceptionInterface $e) {
            $this->session->flash('errors', $e->getErrors());
            $this->session->flash('_old_input', $this->request->all());
            $this->response->redirect("/templates/{$templateId}/fields/create");
        }
    }

    public function edit(int $templateId, int $id): void
    {
        if (!$this->authorization->can('templates.update')) {
            $this->response->redirect('/templates');

            return;
        }

        $template = $this->requireTemplate($templateId);
        $field = $this->requireField($templateId, $id);

        $this->views->render('templates.fields.edit', [
            'title' => 'Edit Field - ' . $template['name'],
            'pageTitle' => 'Edit Field',
            'template' => $template,
            'field' => $field,
            'fieldTypes' => ($this->listFieldTypesProvider)(),
        ]);
    }

    public function update(int $templateId, int $id): void
    {
        if (!$this->authorization->can('templates.update')) {
            $this->response->redirect('/templates');

            return;
        }

        $this->requireTemplate($templateId);
        $this->requireField($templateId, $id);

        try {
            $data = $this->request->all();
            $data['template_id'] = $templateId;
            ($this->updateFieldProvider)($id, $data);
            $this->session->flash('success', 'Field updated successfully.');
            $this->response->redirect("/templates/{$templateId}/fields");
        } catch (ValidationExceptionInterface $e) {
            $this->session->flash('errors', $e->getErrors());
            $this->session->flash('_old_input', $this->request->all());
            $this->response->redirect("/templates/{$templateId}/fields/{$id}/edit");
        }
    }

    public function destroy(int $templateId, int $id): void
    {
        if (!$this->authorization->can('templates.update')) {
            $this->response->redirect('/templates');

            return;
        }

        $this->requireTemplate($templateId);
        $this->requireField($templateId, $id);

        try {
            ($this->deleteFieldProvider)($id);
            $this->session->flash('success', 'Field deleted successfully.');
        } catch (ValidationExceptionInterface $e) {
            $this->session->flash('error', $e->getMessage());
        }

        $this->response->redirect("/templates/{$templateId}/fields");
    }

    public function moveUp(int $templateId, int $id): void
    {
        if (!$this->authorization->can('templates.update')) {
            $this->response->redirect('/templates');

            return;
        }

        $this->requireTemplate($templateId);

        try {
            ($this->moveFieldUpProvider)($templateId, $id);
            $this->session->flash('success', 'Field order updated.');
        } catch (ValidationExceptionInterface $e) {
            $this->session->flash('error', $e->getMessage());
        }

        $this->response->redirect("/templates/{$templateId}/fields");
    }

    public function moveDown(int $templateId, int $id): void
    {
        if (!$this->authorization->can('templates.update')) {
            $this->response->redirect('/templates');

            return;
        }

        $this->requireTemplate($templateId);

        try {
            ($this->moveFieldDownProvider)($templateId, $id);
            $this->session->flash('success', 'Field order updated.');
        } catch (ValidationExceptionInterface $e) {
            $this->session->flash('error', $e->getMessage());
        }

        $this->response->redirect("/templates/{$templateId}/fields");
    }

    /**
     * @return array<string, mixed>
     */
    private function requireTemplate(int $templateId): array
    {
        if (!$this->authorization->can('templates.view')) {
            $this->response->redirect('/templates');
        }

        $template = ($this->findTemplateProvider)($templateId);
        if ($template === null) {
            $this->session->flash('error', 'Template not found.');
            $this->response->redirect('/templates');
        }

        return $template;
    }

    /**
     * @return array<string, mixed>
     */
    private function requireField(int $templateId, int $fieldId): array
    {
        $field = ($this->findFieldProvider)($fieldId);
        if ($field === null || (int) ($field['template_id'] ?? 0) !== $templateId) {
            $this->session->flash('error', 'Field not found.');
            $this->response->redirect("/templates/{$templateId}/fields");
        }

        return $field;
    }
}
