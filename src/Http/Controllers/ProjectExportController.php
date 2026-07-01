<?php

declare(strict_types=1);

namespace WorkPlanner\Http\Controllers;

use WorkPlanner\Contracts\AuthorizationInterface;
use WorkPlanner\Contracts\Http\ResponseInterface;
use WorkPlanner\Contracts\SessionInterface;
use WorkPlanner\Contracts\ValidationExceptionInterface;

final class ProjectExportController
{
    public function __construct(
        private readonly ResponseInterface $response,
        private readonly AuthorizationInterface $authorization,
        private readonly SessionInterface $session,
        /** @var \Closure(int): array<string, mixed>|null */
        private readonly \Closure $findProjectProvider,
        /** @var \Closure(int): string */
        private readonly \Closure $pdfExportProvider,
        /** @var \Closure(array<string, mixed>): string */
        private readonly \Closure $pdfFilenameProvider,
        /** @var \Closure(int): string */
        private readonly \Closure $excelExportProvider,
        /** @var \Closure(array<string, mixed>): string */
        private readonly \Closure $excelFilenameProvider,
        /** @var \Closure(string, string, string): void */
        private readonly \Closure $downloadProvider,
    ) {}

    public function pdf(int $id): void
    {
        if (!$this->authorization->can('projects.export')) {
            $this->response->redirect('/projects');

            return;
        }

        $project = ($this->findProjectProvider)($id);
        if ($project === null) {
            $this->session->flash('error', 'Project not found.');
            $this->response->redirect('/projects');

            return;
        }

        try {
            $content = ($this->pdfExportProvider)($id);
            $filename = ($this->pdfFilenameProvider)($project);
            ($this->downloadProvider)($content, 'application/pdf', $filename);
        } catch (ValidationExceptionInterface $e) {
            $this->session->flash('error', $e->getMessage());
            $this->response->redirect("/projects/{$id}");
        }
    }

    public function excel(int $id): void
    {
        if (!$this->authorization->can('projects.export')) {
            $this->response->redirect('/projects');

            return;
        }

        $project = ($this->findProjectProvider)($id);
        if ($project === null) {
            $this->session->flash('error', 'Project not found.');
            $this->response->redirect('/projects');

            return;
        }

        try {
            $content = ($this->excelExportProvider)($id);
            $filename = ($this->excelFilenameProvider)($project);
            ($this->downloadProvider)(
                $content,
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                $filename
            );
        } catch (ValidationExceptionInterface $e) {
            $this->session->flash('error', $e->getMessage());
            $this->response->redirect("/projects/{$id}");
        }
    }
}
