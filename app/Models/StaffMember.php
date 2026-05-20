<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StaffMember extends Model
{
    protected $primaryKey = 'staff_member_id';

    protected $fillable = [
        'staff_names',
        'position',
        'telephone',
    ];

    public function approvedPermissions(): HasMany
    {
        return $this->hasMany(Permission::class, 'staff_member_id', 'staff_member_id');
    }
}
