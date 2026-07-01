<?php

declare(strict_types=1);

namespace WorkPlanner\Contracts\Database;

interface ConnectionInterface
{
    /** @return list<array<string, mixed>> */
    public function fetchAll(string $sql, array $params = []): array;

    /** @return array<string, mixed>|null */
    public function fetchOne(string $sql, array $params = []): ?array;

    /** @param array<string, mixed> $data */
    public function insert(string $table, array $data): int;

    /** @param array<string, mixed> $data */
    public function update(string $table, array $data, int|string $id, string $key = 'id'): int;

    public function delete(string $table, int|string $id, string $key = 'id'): int;

    public function beginTransaction(): bool;

    public function commit(): bool;

    public function rollBack(): bool;

    public function inTransaction(): bool;

    public function transaction(callable $callback): mixed;
}
