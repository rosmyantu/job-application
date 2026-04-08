<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Job; 

class Candidate extends Model
{
    protected $fillable = [ 'job_id','name_val','phone_number','email_id','location_val','status'];

    public function job()
    {
        return $this->belongsTo(Job::class);
    }
}