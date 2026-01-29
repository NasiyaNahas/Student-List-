<?php

namespace App\Models;
/*namespace App\Http\Controllers;*/
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    
    protected $fillable = ['name', 'email', 'phone', 'enrollment_number'];

}
