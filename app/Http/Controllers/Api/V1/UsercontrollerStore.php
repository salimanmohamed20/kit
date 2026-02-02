<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\CreateUser;
use App\DataObjects\StoreUser;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Responses\MessageResponse;
use Illuminate\Container\Attributes\CurrentUser;


use App\Models\User;
use App\Http\Requests\Api\V1\UserRequest;

class UsercontrollerStore extends Controller
{
    public function __invoke(
        UserRequest $request,
        CreateUser $createUser,
        #[CurrentUser] User $authUser
    ) {
        $authUser->can('create-users');

        $createUser->handle(
            $request->payload()
        );

        return new MessageResponse('User created successfully');
    }
}

