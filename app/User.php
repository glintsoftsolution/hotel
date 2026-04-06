<?php

namespace App;

use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;

// JWT contract
use Tymon\JWTAuth\Contracts\JWTSubject;


class User extends Authenticatable implements JWTSubject {
    use Notifiable;
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */

    public function findForPassport($identifier) {
        return $this->orWhere('email', $identifier)->orWhere('UserName', $identifier)->first();
    }

    public function accessLevel(){

        return $this->hasMany(AccessLevel::class);
    }

    public function note(){

        return $this->hasMany(Note::class);
    }
    
    public function permission()
    {
        return $this->hasMany(Permission::class);
        // return $this->hasMany('App\Models\AccessLevel');
    }
    
    public function order()
    {
        return $this->hasMany(Order::class);
    }

    public function admitCorpse()
    {
        return $this->hasMany(AdmitCorpse::class, 'user_id', 'id');
    }

    public function storeUser() 
    {
        return $this->hasMany(StoreUser::class, 'user_id', 'id');
    }

    public function multiStoreMapping() 
    {
        return $this->hasMany(multiStoreMapping::class, 'user_id', 'id');
    }

    public function stores()
    {
        return $this->belongsToMany(Store::class, 'store_users')
                    ->withPivot('role')
                    ->withTimestamps();
    }
    
    protected $fillable = [
        // 'name', 'email', 'password',
        'employeeID',
        // 'access_id',
        'UserName',
        'email',
        'FullName', 
        'phone',
        'password', 
        'gender', 
        'userRole', 
        'status',
        'createdBy',
        'image'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier() {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims() {
        return [];
    }
}
