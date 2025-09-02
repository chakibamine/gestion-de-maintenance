<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employe extends Model
{
    use HasFactory;

    protected $table = 'employes';
    protected $primaryKey = 'MATRICULE';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'MATRICULE',
        'MAT_RH',
        'DESC_EMP',
        'DATE_EMBAUCHE',
        'DATE_FIN',
        'RESSOURCE',
        'STATU'
    ];

    protected $casts = [
        'DATE_EMBAUCHE' => 'date',
        'DATE_FIN' => 'date',
        'STATU' => 'boolean'
    ];

    // Relationships
    public function ots(): HasMany
    {
        return $this->hasMany(OT::class, 'CREATEUR', 'MATRICULE');
    }

    public function charges(): HasMany
    {
        return $this->hasMany(EmployeCharge::class, 'MATRICULE', 'MATRICULE');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('STATU', 1);
    }

    public function scopeByRessource($query, $ressource)
    {
        return $query->where('RESSOURCE', $ressource);
    }

    public function scopeByDateEmbauche($query, $date)
    {
        return $query->where('DATE_EMBAUCHE', '>=', $date);
    }

    // Accessors
    public function getStatusTextAttribute(): string
    {
        return $this->STATU ? 'Actif' : 'Inactif';
    }

    public function getAncienneteAttribute(): int
    {
        if ($this->DATE_EMBAUCHE) {
            return $this->DATE_EMBAUCHE->diffInYears(now());
        }
        return 0;
    }

    public function getMaintenanceCountAttribute(): int
    {
        return $this->ots()->count();
    }

    public function getCompletedMaintenanceCountAttribute(): int
    {
        return $this->ots()->terminated()->count();
    }

    // Methods
    public function isActive(): bool
    {
        return $this->STATU === 1;
    }

    public function getEfficiencyRate(): float
    {
        $total = $this->ots()->count();
        if ($total > 0) {
            $completed = $this->ots()->terminated()->count();
            return ($completed / $total) * 100;
        }
        return 0;
    }

    public function getAverageMaintenanceTime(): float
    {
        $completedOTs = $this->ots()->terminated();
        
        if ($completedOTs->count() > 0) {
            return $completedOTs->avg('TEMPS_ARRET');
        }
        
        return 0;
    }
}
