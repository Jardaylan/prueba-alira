<?php

declare(strict_types=1);

namespace Notes\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Modelo Eloquent para la tabla `notes`.
 * Es exclusivo de la capa de infraestructura.
 * La lógica de negocio NO debe usar este modelo directamente.
 *
 * @property string $id
 * @property string $client_id
 * @property string $content
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class EloquentNoteModel extends Model
{
    protected $table = 'notes';

    /**
     * Los UUIDs son strings, no integers.
     */
    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'client_id',
        'content',
    ];

    /**
     * Asegura que created_at sea un Carbon object para el mapeo.
     */
    protected $casts = [
        'created_at' => 'datetime',
    ];
}
