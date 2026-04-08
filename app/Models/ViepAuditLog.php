<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Traits\HasUuid;
use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * App\Models\ViepAuditLog
 *
 * @property string $request
 * @property Carbon $created_at
 * @method static Builder|ViepAuditLog newModelQuery()
 * @method static Builder|ViepAuditLog newQuery()
 * @method static Builder|ViepAuditLog query()
 * @method static Builder|ViepAuditLog whereCreatedAt($value)
 * @method static Builder|ViepAuditLog whereRequest($value)
 * @mixin Eloquent
 */
class ViepAuditLog extends Model
{
    use HasUuid;

    /**
     * @var string
     */
    protected $table = 'viep_audit_logs';

    protected $primaryKey = "id";

    // No timestamps
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'request',
        'created_at',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
    ];
}
