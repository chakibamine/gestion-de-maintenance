<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

class OT extends Model
{
    use HasFactory;

    protected $table = 'ot';
    protected $primaryKey = 'N_OT';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'N_OT',
        'ETAT',
        'DESC_OT',
        'CODE_EQUI',
        'CODE_INTER',
        'DATE_DEBUT',
        'DATE_DEBUT_PREV',
        'TEMPS_ARRET',
        'PERTE_PRO',
        'CREATEUR',
        'DATE_FIN',
        'PRIORITE',
        'DATE_RAPPORT',
        'STATU'
    ];

    protected $casts = [
        'DATE_DEBUT' => 'datetime',
        'DATE_DEBUT_PREV' => 'datetime',
        'DATE_FIN' => 'datetime',
        'DATE_RAPPORT' => 'datetime',
        'TEMPS_ARRET' => 'decimal:2',
        'PERTE_PRO' => 'decimal:2',
        'PRIORITE' => 'integer'
    ];

    // Relationships
    public function equipement(): BelongsTo
    {
        return $this->belongsTo(Equipement::class, 'CODE_EQUI', 'CODE_BAR');
    }

    public function intervention(): BelongsTo
    {
        return $this->belongsTo(Intervention::class, 'CODE_INTER', 'CODE_INTER');
    }

    public function createur(): BelongsTo
    {
        return $this->belongsTo(Employe::class, 'CREATEUR', 'MATRICULE');
    }

    public function atelier()
    {
        return $this->hasOneThrough(
            Atelier::class,
            Equipement::class,
            'CODE_BAR',
            'CODE_AT',
            'CODE_EQUI',
            'CODE_A'
        );
    }

    public function zone()
    {
        return $this->hasOneThrough(
            Zone::class,
            Equipement::class,
            'CODE_BAR',
            'CODE_ZONE',
            'CODE_EQUI',
            'CODE_A'
        );
    }

    // Scopes
    public function scopeTerminated($query)
    {
        return $query->where('ETAT', 'T');
    }

    public function scopeInProgress($query)
    {
        return $query->where('ETAT', 'C');
    }

    public function scopePending($query)
    {
        return $query->where('ETAT', 'A');
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('ETAT', $status);
    }

    public function scopeByPriority($query, $priority)
    {
        return $query->where('PRIORITE', $priority);
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('DATE_DEBUT', [$startDate, $endDate]);
    }

    // Accessors
    public function getStatusTextAttribute(): string
    {
        return match($this->ETAT) {
            'T' => 'Terminé',
            'C' => 'En cours',
            'A' => 'En attente',
            default => 'Inconnu'
        };
    }

    public function getPriorityTextAttribute(): string
    {
        return match($this->PRIORITE) {
            1 => 'Basse',
            2 => 'Moyenne',
            3 => 'Haute',
            4 => 'Critique',
            default => 'Non définie'
        };
    }

    public function getDurationAttribute(): float
    {
        if ($this->DATE_DEBUT && $this->DATE_FIN) {
            return $this->DATE_DEBUT->diffInHours($this->DATE_FIN);
        }
        return 0;
    }

    public function getIsOverdueAttribute(): bool
    {
        if ($this->DATE_DEBUT_PREV && $this->ETAT !== 'T') {
            return now()->isAfter($this->DATE_DEBUT_PREV);
        }
        return false;
    }

    // Methods
    public function calculateMTTR(): float
    {
        if ($this->TEMPS_ARRET && $this->N_OT) {
            return $this->TEMPS_ARRET;
        }
        return 0;
    }

    public function markAsCompleted(): bool
    {
        $this->ETAT = 'T';
        $this->DATE_FIN = now();
        return $this->save();
    }

    public function updateStatus(string $status): bool
    {
        $this->ETAT = $status;
        return $this->save();
    }
}
