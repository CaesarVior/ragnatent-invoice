<?php

namespace App\Models;

use App\Http\Traits\Uuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RoleModel extends Model
{
    use HasFactory, SoftDeletes, Uuid;

    public $timestamps = true;
    protected $fillable = [
        'name',
        'access',
    ];

    protected $table = 'user_roles';

    public function drop(string $id)
    {
        return $this->find($id)->delete();
    }

    public function edit(array $payload, string $id)
    {
        return $this->find($id)->update($payload);
    }

    public function getAll(array $filter, int $page = 1, int $itemPerPage = 10, string $sort = '')
    {
        $sort = $sort ?: 'id DESC'; 
        $itemPerPage = max($itemPerPage, 1); 
        $skip = ($page - 1) * $itemPerPage;
    
        $user = $this->query();
    
        if (! empty($filter['name'])) {
            $user->where('name', 'LIKE', '%'.$filter['name'].'%');
        }
    
        if (! empty($filter['email'])) {
            $user->where('email', 'LIKE', '%'.$filter['email'].'%');
        }
    
        $total = $user->count();
        $list = $user->skip($skip)->take($itemPerPage)->orderByRaw($sort)->get();
    
        return [
            'total' => $total,
            'data' => $list,
        ];
    }
    

    public function getById(string $id)
    {
        return $this->find($id);
    }

    public function store(array $payload)
    {
        return $this->create($payload);
    }
}
