<?php

namespace App\Http\Requests\Api\V1;

use App\DataObjects\StoreUser;
use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name'=>'required|string|max:255',
            'email'=>'required|string|email|max:255|unique:users',
            'password'=>'required|string|min:8|max:255',
            'role_id'=>'required|exists:roles,id',
        ];
    }

    public function payload(): StoreUser
    {
       return new StoreUser(
            $this->string('name')->toString(),
            $this->string('email')->toString(),
            $this->string('password')->toString(),
            $this->string('role_id')->toString(),
       );
    }
}
