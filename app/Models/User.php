<?php

namespace App\Models;

use App\Models\Traits\Encrypted;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use App\Providers\TwoFactorAuthenticationProvider;
use RuntimeException;

/**
 * App\Models\User
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property bool $is_admin
 * @property bool $onboarded
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Collection|UserNotification[] $userNotifications
 * @property-read int|null $user_notifications_count
 * @method static Builder|User newModelQuery()
 * @method static Builder|User newQuery()
 * @method static Builder|User query()
 * @method static Builder|User whereCreatedAt($value)
 * @method static Builder|User whereCurrentTeamId($value)
 * @method static Builder|User whereEmail($value)
 * @method static Builder|User whereId($value)
 * @method static Builder|User whereName($value)
 * @method static Builder|User whereIsAdmin($value)
 * @method static Builder|User whereOnboarded($value)
 * @method static Builder|User whereUpdatedAt($value)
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
            substr($this->email, 0, (int)strpos($this->email,'@')),
            decrypt((string)$this->two_factor_secret)
        );
    }


    /**
     * Generate xkcd style password from resources/lang/{locale}/wordlist.txt
     * http://xkcd.com/936/
     *
     * @return string
     * @throws RuntimeException
     * @throws Exception
     */
    public static function password(): string
    {
        $lines = file(resource_path('lang/'.config('app.locale').'/wordlist.txt'), FILE_IGNORE_NEW_LINES);
        if ($lines === false) {
            throw new RuntimeException('Wordlist not found!');
        }
        $length = count($lines);
        $pw = '';
        for ($i = 1; $i <= 4; $i++) {
            $plain = FALSE;
            while (!$plain) {
                $key = random_int(0, $length);
                if ((preg_match("/^[a-zA-Z0-9\-]+$/", $lines[$key]) == 1)) {
                    $plain = TRUE;
                    $pw = $pw . ucwords($lines[$key]);
                }
            }
        }
        return $pw;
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
}
