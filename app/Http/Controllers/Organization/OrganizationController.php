<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use App\Http\Requests\Organization\GetOrganizationByActivity;
use App\Http\Requests\Organization\GetOrganizationByBuild;
use App\Http\Requests\Organization\GetOrganizationById;
use App\Models\Organization;
use App\Repository\Organization\OrganizationRepositoryInterface;
use Symfony\Component\HttpFoundation\Response;

class OrganizationController extends Controller
{
    public function __construct(
        public OrganizationRepositoryInterface $organizationRepository,
    ) {
    }
    public function getOrganizationByBuild(GetOrganizationByBuild $request)
    {
        $buildId = $request->validated()['build_id'];

        return response()->json(
            $this->organizationRepository
                ->getOrgByBuild($buildId),
            Response::HTTP_OK
        );
    }

    public function getOrganizationByActivity(GetOrganizationByActivity $request)
    {
        $activityId = $request->validated()['activity_id'];

        return response()->json(
            $this->organizationRepository
                ->getOrgByAction($activityId),
            Response::HTTP_OK
        );
    }

    public function getOrganizationById(GetOrganizationById $request)
    {
        $orgId = $request->validated()['organization_id'];
        return response()->json(
            Organization::find($orgId),
            Response::HTTP_OK
        );
    }
}
