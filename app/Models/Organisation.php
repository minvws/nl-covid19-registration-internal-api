<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Traits\Encrypted;
use App\Models\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Organisation
 *
 */
class Organisation extends Model
{
    use Encrypted;
    use HasUuid;

    /**
     * @var string
     */
    protected $primaryKey = "id";

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'id',
        'label',
        'agb_code',
    ];

    /**
     * Attributes to be encrypted with sodium secretbox at rest.
     *
     * @var string[]
     */
    protected $encrypted = [
        'label',
    ];
}
