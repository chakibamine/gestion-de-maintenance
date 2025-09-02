<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Famille extends Model
{
    use HasFactory;

    protected $table = 'famille';
    protected $primaryKey = 'CODE_FAM';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'CODE_FAM',
        'DESC_FAM',
        'CATEGORIE',
        'CRITICITE',
        'OBSERVATIONS'
    ];

    protected $casts = [
        'CRITICITE' => 'integer'
    ];

    // Relationships
    public function equipements(): HasMany
    {
        return $this->hasMany(Equipement::class, 'CODE_FAM', 'CODE_FAM');
    }

    // Scopes
    public function scopeByCategorie($query, $categorie)
    {
        return $query->where('CATEGORIE', $categorie);
    }

    public function scopeByCriticite($query, $criticite)
    {
        return $query->where('CRITICITE', $criticite);
    }

    // Accessors
    public function getCriticiteTextAttribute(): string
    {
        return match($this->CRITICITE) {
            1 => 'Faible',
            2 => 'Moyenne',
            3 => 'Élevée',
            4 => 'Critique',
            default => 'Non définie'
        };
    }

    public function getEquipementCountAttribute(): int
    {
        return $this->equipements()->count();
    }

    public function getMaintenanceCountAttribute(): int
    {
        return $this->equipements()
            ->with('ots')
            ->get()
            ->sum(function ($equipement) {
                return $equipement->ots()->count();
            });
    }

    public function getAverageMaintenanceTimeAttribute(): float
    {
        $equipements = $this->equipements()->with('ots')->get();
        $totalTime = 0;
        $totalMaintenance = 0;

        foreach ($equipements as $equipement) {
            $maintenanceCount = $equipement->ots()->terminated()->count();
            if ($maintenanceCount > 0) {
                $totalTime += $equipement->ots()->terminated()->sum('TEMPS_ARRET');
                $totalMaintenance += $maintenanceCount;
            }
        }

        return $totalMaintenance > 0 ? $totalTime / $totalMaintenance : 0;
    }

    // Methods
    public function isCritical(): bool
    {
        return $this->CRITICITE >= 4;
    }

    public function calculateReliability(): float
    {
        $equipements = $this->equipements();
        $totalEquipements = $equipements->count();
        
        if ($totalEquipements > 0) {
            $functionalEquipements = $equipements->where('ETAT_FONCTIONNEMENT', 'F')->count();
            return ($functionalEquipements / $totalEquipements) * 100;
        }
        
        return 0;
    }

    public function getMaintenanceFrequency(): float
    {
        $equipements = $this->equipements()->with('ots')->get();
        $totalMaintenance = 0;
        $totalAge = 0;

        foreach ($equipements as $equipement) {
            $maintenanceCount = $equipement->ots()->count();
            $age = $equipement->getAgeAttribute();
            
            if ($age > 0) {
                $totalMaintenance += $maintenanceCount;
                $totalAge += $age;
            }
        }

        return $totalAge > 0 ? $totalMaintenance / $totalAge : 0;
    }

    public function getRecommendedMaintenanceInterval(): int
    {
        $frequency = $this->getMaintenanceFrequency();
        
        if ($frequency > 0) {
            // Convert to months (assuming frequency is per year)
            return round(12 / $frequency);
        }
        
        // Default intervals based on criticality
        return match($this->CRITICITE) {
            1 => 24, // 2 years for low criticality
            2 => 18, // 1.5 years for medium criticality
            3 => 12, // 1 year for high criticality
            4 => 6,  // 6 months for critical equipment
            default => 12
        };
    }
}
