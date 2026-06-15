<?php

namespace App\Models;

use App\Traits\HasCustomUuid;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['user_id', 'university_id', 'student_id', 'major', 'batch_year', 'date_of_birth'])]
#[Hidden(['id'])]
class Student extends Model
{
    use HasCustomUuid, SoftDeletes;

    public function user(){
        return $this->belongsTo(User::class);
    }
}
