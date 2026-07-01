<?php

declare(strict_types=1);

namespace WorkPlanner\Http\Controllers;

use WorkPlanner\Contracts\AuthorizationInterface;
use WorkPlanner\Contracts\Http\RequestInterface;
use WorkPlanner\Contracts\Http\ResponseInterface;
use WorkPlanner\Contracts\SessionInterface;
use WorkPlanner\Contracts\ValidationExceptionInterface;
use WorkPlanner\Contracts\View\ViewFactoryInterface;

final class UserController
{
    public function __construct(
        private readonly RequestInterface $request,
        private readonly ResponseInterface $response,
        private readonly ViewFactoryInterface $views,
        private readonly AuthorizationInterface $authorization,
        private readonly SessionInterface $session,
        /** @var \Closure(int, int, string|null): array<string, mixed> */
        private readonly \Closure $paginateProvider,
        /** @return list<array<string, mixed>> */
        private readonly \Closure $assignableRolesProvider,
        /** @var \Closure(int): array<string, mixed>|null */
        private readonly \Closure $findUserProvider,
        /** @var \Closure(array<string, mixed>): int */
        private readonly \Closure $createProvider,
        /** @var \Closure(int, array<string, mixed>): int */
        private readonly \Closure $updateProvider,
        /** @var \Closure(int, array<string, mixed>): void */
        private readonly \Closure $resetPasswordProvider,
        /** @var \Closure(int): void */
        private readonly \Closure $toggleActiveProvider,
    ) {}

    public function index(): void
    {
        $page = max(1, (int) $this->request->get('page', 1));
        $search = $this->request->get('search');
        $perPage = 10;

        $result = ($this->paginateProvider)($page, $perPage, is_string($search) ? $search : null);

        $this->views->render('users.index', [
            'title' => 'Users - Work Planner',
            'pageTitle' => 'Users',
            'result' => $result,
            'search' => $search,
        ]);
    }

    public function create(): void
    {
        if (!$this->authorization->can('users.manage')) {
            $this->response->redirect('/users');

            return;
        }

        $this->views->render('users.create', [
            'title' => 'Create User - Work Planner',
            'pageTitle' => 'Create User',
            'roles' => ($this->assignableRolesProvider)(),
        ]);
    }

    public function store(): void
    {
        if (!$this->authorization->can('users.manage')) {
            $this->response->redirect('/users');

            return;
        }

        try {
            ($this->createProvider)($this->request->all());
            $this->session->flash('success', 'User created successfully.');
            $this->response->redirect('/users');
        } catch (ValidationExceptionInterface $e) {
            $this->session->flash('errors', $e->getErrors());
            $this->session->flash('_old_input', $this->request->all());
            $this->response->redirect('/users/create');
        }
    }

    public function edit(int $id): void
    {
        if (!$this->authorization->can('users.manage')) {
            $this->response->redirect('/users');

            return;
        }

        $user = ($this->findUserProvider)($id);
        if ($user === null) {
            $this->session->flash('error', 'User not found.');
            $this->response->redirect('/users');

            return;
        }

        $this->views->render('users.edit', [
            'title' => 'Edit User - Work Planner',
            'pageTitle' => 'Edit User',
            'user' => $user,
            'roles' => ($this->assignableRolesProvider)(),
        ]);
    }

    public function update(int $id): void
    {
        if (!$this->authorization->can('users.manage')) {
            $this->response->redirect('/users');

            return;
        }

        try {
            ($this->updateProvider)($id, $this->request->all());
            $this->session->flash('success', 'User updated successfully.');
            $this->response->redirect('/users');
        } catch (ValidationExceptionInterface $e) {
            $this->session->flash('errors', $e->getErrors());
            $this->session->flash('_old_input', $this->request->all());
            $this->response->redirect("/users/{$id}/edit");
        }
    }

    public function resetPasswordForm(int $id): void
    {
        if (!$this->authorization->can('users.manage')) {
            $this->response->redirect('/users');

            return;
        }

        $user = ($this->findUserProvider)($id);
        if ($user === null) {
            $this->session->flash('error', 'User not found.');
            $this->response->redirect('/users');

            return;
        }

        $this->views->render('users.reset-password', [
            'title' => 'Reset Password - Work Planner',
            'pageTitle' => 'Reset Password',
            'user' => $user,
        ]);
    }

    public function resetPassword(int $id): void
    {
        if (!$this->authorization->can('users.manage')) {
            $this->response->redirect('/users');

            return;
        }

        try {
            ($this->resetPasswordProvider)($id, $this->request->all());
            $this->session->flash('success', 'Password reset successfully.');
            $this->response->redirect('/users');
        } catch (ValidationExceptionInterface $e) {
            $this->session->flash('errors', $e->getErrors());
            $this->session->flash('_old_input', $this->request->all());
            $this->response->redirect("/users/{$id}/reset-password");
        }
    }

    public function toggleActive(int $id): void
    {
        if (!$this->authorization->can('users.manage')) {
            $this->response->redirect('/users');

            return;
        }

        try {
            $user = ($this->findUserProvider)($id);
            if ($user === null) {
                $this->session->flash('error', 'User not found.');
                $this->response->redirect('/users');

                return;
            }

            ($this->toggleActiveProvider)($id);
            $label = empty($user['is_active']) ? 'enabled' : 'disabled';
            $this->session->flash('success', "User {$label} successfully.");
        } catch (ValidationExceptionInterface $e) {
            $this->session->flash('error', $e->getMessage());
        }

        $this->response->redirect('/users');
    }
}
