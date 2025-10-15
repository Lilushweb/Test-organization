<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Model;

/**
 * @OA\Schema(
 *     schema="Organization",
 *     type="object",
 *     title="Организация",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="name", type="string", example="ООО Рога и Копыта"),
 *     @OA\Property(property="phones", type="array", @OA\Items(type="string")),
 *     @OA\Property(property="building_id", type="integer", example=3)
 * )
 */
class Organization extends Model
{
    protected $fillable = [
        'name',
        'parent_id',
        'phones',
    ];

    protected $casts = [
        'phones' => 'array',
    ];

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }

    public function activities(): BelongsToMany
    {
        return $this->belongsToMany(Activity::class, 'organization_activity');
    }
}
