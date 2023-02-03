<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasUuid;

/**
 * App\Models\InspectionRequest
 *
 * @author Pauline Vos <info@pauline-vos.nl>
 * @author Joshua Thijssen <jthijssen@noxlogic.nl>
 *
 * @property string $id
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property string $requester
 * @property string $public_key
 * @property string $keyid_client
 * @property string $keyid_server
 * @property string $request
 * @property string $response
 * @property bool $synchronised
 * @property bool $failed
 * @property Carbon|null $synchronised_at
 */
final class InspectionRequest extends Model
{
    use HasFactory;
    use HasUuid;

    protected $primaryKey = 'id';

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'failed' => 'boolean',
    ];

    protected $dates = [
        'synchronised_at'
    ];
}
