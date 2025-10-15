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

    /**
     * Поиск организаций по виду деятельности с учётом вложенных активностей
     *
     * @param string $activityName
     * @return Collection<Organization>
     */
    public function searchByActivityName(string $activityName): Collection;

    /**
     * Получить организации в радиусе от точки (lat/lng)
     *
     * @param float $lat Широта центра
     * @param float $lng Долгота центра
     * @param float $radius Радиус в км
     * @return Collection<Organization>
     */
    public function getOrganizationsInRadius(float $lat, float $lng, float $radius): Collection;
}
