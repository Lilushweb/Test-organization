<?php

namespace App\Repository\Organization;

use App\Models\Organization;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Schema\Blueprint;

class OrganizationRepository implements OrganizationRepositoryInterface
{

    public function getOrgByBuild(int $buildId): Collection
    {
        return Organization::where('building_id', $buildId)->get();
    }

    public function getOrgByAction(int $activityId): Collection
    {
        return Organization::whereHas('activities', function ($query) use ($activityId) {
            $query->where('activities.id', $activityId);
        })->get();
    }
    public function searchByName(string $name): Collection
    {
        return Organization::where('name', 'ILIKE', "%{$name}%")->get();
    }
}