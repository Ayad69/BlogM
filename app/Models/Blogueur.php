<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Blogueur extends User
{
    protected $table = 'users';
    protected $primaryKey = 'id';

    protected $fillable = ['age'];


    private int $age;

    public function sonAge()
    {
/*
        $date = Carbon::parse($this->dateNaissance);

        $annee = $date->year;
        $this->age = Carbon::now()->year - $annee;
        return $this->age; */
        return  Carbon::parse($this->dateNaissance)->age;
    }

    public function posterUnBlog(){}
}
