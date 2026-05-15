<?php
namespace App\Enums;

enum UserStatus: string
{
    case Active = 'active';
    case InActive = 'in_active';
    case Banned = 'banned';
}