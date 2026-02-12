<?php

namespace App\Http\Resources;

use JsonSerializable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'nis' => $this->nis,
            'name' => $this->name,
            'email' => $this->email,
            'photo_url' => ! empty($this->photo) ? Storage::disk('public')->url($this->photo) : Storage::disk('public')->url('../assets/img/no-image.png'),
            'phone_number' => $this->phone_number,
            'updated_security' => $this->updated_security,
            'created_by' => 'Admin Email Generator',
            'user_roles_id' => (string) $this->user_roles_id,
            'user_roles_name' => $this->role->name,
            'access' => isset($this->role->access) ? json_decode($this->role->access) : [],
        ];
    }
}
