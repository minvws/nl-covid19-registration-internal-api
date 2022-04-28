<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

/**
 * App\Models\AccountRequest
 *
 * @property int $id
 * @property string $registration
 * @property string $keyid_server
 * @property string $keyid_client
 * @property bool $synchronised
 * @property Carbon|null $synchronised_at
 * @method static Builder|AccountRequest newModelQuery()
 * @method static Builder|AccountRequest newQuery()
 * @method static Builder|AccountRequest query()
 * @method static Builder|AccountRequest whereId($value)
 * @method static Builder|AccountRequest whereRegistration($value)
 * @method static Builder|AccountRequest whereKeyidClient($value)
 * @method static Builder|AccountRequest whereKeyidServer($value)
 * @method static Builder|AccountRequest whereSynchronisedAt($value)
 * @method static Builder|AccountRequest whereSynchronised($value)
 */
class AccountRequest extends Model
{
    use HasFactory;

    /**
     * @var bool
     */
    public $timestamps = false;
    /**
     * @var string
     */
    protected $primaryKey = "id";
    /**
     * @var bool
     */
    public $incrementing = false;

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = [
        'synchronised_at'
    ];
}
