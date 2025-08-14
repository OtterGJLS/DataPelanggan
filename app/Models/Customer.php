<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'phone', 'email', 'address'];

    /**
     * Mendapatkan riwayat servis untuk pelanggan.
     */
    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }
}
