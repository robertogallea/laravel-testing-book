<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\WorkspaceRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * @return BelongsToMany<Workspace, $this>
     */
    public function workspaces(): BelongsToMany
    {
        return $this->belongsToMany(Workspace::class)
            ->withPivot('role')
            ->withTimestamps();
    }

    /**
     * Whether the user belongs to the given workspace, in any role.
     */
    public function belongsToWorkspace(Workspace|int $workspace): bool
    {
        $id = $workspace instanceof Workspace ? $workspace->getKey() : $workspace;

        return $this->workspaces()->whereKey($id)->exists();
    }

    /**
     * The user's role in the given workspace, or null if they don't belong to it.
     */
    public function roleIn(Workspace|int $workspace): ?WorkspaceRole
    {
        $id = $workspace instanceof Workspace ? $workspace->getKey() : $workspace;

        $membership = $this->workspaces()->find($id);

        return $membership === null
            ? null
            : WorkspaceRole::from($membership->pivot->role);
    }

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
}
