<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Test extends Model
{
    use SoftDeletes;

    protected $table = 'tests';
    protected $fillable = [
    'title',
    'description',
    'subject_id',
    'is_active',
    'attempt_limit',
];

     public function questions()
    {
        return $this->hasMany(Question::class);
    }

        public function subject()
    {
        return $this->belongsTo(Subject::class);
    }   
        public function results()
    {
        return $this->hasMany(Result::class);
    }
}
