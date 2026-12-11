<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail, PasskeyUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        $initials = Str::initials($this->name, true);

        return Str::length($initials) > 1
            ? Str::substr($initials, 0, 1).Str::substr($initials, -1)
            : $initials;
    }

    public function hasRole(string|array $roles): bool
    {
        $roles = is_array($roles) ? $roles : [$roles];

        return in_array($this->role, $roles, true);
    }

    public function isOperationalStaff(): bool
    {
        return $this->hasRole(['field_agent', 'coordinator', 'analyst', 'auditor', 'supervisor', 'system_admin', 'organization_admin']);
    }

    /**
     * Households created by this user.
     */
    public function createdHouseholds(): HasMany
    {
        return $this->hasMany(Household::class, 'created_by');
    }

    /**
     * Beneficiaries registered by this user.
     */
    public function registeredBeneficiaries(): HasMany
    {
        return $this->hasMany(Beneficiary::class, 'registered_by');
    }

    /**
     * Beneficiary profile linked to this account.
     */
    public function beneficiaryProfile(): HasOne
    {
        return $this->hasOne(Beneficiary::class, 'user_id');
    }

    /**
     * Interventions assigned to this agent.
     */
    public function assignedInterventions(): HasMany
    {
        return $this->hasMany(Intervention::class, 'assigned_to');
    }

    public function reportedDisplacements(): HasMany
    {
        return $this->hasMany(Displacement::class, 'reported_by');
    }

    public function emergencyReports(): HasMany
    {
        return $this->hasMany(EmergencyReport::class, 'reported_by');
    }

    public function organizationMemberships(): HasMany
    {
        return $this->hasMany(OrganizationMembership::class);
    }

    public function organizations(): BelongsToMany
    {
        return $this->belongsToMany(Organization::class, 'organization_memberships')
            ->withPivot(['role', 'status', 'zone_scope', 'joined_at'])
            ->withTimestamps();
    }
}
