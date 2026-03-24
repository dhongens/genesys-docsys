<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanySetting extends Model
{
    protected $fillable = [
        'company_name',
        'telephone',
        'address',
        'contact_person_name',
        'contact_person_email',
        'logo_path',
    ];

    /**
     * Always retrieve the single global record, creating it if absent.
     */
    public static function instance(): self
    {
        return static::firstOrCreate([], []);
    }
}
