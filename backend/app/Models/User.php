<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_superuser',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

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
            'is_superuser' => 'boolean',
        ];
    }

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        // Get the primary opticien for this user (prefer VIP, else first)
        $opticienId = null;
        $opticienName = null;
        
        try {
            // Load the opticien relationship if not already loaded
            if (!$this->relationLoaded('opticiens')) {
                $this->load('opticiens');
            }
            
            $vip = $this->opticiens()->where('isVip', true)->first();
            if ($vip) {
                $opticienId = $vip->id;
                $opticienName = $vip->name ?? null;
            } else {
                $first = $this->opticiens()->first();
                if ($first) {
                    $opticienId = $first->id;
                    $opticienName = $first->name ?? null;
                }
            }
        } catch (\Throwable $e) {
            // Fail open if relation is missing
            \Log::warning('Failed to load opticien relationship for user ' . $this->id . ': ' . $e->getMessage());
        }
        
        return [
            'opticienid' => $opticienId,
            'opticienname' => $opticienName,
        ];
    }

    /**
     * Get all auto ecoles managed by this user.
     */
    public function autoEcoles()
    {
        return $this->belongsToMany(AutoEcole::class, 'auto_ecole_user')
                    ->withPivot('role', 'can_edit', 'can_delete', 'can_view_reports', 'assigned_at')
                    ->withTimestamps();
    }

    /**
     * Get all opticiens managed by this user.
     */
    public function opticiens()
    {
        return $this->belongsToMany(Opticien::class, 'opticien_user')
                    ->withPivot('role', 'can_edit', 'can_delete', 'can_view_reports', 'assigned_at')
                    ->withTimestamps();
    }

    /**
     * Check if user can manage a specific auto ecole.
     */
    public function canManageAutoEcole($autoEcoleId)
    {
        return $this->autoEcoles()->where('auto_ecole_id', $autoEcoleId)->exists();
    }

    /**
     * Check if user can manage a specific opticien.
     */
    public function canManageOpticien($opticienId)
    {
        return $this->opticiens()->where('opticien_id', $opticienId)->exists();
    }

    /**
     * Check if user has specific permission for an auto ecole.
     */
    public function hasPermission($autoEcoleId, $permission)
    {
        if ($this->isSuperuser()) {
            return true;
        }
        $autoEcole = $this->autoEcoles()->where('auto_ecole_id', $autoEcoleId)->first();
        
        if (!$autoEcole) {
            return false;
        }

        return $autoEcole->pivot->$permission ?? false;
    }

    /**
     * Check if user has specific permission for an opticien.
     */
    public function hasOpticienPermission($opticienId, $permission)
    {
        if ($this->isSuperuser()) {
            return true;
        }
        $opticien = $this->opticiens()->where('opticien_id', $opticienId)->first();
        
        if (!$opticien) {
            return false;
        }

        return $opticien->pivot->$permission ?? false;
    }

    /**
     * Get user's role for a specific auto ecole.
     */
    public function getRoleForAutoEcole($autoEcoleId)
    {
        $autoEcole = $this->autoEcoles()->where('auto_ecole_id', $autoEcoleId)->first();
        return $autoEcole ? $autoEcole->pivot->role : null;
    }

    /**
     * Get user's role for a specific opticien.
     */
    public function getRoleForOpticien($opticienId)
    {
        $opticien = $this->opticiens()->where('opticien_id', $opticienId)->first();
        return $opticien ? $opticien->pivot->role : null;
    }

    /**
     * Get students by auto ecole that this user manages.
     */
    public function getStudentsByAutoEcole($autoEcoleId)
    {
        if (!$this->canManageAutoEcole($autoEcoleId)) {
            return collect();
        }

        return Student::where('auto_ecole_id', $autoEcoleId)->get();
    }

    /**
     * Check if user can manage a specific student.
     */
    public function canManageStudent($studentId)
    {
        if ($this->isSuperuser()) {
            return true;
        }
        $student = Student::find($studentId);
        
        if (!$student) {
            return false;
        }

        return $this->canManageAutoEcole($student->auto_ecole_id);
    }

    /**
     * Get the primary opticien ID for this user (prefer VIP, else first)
     */
    public function getPrimaryOpticienId()
    {
        try {
            // Load the opticien relationship if not already loaded
            if (!$this->relationLoaded('opticiens')) {
                $this->load('opticiens');
            }
            
            $vip = $this->opticiens()->where('isVip', true)->first();
            if ($vip) {
                return $vip->id;
            }
            
            $first = $this->opticiens()->first();
            return $first ? $first->id : null;
        } catch (\Throwable $e) {
            \Log::warning('Failed to get primary opticien ID for user ' . $this->id . ': ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Whether the user is a global superuser.
     */
    public function isSuperuser(): bool
    {
        return (bool) ($this->is_superuser ?? false);
    }

    /**
     * Check if user has access to maintenance system.
     */
    public function hasMaintenanceAccess(): bool
    {
        if ($this->isSuperuser()) {
            return true;
        }

        // Check if user has maintenance role or permission
        return $this->hasMaintenanceRole() || $this->hasMaintenancePermission('view');
    }

    /**
     * Check if user has a maintenance role.
     */
    public function hasMaintenanceRole(): bool
    {
        // Check if user has maintenance-related roles
        $maintenanceRoles = ['maintenance_admin', 'maintenance_manager', 'maintenance_technician', 'maintenance_viewer'];
        
        // You can implement this based on your role system
        // For now, we'll check if user has any maintenance-related attributes
        return $this->hasMaintenancePermission('view') || 
               $this->hasMaintenancePermission('edit') || 
               $this->hasMaintenancePermission('admin');
    }

    /**
     * Check if user has specific maintenance permission.
     */
    public function hasMaintenancePermission(string $permission): bool
    {
        if ($this->isSuperuser()) {
            return true;
        }

        // Define permission hierarchy
        $permissions = [
            'view' => ['view', 'edit', 'admin'],
            'edit' => ['edit', 'admin'],
            'delete' => ['admin'],
            'export' => ['export', 'admin'],
            'admin' => ['admin']
        ];

        // Check if user has the required permission level
        $userPermissions = $this->getMaintenancePermissions();
        
        foreach ($userPermissions as $userPermission) {
            if (in_array($userPermission, $permissions[$permission] ?? [])) {
                return true;
            }
        }

        return false;
    }

    /**
     * Get user's maintenance permissions.
     */
    public function getMaintenancePermissions(): array
    {
        // This should be implemented based on your permission system
        // For now, we'll return a default set based on user attributes
        
        $permissions = ['view']; // Everyone with access can view
        
        // Add more permissions based on user attributes or roles
        if ($this->hasMaintenanceRole()) {
            $permissions[] = 'edit';
        }
        
        // Admin permissions (you can customize this logic)
        if ($this->isSuperuser() || $this->hasMaintenanceRole()) {
            $permissions[] = 'admin';
            $permissions[] = 'export';
        }
        
        return array_unique($permissions);
    }
}
