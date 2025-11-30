<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Topic;
use App\Models\Page;

class TopicSeeder extends Seeder
{
    public function run()
    {
        $t = Topic::create([
            'title' => 'Законы Ньютона',
            'slug' => 'newtons-laws',
            'description' => 'Основные законы динамики по Ньютону',
            'background_type' => 'mechanics'
        ]);

        $t->pages()->create([
            'title' => 'Введение',
            'slug' => 'introduction',
            'content' => "Короткое определение законов Ньютона...",
            'formula' => 'F = m \\cdot a',
            'examples' => json_encode(["Блок 1: тележка", "Блок 2: падение тела"]),
            'youtube' => 'https://youtu.be/dQw4w9WgXcQ',
            'order' => 0
        ]);
    }
}

