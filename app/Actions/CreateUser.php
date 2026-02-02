<?php

declare(strict_types=1);

namespace App\Actions;

use Illuminate\Database\DatabaseManager;
use App\DataObjects\StoreUser;
use App\Models\User;

final readonly class CreateUser
{
    public function __construct(
        private DatabaseManager $database,
    ) {}

    public function handle(StoreUser $user): void
    {
        $this->database->transaction(function () use ($user) {
            User::query()->create(
                $user->toArray()
            );
        });
    }
}
