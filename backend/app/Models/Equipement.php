<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

class Equipement extends Model
{
    use HasFactory;

    protected $table = 'equipement';
    protected $primaryKey = 'CODE_BAR';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'CODE_BAR',
        'DESC_EQUI',
        'CODE_A',
        'CODE_FAM',
        'DATE_ACQUISITION',
        'DATE_MISE_SERVICE',
        'PRIX_ACQUISITION',
        'ETAT_FONCTIONNEMENT',
        'CRITICITE',
        'FABRICANT',
        'MODELE',
        'NUMERO_SERIE'
    ];

    protected $casts = [
        'DATE_ACQUISITION' => 'date',
        'DATE_MISE_SERVICE' => 'date',
        'PRIX_ACQUISITION' => 'decimal:2',
        'CRITICITE' => 'integer'
    ];

    // Relationships
    public function atelier(): BelongsTo
    {
        return $this->belongsTo(Atelier::class, 'CODE_A', 'CODE_AT');
    }

    public function famille(): BelongsTo
    {
        return $this->belongsTo(Famille::class, 'CODE_FAM', 'CODE_FAM');
    }

    public function ots(): HasMany
    {
        return $this->hasMany(OT::class, 'CODE_EQUI', 'CODE_BAR');
    }

    public function interventions(): HasMany
    {
        return $this->hasMany(Intervention::class, 'CODE_EQUI', 'CODE_BAR');
    }

    public function zone()
    {
        return $this->hasOneThrough(
            Zone::class,
            Atelier::class,
            'CODE_AT',
            'CODE_ZONE',
            'CODE_A',
            'CODE_ZONE'
        );
    }

    // Scopes
    public function scopeByAtelier($query, $atelierCode)
    {
        return $query->where('CODE_A', $atelierCode);
    }

    public function scopeByFamille($query, $familleCode)
    {
        return $query->where('CODE_FAM', $familleCode);
    }

    public function scopeByCriticite($query, $criticite)
    {
        return $query->where('CRITICITE', $criticite);
    }

    public function scopeByEtat($query, $etat)
    {
        return $query->where('ETAT_FONCTIONNEMENT', $etat);
    }

    public function scopeByFabricant($query, $fabricant)
    {
        return $query->where('FABRICANT', 'like', "%{$fabricant}%");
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

    public function getEtatTextAttribute(): string
    {
        return match($this->ETAT_FONCTIONNEMENT) {
            'F' => 'Fonctionnel',
            'NF' => 'Non fonctionnel',
            'M' => 'En maintenance',
            'H' => 'Hors service',
            default => 'Inconnu'
        };
    }

    public function getAgeAttribute(): int
    {
        if ($this->DATE_ACQUISITION) {
            return $this->DATE_ACQUISITION->diffInYears(now());
        }
        return 0;
    }

    public function getMaintenanceCountAttribute(): int
    {
        return $this->ots()->count();
    }

    public function getLastMaintenanceAttribute()
    {
        return $this->ots()->latest('DATE_DEBUT')->first();
    }

    // Methods
    public function isFunctional(): bool
    {
        return $this->ETAT_FONCTIONNEMENT === 'F';
    }

    public function isUnderMaintenance(): bool
    {
        return $this->ETAT_FONCTIONNEMENT === 'M';
    }

    public function isCritical(): bool
    {
        return $this->CRITICITE >= 4;
    }

    public function calculateAvailability(): float
    {
        $totalTime = now()->diffInHours($this->DATE_MISE_SERVICE);
        $maintenanceTime = $this->ots()->sum('TEMPS_ARRET');
        
        if ($totalTime > 0) {
            return (($totalTime - $maintenanceTime) / $totalTime) * 100;
        }
        
        return 0;
    }

    public function getNextMaintenanceDate()
    {
        // Logic to calculate next maintenance based on equipment type and usage
        $lastMaintenance = $this->getLastMaintenanceAttribute();
        
        if ($lastMaintenance) {
            // Example: Add 6 months for critical equipment, 12 months for others
            $months = $this->isCritical() ? 6 : 12;
            return $lastMaintenance->DATE_DEBUT->addMonths($months);
        }
        
        return null;
    }
}
