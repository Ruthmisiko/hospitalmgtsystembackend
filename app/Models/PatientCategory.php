<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class PatientCategory extends Model
{
    use HasUuids;

    protected $table = 'patient_categories';

    protected $primaryKey = 'id';

    protected $keyType = 'string';

    public $incrementing = false;

    public $fillable = [
        'name',
        'description'
    ];

    protected $casts = [

    ];

    public static array $rules = [
        'name' => 'required|string|max:255'

    ];


}
