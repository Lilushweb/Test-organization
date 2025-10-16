<?php

namespace App\Repository\Organization;

use App\Models\Organization;
use App\Models\Activity;
use Illuminate\Database\Eloquent\Collection;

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
    public function searchByActivityName(string $activityName): Collection
    {
        $activity = Activity::where('name', $activityName)->first();

        if (!$activity) {
            return collect();
        }

        $activityIds = array_merge([$activity->id], $activity->allChildrenIds());

        return Organization::whereHas('activities', function ($query) use ($activityIds) {
            $query->whereIn('activities.id', $activityIds);
        })->get();
    }

    public function getOrganizationsInRadius(float $lat, float $lng, float $radius): Collection
    {
        return Organization::query()
            ->join('buildings', 'organizations.building_id', '=', 'buildings.id')
            ->select('organizations.*', 'buildings.latitude', 'buildings.longitude')
            ->selectRaw("(6371 * acos(
            cos(radians(?)) *
            cos(radians(buildings.latitude)) *
            cos(radians(buildings.longitude) - radians(?)) +
            sin(radians(?)) *
            sin(radians(buildings.latitude))
        )) AS distance", [$lat, $lng, $lat])
            ->whereNotNull('buildings.latitude')
            ->whereNotNull('buildings.longitude')
            ->whereRaw("(6371 * acos(
            cos(radians(?)) *
            cos(radians(buildings.latitude)) *
            cos(radians(buildings.longitude) - radians(?)) +
            sin(radians(?)) *
            sin(radians(buildings.latitude))
        )) <= ?", [$lat, $lng, $lat, $radius])
            ->orderBy('distance')
            ->get();
    }
}