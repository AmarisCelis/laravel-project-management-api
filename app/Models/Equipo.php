<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipo extends Model
{
    protected $table = 'equipos';

    protected $primaryKey = 'id_equipo';
    
    public $timestamps = false;
    protected $guarded = [];

    // Relación con Proyecto (1 a muchos invertida, ya que la llave foránea está en equipos)
    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class, 'Proyectos_id_proyecto', 'id_proyecto');
    }

    // Relación muchos a muchos con Usuarios
    public function usuarios()
    {
        return $this->belongsToMany(Usuario::class, 'equipos_has_usuarios', 'Equipos_id_equipo', 'Usuarios_id_usuario')
                    ->using(EquipoUsuario::class)
                    ->withPivot('Roles_id_rol');
    }
}
