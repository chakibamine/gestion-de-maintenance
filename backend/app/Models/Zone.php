<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Zone extends Model
{
    use HasFactory;

    protected $table = 'zone';
    protected $primaryKey = 'CODE_ZONE';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'CODE_ZONE',
        'DESC_ZONE',
        'RESPONSABLE',
        'LOCALISATION',
        'CRITICITE',
        'OBSERVATIONS',
        'ENTITE',
        'GROUPE_ZONE',
        'ZONE_PARENTE'
    ];

    protected $casts = [
        'CRITICITE' => 'integer'
    ];

    // Relationships
    public function ateliers(): HasMany
    {
        return $this->hasMany(Atelier::class, 'CODE_ZONE', 'CODE_ZONE');
    }

    public function equipements(): HasManyThrough
    {
        return $this->hasManyThrough(
            Equipement::class,
            Atelier::class,
            'CODE_ZONE',
            'CODE_A',
            'CODE_ZONE',
            'CODE_AT'
        );
    }

    public function ots(): HasManyThrough
    {
        return $this->hasManyThrough(
            OT::class,
            Equipement::class,
            'CODE_A',
            'CODE_EQUI',
            'CODE_AT',
            'CODE_BAR'
        );
    }

    // Scopes
    public function scopeByCriticite($query, $criticite)
    {
        return $query->where('CRITICITE', $criticite);
    }

    public function scopeByResponsable($query, $responsable)
    {
        return $query->where('RESPONSABLE', 'like', "%{$responsable}%");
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
        return $this->ots()->count();
    }

    public function getActiveMaintenanceCountAttribute(): int
    {
        return $this->ots()->whereIn('ETAT', ['C', 'A'])->count();
    }

    // Methods
    public function isCritical(): bool
    {
        return $this->CRITICITE >= 4;
    }

    public function calculateMTTR(): float
    {
        $completedOTs = $this->ots()->terminated();
        
        if ($completedOTs->count() > 0) {
            $totalTime = $completedOTs->sum('TEMPS_ARRET');
            return $totalTime / $completedOTs->count();
        }
        
        return 0;
    }

    public function calculateAvailability(): float
    {
        $equipements = $this->equipements();
        $totalEquipements = $equipements->count();
        
        if ($totalEquipements > 0) {
            $functionalEquipements = $equipements->where('ETAT_FONCTIONNEMENT', 'F')->count();
            return ($functionalEquipements / $totalEquipements) * 100;
        }
        
        return 0;
    }

    public function getMaintenanceSchedule()
    {
        // Get upcoming maintenance based on equipment in this zone
        return $this->equipements()
            ->with('ots')
            ->get()
            ->map(function ($equipement) {
                return [
                    'equipement' => $equipement->DESC_EQUI,
                    'next_maintenance' => $equipement->getNextMaintenanceDate(),
                    'criticite' => $equipement->CRITICITE
                ];
            })
            ->sortBy('next_maintenance');
    }
}
