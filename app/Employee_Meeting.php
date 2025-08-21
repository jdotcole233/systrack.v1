<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Employee_Meeting extends Model
{
    protected $fillable = ['emp_id','meeting_id' , 'delete_status'];
}
