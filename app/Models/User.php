<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Traits\Encrypted;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use App\Providers\TwoFactorAuthenticationProvider;

/**
 * App\Models\User
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property bool $is_admin
 * @property bool $is_auditor
 * @property bool $onboarded
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $email_verified_at
 * @property Carbon|null $password_updated_at
 * @property Carbon|null $last_login_at
 * @property bool $synchronised
 * @property Carbon|null $synchronised_at
 * @property int|null $created_by
 * @property bool $active
 * @property string|null $organisation_id
 * @property string $two_factor_secret
 * @property-read Collection|UserNotification[] $userNotifications
 * @property-read int|null $user_notifications_count
 * @method static Builder|User newModelQuery()
 * @method static Builder|User newQuery()
 * @method static Builder|User query()
 * @method static Builder|User whereActive($value)
 * @method static Builder|User whereCreatedAt($value)
 * @method static Builder|User whereCurrentTeamId($value)
 * @method static Builder|User whereEmail($value)
 * @method static Builder|User whereId($value)
 * @method static Builder|User whereName($value)
 * @method static Builder|User whereIsAdmin($value)
 * @method static Builder|User whereOnboarded($value)
 * @method static Builder|User whereUpdatedAt($value)
 * @method static Builder|User whereSynchronisedAt($value)
 * @method static Builder|User whereSynchronised($value)
 */
class User extends Model
{
    use HasFactory;
    use Encrypted;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
        'is_auditor',
        'organisation_id',
        'is_active',
        'agbcode',
    ];

    /**
     * Attributes to be encrypted with sodium secretbox at rest.
     *
     * @var string[]
     */
    protected $encrypted = [
        'name',
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = [
        'synchronised_at'
    ];

    /**
     * @return HasMany
     */
    public function userNotifications(): HasMany
    {
        return $this->hasMany(UserNotification::class);
    }

    /**
     * Get the two factor authentication QR code URL.
     * We don't use full email but only the part before the @.
     *
     * @return string
     */
    public function twoFactorQrCodeUrl(): string
    {
        return app(TwoFactorAuthenticationProvider::class)->qrCodeUrl(
            config('app.name'),
            substr($this->email, 0, (int)strpos($this->email, '@')),
            decrypt($this->two_factor_secret)
        );
    }

    /**
     * @param string $value
     * @return void
     */
    public function setEmailAttribute(string $value)
    {
        $this->attributes['email'] = strtolower($value);
    }

    /**
     * @param string $value
     * @return string
     */
    public function getEmailAttribute(string $value): string
    {
        return strtolower($value);
    }

    /**
     * @return BelongsTo
     */
    public function organisation(): BelongsTo
    {
        return $this->belongsTo(Organisation::class);
    }

    /**
     * @return HasMany
     */
    public function createdUsers(): HasMany
    {
        return $this->hasMany(User::class, 'created_by');
    }

    /**
     * @return Builder|\Illuminate\Database\Query\Builder
     */
    public function users(): Builder|\Illuminate\Database\Query\Builder
    {
        $queryBuilder = static::query()
            ->select()
            ->from($this->table);

        if ($this->organisation_id) {
            $queryBuilder->where(function ($subQuery) {
                $subQuery->where('created_by', $this->id)->orWhere('organisation_id', $this->organisation_id);
            });
        } else {
            $queryBuilder = $queryBuilder->where('created_by', $this->id);
        }

        return $queryBuilder;
    }
}
