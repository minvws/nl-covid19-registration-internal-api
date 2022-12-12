<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Traits\HasUuid;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\Dossier
 *
 * @property string $id
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property string $keyid_client
 * @property string $keyid_server
 * @property string $dossier_id
 * @property string $registration
 * @property bool $synchronised
 * @property Carbon|null $synchronised_at
 * @property string|null $bsn_external
 * @method static Builder|Dossier newModelQuery()
 * @method static Builder|Dossier newQuery()
 * @method static Builder|Dossier query()
 * @method static Builder|Dossier whereBsnExternal($value)
 * @method static Builder|Dossier whereCreatedAt($value)
 * @method static Builder|Dossier whereDossierId($value)
 * @method static Builder|Dossier whereId($value)
 * @method static Builder|Dossier whereKeyidClient($value)
 * @method static Builder|Dossier whereKeyidServer($value)
 * @method static Builder|Dossier whereRegistration($value)
 * @method static Builder|Dossier whereSynchronised($value)
 * @method static Builder|Dossier whereSynchronisedAt($value)
 * @method static Builder|Dossier whereUpdatedAt($value)
 */
class Dossier extends Model
{
    use HasFactory;
    use HasUuid;

    /**
     * @var string
     */
    protected $primaryKey = "id";

    /**
     * The attributes that should be mutated to dates.
     *
     * @var string[]
     */
    protected $dates = [
        'synchronised_at'
    ];
}
