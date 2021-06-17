<?php

namespace App\Models;

use App;
use App\Models\Traits\HasUuid;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\Dossier
 *
 * @property string $id
 * @property string $dossier_id
 * @property string $registration
 * @property string $keyid_server
 * @property string $keyid_client
 * @property bool $synchronised
 * @property Carbon|null $synchronised_at
 * @method static Builder|Vaccination newModelQuery()
 * @method static Builder|Vaccination newQuery()
 * @method static Builder|Vaccination query()
 * @method static Builder|Vaccination whereId($value)
 * @method static Builder|Vaccination whereDossierId($value)
 * @method static Builder|Vaccination whereRegistration($value)
 * @method static Builder|Vaccination whereKeyidClient($value)
 * @method static Builder|Vaccination whereKeyidServer($value)
 * @method static Builder|Vaccination whereSynchronisedAt($value)
 * @method static Builder|Vaccination whereSynchronised($value)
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
