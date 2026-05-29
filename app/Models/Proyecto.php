<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proyecto extends Model
{
    protected $table = 'proyectos';
    protected $primaryKey = 'id_proyecto';
    public $timestamps = false;
    protected $guarded = [];

    // Relación muchos a muchos con sprints
    public function sprints()
    {
        return $this->belongsToMany(Sprint::class, 'sprints_has_proyectos', 'Proyectos_id_proyecto', 'Sprints_id_sprint');
    }
}
