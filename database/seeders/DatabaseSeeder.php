<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Добавляем тестового пользователя
        $this->call(UserSeeder::class);

        // Добавляем темы физики
        $this->call(TopicSeeder::class);

        // Добавляем уроки по темам
        $this->call(LessonSeeder::class);

        // Добавляем формулы
        $this->call(FormulaSeeder::class);

        // Добавляем примеры задач
        $this->call(ExampleSeeder::class);
    }
}
