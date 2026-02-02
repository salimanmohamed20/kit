<?php
declare(strict_types=1);
namespace App\DataObjects;


final readonly class StoreUser
{
    public function __construct(
        public string $name,
        public string $email,
        public string $password,
        public string $role_id,
    ){}

    public function toArray(): array
    {
        return [
            'name'=>$this->name,
            'email'=>$this->email,
            'password'=>$this->password,
            'role_id'=>$this->role_id,
        ];
    }
}

