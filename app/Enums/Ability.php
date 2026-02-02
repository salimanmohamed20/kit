<?php
declare(strict_types=1);
namespace App\Enums;

enum Ability: string
{
     case All = '*';
 case CreateUsers = 'create:users';
 case UpdateUsers = 'update:users';
 case ViewUsers = 'view:users';
}