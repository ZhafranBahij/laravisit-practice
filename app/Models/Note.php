<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Coderflex\Laravisit\Concerns\CanVisit;
use Coderflex\Laravisit\Concerns\HasVisits;

class Note extends Model implements CanVisit
{
    /** @use HasFactory<\Database\Factories\NoteFactory> */
    use HasFactory;
    use HasVisits;

    protected $guarded = [];
}
