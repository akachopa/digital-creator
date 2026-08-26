<?php

namespace App\Contracts;

use App\Models\Deployment;

interface DeploymentProviderInterface
{
    public function getCode(): string;

    public function deploy(Deployment $deployment): Deployment;

    public function rollback(Deployment $deployment): Deployment;

    public function healthCheck(string $url): bool;
}
