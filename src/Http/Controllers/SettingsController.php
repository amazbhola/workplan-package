<?php

declare(strict_types=1);

namespace WorkPlanner\Http\Controllers;

use WorkPlanner\Contracts\AuthorizationInterface;
use WorkPlanner\Contracts\Http\RequestInterface;
use WorkPlanner\Contracts\Http\ResponseInterface;
use WorkPlanner\Contracts\SessionInterface;
use WorkPlanner\Contracts\ValidationExceptionInterface;
use WorkPlanner\Contracts\View\ViewFactoryInterface;

final class SettingsController
{
    public function __construct(
        private readonly RequestInterface $request,
        private readonly ResponseInterface $response,
        private readonly ViewFactoryInterface $views,
        private readonly AuthorizationInterface $authorization,
        private readonly SessionInterface $session,
        /** @var \Closure(): array<string, mixed> */
        private readonly \Closure $getUiStateProvider,
        /** @var \Closure(int, int, string|null): array<string, mixed> */
        private readonly \Closure $holidaysPaginateProvider,
        /** @var \Closure(array<string, mixed>): void */
        private readonly \Closure $updateCompanyProvider,
        /** @var \Closure(array<string, mixed>): void */
        private readonly \Closure $updateWorkingDaysProvider,
        /** @var \Closure(array<string, mixed>): void */
        private readonly \Closure $updateDefaultDurationProvider,
        /** @var \Closure(array<string, mixed>): void */
        private readonly \Closure $updateThemeProvider,
        /** @var \Closure(array<string, mixed>): int */
        private readonly \Closure $storeHolidayProvider,
        /** @var \Closure(int): void */
        private readonly \Closure $destroyHolidayProvider,
    ) {}

    public function index(): void
    {
        $state = ($this->getUiStateProvider)();
        $holidays = ($this->holidaysPaginateProvider)(1, 10, null);

        $this->views->render('settings.index', [
            'title' => 'Settings - Work Planner',
            'pageTitle' => 'Settings',
            'state' => $state,
            'holidays' => $holidays,
        ]);
    }

    public function updateCompany(): void
    {
        if (!$this->authorization->can('settings.manage')) {
            $this->response->redirect('/settings');

            return;
        }

        try {
            ($this->updateCompanyProvider)($this->request->all());
            $this->session->flash('success', 'Company information saved.');
        } catch (ValidationExceptionInterface $e) {
            $this->session->flash('errors', $e->getErrors());
            $this->session->flash('_old_input', $this->request->all());
        }

        $this->response->redirect('/settings#company');
    }

    public function updateWorkingDays(): void
    {
        if (!$this->authorization->can('settings.manage')) {
            $this->response->redirect('/settings');

            return;
        }

        try {
            ($this->updateWorkingDaysProvider)($this->request->all());
            $this->session->flash('success', 'Working days saved.');
        } catch (ValidationExceptionInterface $e) {
            $this->session->flash('errors', $e->getErrors());
            $this->session->flash('_old_input', $this->request->all());
        }

        $this->response->redirect('/settings#working-days');
    }

    public function updateDefaultDuration(): void
    {
        if (!$this->authorization->can('settings.manage')) {
            $this->response->redirect('/settings');

            return;
        }

        try {
            ($this->updateDefaultDurationProvider)($this->request->all());
            $this->session->flash('success', 'Default project duration saved.');
        } catch (ValidationExceptionInterface $e) {
            $this->session->flash('errors', $e->getErrors());
            $this->session->flash('_old_input', $this->request->all());
        }

        $this->response->redirect('/settings#default-duration');
    }

    public function updateTheme(): void
    {
        if (!$this->authorization->can('settings.manage')) {
            $this->response->redirect('/settings');

            return;
        }

        try {
            ($this->updateThemeProvider)($this->request->all());
            $this->session->flash('success', 'Theme preference saved.');
        } catch (ValidationExceptionInterface $e) {
            $this->session->flash('errors', $e->getErrors());
            $this->session->flash('_old_input', $this->request->all());
        }

        $this->response->redirect('/settings#theme');
    }

    public function storeHoliday(): void
    {
        if (!$this->authorization->can('settings.manage')) {
            $this->response->redirect('/settings');

            return;
        }

        try {
            ($this->storeHolidayProvider)($this->request->all());
            $this->session->flash('success', 'Holiday added.');
        } catch (ValidationExceptionInterface $e) {
            $this->session->flash('errors', $e->getErrors());
            $this->session->flash('_old_input', $this->request->all());
        }

        $this->response->redirect('/settings#holidays');
    }

    public function destroyHoliday(int $id): void
    {
        if (!$this->authorization->can('settings.manage')) {
            $this->response->redirect('/settings');

            return;
        }

        try {
            ($this->destroyHolidayProvider)($id);
            $this->session->flash('success', 'Holiday deleted.');
        } catch (ValidationExceptionInterface $e) {
            $this->session->flash('error', $e->getMessage());
        }

        $this->response->redirect('/settings#holidays');
    }
}
