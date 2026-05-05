<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserCrudTest extends TestCase
{


    /** @test */
    public function test_user_crud_operations()
    {

        $user = User::create([
            'fio' => 'Тестовый Пользователь',
            'login' => 'testuser',
            'email' => 'test@example.com',
            'password' => bcrypt('secret'),
            'role' => 'user'
        ]);

        $this->assertDatabaseHas('users', ['email' => 'test@example.com']);


        $foundUser = User::where('login', 'testuser')->first();

        $this->assertNotNull($foundUser);
        $this->assertEquals('Тестовый Пользователь', $foundUser->fio);


        $foundUser->update([
            'fio' => 'Обновленное Имя'
        ]);

        $this->assertDatabaseHas('users', [
            'login' => 'testuser',
            'fio' => 'Обновленное Имя'
        ]);


        $foundUser->delete();

        $this->assertDatabaseMissing('users', ['login' => 'testuser']);
    }
}
