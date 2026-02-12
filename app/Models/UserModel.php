<?php

namespace App\Models;

use App\Audit\AuditTrail;
use App\Http\Traits\Uuid;
use Illuminate\Database\Eloquent\SoftDeletes;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class UserModel extends Authenticatable implements JWTSubject
{
    use HasFactory, SoftDeletes, Uuid, AuditTrail;
    protected static function boot()
    {
        parent::boot();
        static::bootAuditTrail(); // Aktifkan audit trail
    }

    protected $table = 'users'; // Untuk mengenali nama table kalian
    public $timestamps = true; // Default value untuk kolom yang berisi tanggal
    protected $fillable = [ // Untuk memberi tau laravel hanya kolom ini yang boleh diisi
        'nis',
        'name',
        'email',
        'password',
        'photo',
        'user_roles_id', // Pastikan ini sesuai dengan nama kolom di database
    ];

    protected $attributes = [ // Memberi tau laravel jika user_roles_id tidak ada maka default nya 1. // Ini gausa di copy Pt.4
        'user_roles_id' => 1,
    ];

    public function role() //Relasi dengan table role
    {
        return $this->hasOne(RoleModel::class, 'id', 'user_roles_id');
    }

    public function getJWTIdentifier() // Ini gausa di copy Pt.1
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims() // Ini gausa di copy Pt.2
    {
        return [
            'user' => [
                'id' => $this->id,
                'email' => $this->email,
                'updated_security' => $this->updated_security,
            ],
        ];
    }

    public function isHasRole($permissionName) // Ini gausa di copy Pt.3
    {
        $tokenPermission = explode('|', $permissionName);
        $userPrivilege = json_decode($this->role->access ?? '{}', true);

        foreach ($tokenPermission as $val) {
            $permission = explode('.', $val);
            $feature = $permission[0] ?? '-';
            $activity = $permission[1] ?? '-';
            if (isset($userPrivilege[$feature][$activity]) && $userPrivilege[$feature][$activity] === true) {
                return true;
            }
        }

        return false;
    }

    public function drop(string $id) // Untuk menghapus data
    {
        return $this->find($id)->delete();
    }

    public function edit(array $payload, string $id) // Untuk mengupdate data
    {
        return $this->find($id)->update($payload);
    }

    public function getAll(array $filter, int $page = 1, int $itemPerPage = 5, string $sort = '')// Untuk mengambil semua data
    {
        $user = $this->query();
        
        if (!empty($filter['name'])) {
            $user->where('name', 'LIKE', '%'.$filter['name'].'%');
        }
        
        if (!empty($filter['email'])) {
            $user->where('email', 'LIKE', '%'.$filter['email'].'%');
        }
        
        if (!empty($filter['user_roles_id'])) {
            $user->where('user_roles_id', 'LIKE', '%'.$filter['user_roles_id'].'%');
        }
    
        $user->orderBy('name', 'ASC');  
        if (!empty($sort)) {
            $user->orderByRaw($sort);
        }
        $itemPerPage = ($itemPerPage > 0) ? $itemPerPage : false;
        
        return $user->paginate($itemPerPage)->appends(request()->except('page'));
    }

    public function getAllUsers(array $filter)
    {
        $user = $this->query()->whereNot('user_roles_id', '36d9a188-6b68-4d45-a117-e49374bed541');
    
        if (!empty($filter['name'])) {
            $user->where('name', 'LIKE', '%' . $filter['name'] . '%');
        }
    
        if (!empty($filter['email'])) {
            $user->where('email', 'LIKE', '%' . $filter['email'] . '%');
        }
    
        if (!empty($filter['user_roles_id'])) {
            $user->where('user_roles_id', $filter['user_roles_id']);
        }
    
        $user->orderBy('name', 'ASC');
        
        return $user->get();
    }
    
    public function getById(string $id) // Untuk mengambil user berdasarkan id
    {
        return $this->find($id);
    }

    public function store(array $payload) // Untuk membuat user
    {
        return $this->create($payload);
    }

}
