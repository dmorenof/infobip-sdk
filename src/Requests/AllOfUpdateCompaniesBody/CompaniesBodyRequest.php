<?php

declare(strict_types=1);

namespace InfobipSDK\Requests\AllOfUpdateCompaniesBody;

final class CompaniesBodyRequest extends \SDKGenerator\Runtime\DTO
{
    /**
     * List of companies.
     */
    public \InfobipSDK\Collections\AllOfUpdateCompaniesBody\CompaniesBodyCompaniesCollection $companies;
}
