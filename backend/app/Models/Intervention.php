<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Intervention extends Model
{
    use HasFactory;

    protected $table = 'intervention';
    protected $primaryKey = 'CODE_INTER';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'CODE_INTER',
        'DESC_INTER',
        'TYPE_INTER',
        'DUREE_PREVUE',
        'COUT_PREVU',
        'NIVEAU_DIFFICULTE',
        'PROCEDURE',
        'PIECES_NECESSAIRES',
        'OBSERVATIONS'
    ];

    protected $casts = [
        'DUREE_PREVUE' => 'integer',
        'COUT_PREVU' => 'decimal:2',
        'NIVEAU_DIFFICULTE' => 'integer'
    ];

    // Relationships
    public function ots(): HasMany
    {
        return $this->hasMany(OT::class, 'CODE_INTER', 'CODE_INTER');
    }

    // Note: Interventions are linked to equipment through OT (maintenance orders)
    // Use the ots() relationship to access equipment: $intervention->ots->equipement

    public function employes(): HasMany
    {
        return $this->hasMany(EmployeCharge::class, 'CODE_INTER', 'CODE_INTER');
    }

    // Scopes
    public function scopeByType($query, $type)
    {
        return $query->where('TYPE_INTER', $type);
    }

    public function scopeByDifficulte($query, $niveau)
    {
        return $query->where('NIVEAU_DIFFICULTE', $niveau);
    }

    public function scopeByDuree($query, $duree)
    {
        return $query->where('DUREE_PREVUE', '<=', $duree);
    }

    // Accessors
    public function getTypeTextAttribute(): string
    {
        return match($this->TYPE_INTER) {
            'P' => 'Préventive',
            'C' => 'Corrective',
            'U' => 'Urgente',
            'M' => 'Modification',
            default => 'Non définie'
        };
    }

    public function getDifficulteTextAttribute(): string
    {
        return match($this->NIVEAU_DIFFICULTE) {
            1 => 'Facile',
            2 => 'Moyenne',
            3 => 'Difficile',
            4 => 'Très difficile',
            default => 'Non définie'
        };
    }

    public function getDureeHeuresAttribute(): float
    {
        return $this->DUREE_PREVUE / 60; // Convert minutes to hours
    }

    // Methods
    public function isPreventive(): bool
    {
        return $this->TYPE_INTER === 'P';
    }

    public function isCorrective(): bool
    {
        return $this->TYPE_INTER === 'C';
    }

    public function isUrgent(): bool
    {
        return $this->TYPE_INTER === 'U';
    }

    public function getTotalCost(): float
    {
        $maintenanceCost = $this->COUT_PREVU ?? 0;
        $laborCost = $this->employes()->sum('COUT_HORAIRE') * $this->getDureeHeuresAttribute();
        
        return $maintenanceCost + $laborCost;
    }

    public function getAverageExecutionTime(): float
    {
        $completedOTs = $this->ots()->terminated();
        
        if ($completedOTs->count() > 0) {
            return $completedOTs->avg('TEMPS_ARRET');
        }
        
        return $this->DUREE_PREVUE;
    }
}
