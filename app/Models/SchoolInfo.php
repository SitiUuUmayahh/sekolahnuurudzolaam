<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolInfo extends Model
{
    use HasFactory;

    protected $table = 'school_info';

    protected $fillable = [
        'school_name',
        'school_description',
        'address',
        'email',
        'phone',
        'website',
        'logo',
        'principal_name',
        'established_year',
        'total_students',
        'total_teachers',
        'vision',
        'mission',
        'values',
    ];
}
