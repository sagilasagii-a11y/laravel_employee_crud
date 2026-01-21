<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $table = 'employee'; // table name ok
    protected $primaryKey = 'id';

    protected $fillable = [
        'emp_name',
        'dob',
        'emp_phone',
    ];
}

