<?php

namespace App\Repository\Organization;

use Illuminate\Database\Eloquent\Collection;
use App\Models\Organization;

interface OrganizationRepositoryInterface
{
    /**
     * Получить все организации по идентификатору здания.
     *
     * @param int $buildId Идентификатор здания
     * @return Collection<Organization> Коллекция организаций
     */
    public function getOrgByBuild(int $buildId): Collection;

    /**
     * Получить все организации, связанные с конкретной активностью.
     *
     * @param int $activityId Идентификатор активности
     * @return Collection<Organization> Коллекция моделей Organization
     */
    public function getOrgByAction(int $activityId): Collection;
    /**
     * Поиск организаций по частичному совпадению имени
     *
     * @param string $name
     * @return Collection<Organization>
     */
    public function searchByName(string $name): Collection;
}