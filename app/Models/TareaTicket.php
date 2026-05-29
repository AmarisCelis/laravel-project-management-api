<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TareaTicket extends Model
{
    protected $table = 'tareas_tickets';
    protected $primaryKey = 'id_tarea';
    public $timestamps = false;
    protected $guarded = [];

    protected $appends = ['nombre_tipo'];

    public function tipoTarea()
    {
        return $this->belongsTo(TipoTarea::class, 'tipo_tarea_id_tipo_tarea', 'id_tipo_tarea');
    }

    public function getNombreTipoAttribute()
    {
        return $this->tipoTarea ? $this->tipoTarea->nombre_tipo_tarea : 'Desconocido';
    }

    public function sprints()
    {
        return $this->belongsToMany(Sprint::class, 'sprints_has_tareas_tickets', 'Tareas_Tickets_id_tarea', 'Sprints_id_sprint');
    }
}
