<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use App\Http\Requests\Organization\GetOrganizationByActivity;
use App\Http\Requests\Organization\GetOrganizationByActivityName;
use App\Http\Requests\Organization\GetOrganizationByBuild;
use App\Http\Requests\Organization\GetOrganizationById;
use App\Http\Requests\Organization\GetOrganizationByName;
use App\Http\Requests\Organization\GetOrganizationsInRadius;
use App\Models\Organization;
use App\Repository\Organization\OrganizationRepositoryInterface;
use PhpParser\Node\Expr\FuncCall;
use Symfony\Component\HttpFoundation\Response;

/**
 * @OA\Tag(
 *     name="Organizations",
 *     description="Методы для работы с организациями"
 * )
 */
class OrganizationController extends Controller
{
    public function __construct(
        public OrganizationRepositoryInterface $organizationRepository,
    ) {
    }
    /**
     * @OA\Get(
     *     path="/api/v1/organizations/by-building",
     *     summary="Получить организации по зданию",
     *     tags={"Organizations"},
     *     @OA\Parameter(
     *         name="build_id",
     *         in="query",
     *         required=true,
     *         description="ID здания",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Список организаций по зданию",
     *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Organization"))
     *     ),
     *     @OA\Response(response=404, description="Организации не найдены")
     * )
     */
    public function getOrganizationByBuild(GetOrganizationByBuild $request)
    {
        $buildId = $request->validated()['build_id'];

        return response()->json(
            $this->organizationRepository
                ->getOrgByBuild($buildId),
            Response::HTTP_OK
        );
    }
    /**
     * @OA\Get(
     *     path="/api/v1/organizations/by-activity-id",
     *     summary="Получить организации по ID вида деятельности",
     *     tags={"Organizations"},
     *     @OA\Parameter(
     *         name="activity_id",
     *         in="query",
     *         required=true,
     *         description="ID вида деятельности",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Список организаций по виду деятельности",
     *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Organization"))
     *     ),
     *     @OA\Response(response=404, description="Организации не найдены")
     * )
     */
    public function getOrganizationByActivity(GetOrganizationByActivity $request)
    {
        $activityId = $request->validated()['activity_id'];

        return response()->json(
            $this->organizationRepository
                ->getOrgByAction($activityId),
            Response::HTTP_OK
        );
    }
    /**
     * @OA\Get(
     *     path="/api/organizations/{id}",
     *     summary="Получить организацию по ID",
     *     tags={"Organizations"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID организации",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Успешный ответ с данными организации"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Организация не найдена"
     *     )
     * )
     */
    public function getOrganizationById(GetOrganizationById $request)
    {
        $orgId = $request->validated()['organization_id'];
        return response()->json(
            Organization::find($orgId),
            Response::HTTP_OK
        );
    }
    /**
     * @OA\Get(
     *     path="/api/v1/organization/by-name",
     *     summary="Поиск организации по названию",
     *     description="Ищет организации по частичному совпадению имени",
     *     tags={"Organizations"},
     *     @OA\Parameter(
     *         name="name",
     *         in="query",
     *         description="Название организации (частичное совпадение)",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Найденные организации",
     *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Organization"))
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Организации не найдены"
     *     )
     * )
     */
    public function getOrganizationByName(GetOrganizationByName $request)
    {
        $orgName = $request->validated()['name'];

        $organizations = $this->organizationRepository->searchByName($orgName);

        if ($organizations->isEmpty()) {
            return response()->json([
                'status' => Response::HTTP_NOT_FOUND,
                'message' => 'Organizations not found'
            ], Response::HTTP_NOT_FOUND);
        }

        return response()->json(
            $organizations,
            Response::HTTP_OK
        );
    }
    /**
     * @OA\Get(
     *     path="/api/v1/organizations/by-activity-name",
     *     summary="Поиск организаций по названию вида деятельности",
     *     tags={"Organizations"},
     *     @OA\Parameter(
     *         name="activity_name",
     *         in="query",
     *         required=true,
     *         description="Название вида деятельности (например, Еда)",
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Организации по виду деятельности",
     *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Organization"))
     *     ),
     *     @OA\Response(response=404, description="Организации не найдены")
     * )
     */
    public function getByActivity(GetOrganizationByActivityName $request)
    {
        $activityName = $request->validated()['activity_name'];
        $organizations = $this->organizationRepository->searchByActivityName($activityName);

        if ($organizations->isEmpty()) {
            return response()->json([
                'status' => Response::HTTP_NOT_FOUND,
                'message' => 'Organizations not found'
            ], Response::HTTP_NOT_FOUND);
        }

        return response()->json($organizations, Response::HTTP_OK);
    }
/**
     * @OA\Get(
     *     path="/api/v1/organizations/in-radius",
     *     summary="Получить организации в радиусе точки",
     *     tags={"Organizations"},
     *     @OA\Parameter(
     *         name="lat",
     *         in="query",
     *         required=true,
     *         description="Широта центра поиска",
     *         @OA\Schema(type="number", format="float")
     *     ),
     *     @OA\Parameter(
     *         name="lng",
     *         in="query",
     *         required=true,
     *         description="Долгота центра поиска",
     *         @OA\Schema(type="number", format="float")
     *     ),
     *     @OA\Parameter(
     *         name="radius",
     *         in="query",
     *         required=false,
     *         description="Радиус поиска (в километрах, по умолчанию 5)",
     *         @OA\Schema(type="number", format="float")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Организации в указанном радиусе",
     *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Organization"))
     *     )
     * )
     */
    public function getOrganizationsInRadius(GetOrganizationsInRadius $request)
    {
        $validated = $request->validated();
        $lat = $validated['lat'];
        $lng = $validated['lng'];
        $radius = $validated['radius'] ?? 5;

        $organizations = $this->organizationRepository->getOrganizationsInRadius(lat: $lat, lng: $lng, radius: $radius);

        return response()->json(
            $organizations,
            Response::HTTP_OK,
        );
    }
}
