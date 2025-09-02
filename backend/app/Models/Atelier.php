<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Atelier extends Model
{
    use HasFactory;

    protected $table = 'atelier';
    protected $primaryKey = 'CODE_AT';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'CODE_AT',
        'DESC_AT',
        'CODE_ZONE',
        'RESPONSABLE',
        'CAPACITE',
        'OBSERVATIONS'
    ];

    protected $casts = [
        'CAPACITE' => 'integer'
    ];

    // Relationships
    public function zone(): BelongsTo
    {
        return $this->belongsTo(Zone::class, 'CODE_ZONE', 'CODE_ZONE');
    }

    public function equipements(): HasMany
    {
        return $this->hasMany(Equipement::class, 'CODE_A', 'CODE_AT');
    }

    public function ots(): HasMany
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
    public function scopeByZone($query, $zoneCode)
    {
        return $query->where('CODE_ZONE', $zoneCode);
    }

    public function scopeByResponsable($query, $responsable)
    {
        return $query->where('RESPONSABLE', 'like', "%{$responsable}%");
    }

    public function scopeByCapacite($query, $capacite)
    {
        return $query->where('CAPACITE', '>=', $capacite);
    }

    // Accessors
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

    public function getUtilisationRateAttribute(): float
    {
        if ($this->CAPACITE > 0) {
            return ($this->getEquipementCountAttribute() / $this->CAPACITE) * 100;
        }
        return 0;
    }

    // Methods
    public function hasAvailableCapacity(): bool
    {
        return $this->getEquipementCountAttribute() < $this->CAPACITE;
    }

    public function getMaintenanceSchedule()
    {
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

    public function calculateEfficiency(): float
    {
        $equipements = $this->equipements();
        $totalEquipements = $equipements->count();
        
        if ($totalEquipements > 0) {
            $functionalEquipements = $equipements->where('ETAT_FONCTIONNEMENT', 'F')->count();
            return ($functionalEquipements / $totalEquipements) * 100;
        }
        
        return 0;
    }
}
