<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use App\Models\User;

class UserTest extends TestCase
{
    public function testUserCreation()
    {
        $user = new User();
        $user->name = 'Test User';
        $user->email = 'test@exemplo.com';
        $user->password = 'password123';
        
        $this->assertEquals('Test User', $user->name);
        $this->assertEquals('test@exemplo.com', $user->email);
    }
}
