<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OnlineClass extends Model
{

    protected $fillable = [

        'title_ar',
        'title_en',

        'description_ar',
        'description_en',

        'teacher_name',

        'meeting_url',

        'start_time',

        'end_time',

        'status'

    ];


    public function attendances()
    {
        return $this->hasMany(
            OnlineClassAttendance::class
        );
    }

}