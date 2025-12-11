<?php

    namespace App\Models;

    use Laravel\Passport\HasApiTokens;
    use Illuminate\Foundation\Auth\User as Authenticatable;
    use Illuminate\Notifications\Notifiable;
    use Illuminate\Database\Eloquent\SoftDeletes;
    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Support\Str;

    class User extends Authenticatable
    {
        use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

        protected $keyType = 'string';
        public $incrementing = false;

        protected $fillable = [
            'id',
            'name',
            'user_name',
            'mobile_number',
            'email',
            'password',
            'role_id',
            'is_active',
            'created_by',
            'updated_by',
            'deleted_by'
        ];

        protected static function boot()
        {
            parent::boot();
            static::creating(function ($model) {
                if (!$model->id) {
                    $model->id = Str::uuid();
                }
            });
        }

        public function role()
        {
            return $this->belongsTo(Role::class);
        }
    }
