<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class SprintTarea extends Pivot
{
    protected $table = 'sprints_has_tareas_tickets';
    
    // Agregamos este campo extra al JSON del pivot automáticamente
    protected $appends = ['nombre_usuario_asignado'];

    // Relación: Este registro pivote pertenece a un Usuario (el que fue asignado a la tarea)
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'Usuarios_id_usuario', 'id_usuario');
    }

    // Accesor: Trae el nombre del usuario usando la relación
    public function getNombreUsuarioAsignadoAttribute()
    {
        if ($this->usuario) {
            return $this->usuario->nombre . ' ' . $this->usuario->apellido;
        }
        return 'Sin asignar';
    }
}
