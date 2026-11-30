<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    public const STATUSES = [
        'new' => 'New',
        'contacted' => 'Contacted',
        'in_progress' => 'In progress',
        'closed' => 'Closed',
    ];

    protected $fillable = [
        'name', 'email', 'phone', 'destination', 'job', 'service', 'message',
        'status', 'admin_notes', 'ip_address', 'user_agent',
    ];

    protected $attributes = [
        'status' => 'new',
    ];

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }
}
