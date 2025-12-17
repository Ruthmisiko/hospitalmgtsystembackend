<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasUuids, SoftDeletes;

    protected $table = 'patients';

    protected $primaryKey = 'id';

    protected $keyType = 'string';

    public $incrementing = false;

    public $fillable = [
        'branch_id',
        'category_id',
        'patient_number',
        'name',
        'age',
        'date_of_birth',
        'phone',
        'address',
        'gender',

    ];

    protected $casts = [
        'id' => 'string',
        'branch_id' => 'string',
        'category_id' => 'string',
        'date_of_birth' => 'date',

    ];

    public static array $rules = [

    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function category()
    {
        return $this->belongsTo(PatientCategory::class);
    }

}
