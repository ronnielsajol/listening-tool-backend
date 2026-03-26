<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

final class Conversation extends Model
{
  use HasFactory;

  public $incrementing = false;

  protected $keyType = 'string';

  protected $fillable = [
    'apify_run_id',
    'messages',
  ];

  protected $casts = [
    'messages' => 'array',
  ];

  protected static function boot(): void
  {
    parent::boot();

    static::creating(function (self $model): void {
      if (empty($model->id)) {
        $model->id = (string) Str::uuid();
      }
    });
  }
}
