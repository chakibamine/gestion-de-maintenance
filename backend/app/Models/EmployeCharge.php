<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeCharge extends Model
{
    use HasFactory;

    protected $table = 'employe_charge';
    protected $primaryKey = 'ID';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'MATRICULE',
        'CODE_INTER',
        'DATE_DEBUT',
        'DATE_FIN',
        'HEURES_TRAVAILLEES',
        'COUT_HORAIRE',
        'OBSERVATIONS',
        'STATU'
    ];

    protected $casts = [
        'DATE_DEBUT' => 'datetime',
        'DATE_FIN' => 'datetime',
        'HEURES_TRAVAILLEES' => 'decimal:2',
        'COUT_HORAIRE' => 'decimal:2',
        'STATU' => 'boolean'
    ];

    // Relationships
    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class, 'MATRICULE', 'MATRICULE');
    }

    public function intervention(): BelongsTo
    {
        return $this->belongsTo(Intervention::class, 'CODE_INTER', 'CODE_INTER');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('STATU', 1);
    }

    public function scopeByEmploye($query, $matricule)
    {
        return $query->where('MATRICULE', $matricule);
    }

    public function scopeByIntervention($query, $codeInter)
    {
        return $query->where('CODE_INTER', $codeInter);
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('DATE_DEBUT', [$startDate, $endDate]);
    }

    // Accessors
    public function getStatusTextAttribute(): string
    {
        return $this->STATU ? 'Actif' : 'Inactif';
    }

    public function getDureeAttribute(): float
    {
        if ($this->DATE_DEBUT && $this->DATE_FIN) {
            return $this->DATE_DEBUT->diffInHours($this->DATE_FIN);
        }
        return $this->HEURES_TRAVAILLEES ?? 0;
    }

    public function getCoutTotalAttribute(): float
    {
        return ($this->HEURES_TRAVAILLEES ?? 0) * ($this->COUT_HORAIRE ?? 0);
    }

    // Methods
    public function isActive(): bool
    {
        return $this->STATU === 1;
    }

    public function isCompleted(): bool
    {
        return !is_null($this->DATE_FIN);
    }

    public function calculateEfficiency(): float
    {
        if ($this->DATE_DEBUT && $this->DATE_FIN) {
            $plannedHours = $this->intervention->DUREE_PREVUE / 60; // Convert minutes to hours
            $actualHours = $this->getDureeAttribute();
            
            if ($plannedHours > 0) {
                return (($plannedHours - $actualHours) / $plannedHours) * 100;
            }
        }
        
        return 0;
    }

    public function getProductivityScore(): float
    {
        $efficiency = $this->calculateEfficiency();
        $quality = $this->getQualityScore();
        
        return ($efficiency + $quality) / 2;
    }

    private function getQualityScore(): float
    {
        // This could be based on supervisor ratings, rework incidents, etc.
        // For now, returning a default score
        return 85.0;
    }
}
