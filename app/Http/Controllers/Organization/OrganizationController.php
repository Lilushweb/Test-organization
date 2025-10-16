<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use App\Http\Requests\Organization\GetOrganizationByActivity;
use App\Http\Requests\Organization\GetOrganizationByActivityName;
use App\Http\Requests\Organization\GetOrganizationByBuild;
use App\Http\Requests\Organization\GetOrganizationById;
use App\Http\Requests\Organization\GetOrganizationByName;
use App\Http\Requests\Organization\GetOrganizationsInRadius;
use App\Http\Resources\OrganizationResource;
use App\Models\Organization;
use App\Repository\Organization\OrganizationRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class OrganizationController extends Controller
{
    public function __construct(
        public OrganizationRepositoryInterface $organizationRepository,
    ) {}

    /**
     * Получить организации по ID здания.
     *
     * Этот метод возвращает все организации, которые расположены в указанном здании.
     *
     * @group Организации
     *
     * @urlParam build_id integer required ID здания. Пример: 10
     *
     * @response OrganizationResource[]
     */
    public function getOrganizationByBuild(GetOrganizationByBuild $request)
    {
        $buildId = $request->validated()['build_id'];
        
        return response()->json(
            OrganizationResource::collection($this->organizationRepository->getOrgByBuild($buildId)),
            Response::HTTP_OK
        );
    }

    /**
     * Получить организации по ID деятельности.
     *
     * Метод возвращает список организаций, которые выполняют указанную деятельность.
     *
     * @group Организации
     *
     * @urlParam activity_id integer required ID деятельности. Пример: 5
     *
     * @response OrganizationResource[]
     */
    public function getOrganizationByActivity(GetOrganizationByActivity $request)
    {
        $activityId = $request->validated()['activity_id'];

        return response()->json(
            OrganizationResource::collection($this->organizationRepository->getOrgByAction($activityId)),
            Response::HTTP_OK
        );
    }

    /**
     * Получить организацию по ID.
     *
     * Метод возвращает подробную информацию об организации, включая здание и виды деятельности.
     *
     * @group Организации
     *
     * @urlParam organization_id integer required ID организации. Пример: 3
     *
     * @response OrganizationResource
     *
     * @response 404 {
     *   "status": 404,
     *   "message": "Организация не найдена"
     * }
     */
    public function getOrganizationById(GetOrganizationById $request)
    {
        $orgId = $request->validated()['organization_id'];
        $organization = Organization::find($orgId);

        if (!$organization) {
            return response()->json([
                'status' => Response::HTTP_NOT_FOUND,
                'message' => 'Организация не найдена'
            ], Response::HTTP_NOT_FOUND);
        }

        return response()->json(new OrganizationResource($organization), Response::HTTP_OK);
    }

    /**
     * Поиск организаций по имени.
     *
     * Метод возвращает список организаций, название которых совпадает с указанным.
     *
     * @group Организации
     *
     * @urlParam name string required Имя для поиска. Пример: "Acme"
     *
     * @response OrganizationResource[]
     *
     * @response 404 {
     *   "status": 404,
     *   "message": "Организации не найдены"
     * }
     */
    public function getOrganizationByName(GetOrganizationByName $request)
    {
        $orgName = $request->validated()['name'];
        $organizations = $this->organizationRepository->searchByName($orgName);

        if ($organizations->isEmpty()) {
            return response()->json([
                'status' => Response::HTTP_NOT_FOUND,
                'message' => 'Организации не найдены'
            ], Response::HTTP_NOT_FOUND);
        }

        return response()->json(
            OrganizationResource::collection($organizations),
            Response::HTTP_OK
        );
    }

    /**
     * Поиск организаций по названию деятельности.
     *
     * Метод возвращает все организации, которые занимаются указанной деятельностью.
     *
     * @group Организации
     *
     * @urlParam activity_name string required Название деятельности. Пример: "IT услуги"
     *
     * @response OrganizationResource[]
     *
     * @response 404 {
     *   "status": 404,
     *   "message": "Организации не найдены"
     * }
     */
    public function getByActivity(GetOrganizationByActivityName $request)
    {
        $activityName = $request->validated()['activity_name'];
        $organizations = $this->organizationRepository->searchByActivityName($activityName);

        if ($organizations->isEmpty()) {
            return response()->json([
                'status' => Response::HTTP_NOT_FOUND,
                'message' => 'Организации не найдены'
            ], Response::HTTP_NOT_FOUND);
        }

        return response()->json(
            OrganizationResource::collection($organizations),
            Response::HTTP_OK
        );
    }

    /**
     * Получить организации в радиусе.
     *
     * Метод возвращает список организаций, расположенных в указанном радиусе от заданных координат.
     *
     * @group Организации
     *
     * @urlParam lat float required Широта центра. Пример: 55.7558
     * @urlParam lng float required Долгота центра. Пример: 37.6173
     * @urlParam radius float optional Радиус поиска в км. По умолчанию 5. Пример: 10
     *
     * @response OrganizationResource[]
     */
    public function getOrganizationsInRadius(GetOrganizationsInRadius $request)
    {
        $validated = $request->validated();
        $lat = $validated['lat'];
        $lng = $validated['lng'];
        $radius = $validated['radius'] ?? 5;
        $organizations = $this->organizationRepository->getOrganizationsInRadius(
            lat: $lat,
            lng: $lng,
            radius: $radius
        );

        return response()->json(
            OrganizationResource::collection($organizations),
            Response::HTTP_OK
        );
    }
}
