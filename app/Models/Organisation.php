<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Traits\Encrypted;
use App\Models\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
     * @var array<int, string>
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

    public function allUsers(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class)->where('is_admin', false);
    }

    public function admins(): HasMany
    {
        return $this->hasMany(User::class)->where('is_admin', true);
    }
}
