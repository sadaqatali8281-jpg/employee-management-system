<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $fillable = [
        'employee_name',
        'employee_dob',
        'employee_gender',
        'employee_email',
        'employee_contact',
        'employee_address',
        'employee_department',

    ];
}