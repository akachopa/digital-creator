<?php

namespace App\Contracts;

use App\Models\Project;
use App\Models\Repository;

interface RepositoryProviderInterface
{
    public function getCode(): string;

    public function createRepository(Project $project, array $payload): Repository;

    public function createIssue(Repository $repository, array $payload): array;

    public function createPullRequest(Repository $repository, array $payload): array;
}
