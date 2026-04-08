<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    protected $table = 'tbl_jobs';

    protected $fillable = [
        'job_title',
        'description_val',
        'salary_val',
        'experience_val'
    ];

    public $timestamps = true;

    public function candidates()
    {
        return $this->hasMany(Candidate::class);
    }
}