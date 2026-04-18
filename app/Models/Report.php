<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'tracking_code',
        'category_id',
        'barangay',
        'location',
        'landmark',
        'latitude',
        'longitude',
        'description',
        'urgency',
        'evidence_paths',
        'status',
        'ip_hash',
        'device_fingerprint',
        'resolved_at',
    ];

    protected $casts = [
        'evidence_paths' => 'array',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'resolved_at' => 'datetime',
    ];

    // Status constants
    const STATUS_PENDING = 'Pending Review';
    const STATUS_INVESTIGATION = 'Under Investigation';
    const STATUS_PROGRESS = 'In Progress';
    const STATUS_RESOLVED = 'Resolved';
    const STATUS_CLOSED = 'Closed';
    const STATUS_REJECTED = 'Rejected';

    // Urgency constants
    const URGENCY_LOW = 'Low';
    const URGENCY_MEDIUM = 'Medium';
    const URGENCY_HIGH = 'High';
    const URGENCY_EMERGENCY = 'Emergency';

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function updates(): HasMany
    {
        return $this->hasMany(ReportUpdate::class)->orderBy('created_at', 'desc');
    }

    public function supports(): HasMany
    {
        return $this->hasMany(ReportSupport::class);
    }

    public function assignment(): HasOne
    {
        return $this->hasOne(Assignment::class);
    }

    public function assignedDepartment(): ?Department
    {
        return $this->assignment?->department;
    }

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeUnderInvestigation($query)
    {
        return $query->where('status', self::STATUS_INVESTIGATION);
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', self::STATUS_PROGRESS);
    }

    public function scopeResolved($query)
    {
        return $query->where('status', self::STATUS_RESOLVED);
    }

    public function scopeClosed($query)
    {
        return $query->where('status', self::STATUS_CLOSED);
    }

    public function scopeByBarangay($query, $barangay)
    {
        return $query->where('barangay', $barangay);
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    public function scopeByUrgency($query, $urgency)
    {
        return $query->where('urgency', $urgency);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('tracking_code', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhere('barangay', 'like', "%{$search}%")
              ->orWhere('location', 'like', "%{$search}%");
        });
    }

    public function isResolved(): bool
    {
        return in_array($this->status, [self::STATUS_RESOLVED, self::STATUS_CLOSED]);
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function canBeAssigned(): bool
    {
        return in_array($this->status, [self::STATUS_PENDING, self::STATUS_INVESTIGATION]);
    }
}
