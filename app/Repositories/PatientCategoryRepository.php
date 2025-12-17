<?php

namespace App\Repositories;

use App\Models\PatientCategory;
use App\Repositories\BaseRepository;

class PatientCategoryRepository extends BaseRepository
{
    protected $fieldSearchable = [
        
    ];

    public function getFieldsSearchable(): array
    {
        return $this->fieldSearchable;
    }

    public function model(): string
    {
        return PatientCategory::class;
    }
}
