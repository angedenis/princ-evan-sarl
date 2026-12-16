<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'title',
        'message',
        'data',
        'user_id',
        'created_by',
        'priority',
        'status',
        'read_at',
        'expires_at'
    ];

    protected $casts = [
        'data' => 'array',
        'read_at' => 'datetime',
        'expires_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Relation avec l'utilisateur destinataire
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation avec l'utilisateur qui a créé la notification
     */
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Scope pour les notifications non lues
     */
    public function scopeUnread($query)
    {
        return $query->where('status', 'unread');
    }

    /**
     * Scope pour les notifications lues
     */
    public function scopeRead($query)
    {
        return $query->where('status', 'read');
    }

    /**
     * Scope pour les notifications non expirées
     */
    public function scopeNotExpired($query)
    {
        return $query->where(function($q) {
            $q->whereNull('expires_at')
              ->orWhere('expires_at', '>', now());
        });
    }

    /**
     * Scope pour les notifications par type
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope pour les notifications par priorité
     */
    public function scopeOfPriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    /**
     * Marquer comme lue
     */
    public function markAsRead()
    {
        $this->update([
            'status' => 'read',
            'read_at' => now()
        ]);
    }

    /**
     * Marquer comme non lue
     */
    public function markAsUnread()
    {
        $this->update([
            'status' => 'unread',
            'read_at' => null
        ]);
    }

    /**
     * Archiver la notification
     */
    public function archive()
    {
        $this->update(['status' => 'archived']);
    }

    /**
     * Vérifier si la notification est expirée
     */
    public function isExpired()
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    /**
     * Vérifier si la notification est urgente
     */
    public function isUrgent()
    {
        return $this->priority === 'urgent';
    }

    /**
     * Obtenir l'icône selon le type
     */
    public function getIconAttribute()
    {
        return match($this->type) {
            'demande_hospitalisation' => 'ti ti-stethoscope',
            'plafond_atteint' => 'ti ti-alert-triangle',
            'user_status' => 'ti ti-user',
            'system_alert' => 'ti ti-alert-circle',
            default => 'ti ti-bell'
        };
    }

    /**
     * Obtenir la couleur selon la priorité
     */
    public function getColorAttribute()
    {
        return match($this->priority) {
            'urgent' => 'danger',
            'high' => 'warning',
            'normal' => 'info',
            'low' => 'success',
            default => 'info'
        };
    }

    /**
     * Obtenir le temps écoulé depuis la création
     */
    public function getTimeAgoAttribute()
    {
        return $this->created_at->diffForHumans();
    }
}
