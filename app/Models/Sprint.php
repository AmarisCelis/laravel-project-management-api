<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sprint extends Model
{
    protected $table = 'sprints';
    protected $primaryKey = 'id_sprint';
    public $timestamps = false;
    protected $guarded = [];

    public function proyectos()
    {
        return $this->belongsToMany(Proyecto::class, 'sprints_has_proyectos', 'Sprints_id_sprint', 'Proyectos_id_proyecto');
    }

    public function tareas()
    {
        return $this->belongsToMany(TareaTicket::class, 'sprints_has_tareas_tickets', 'Sprints_id_sprint', 'Tareas_Tickets_id_tarea')
                    ->using(SprintTarea::class)
                    ->withPivot('Usuarios_id_usuario');
    }
}
