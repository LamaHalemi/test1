<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Blog::create([
            'title'        =>'fast food',
            'content'       =>'llllllllllllllllllllllllllllll',
            'image'    =>null,
            'user_id'      =>1,
        ]);
        Blog::create([
            'title'        =>'healthy food',
            'content'       =>'llllllllllllllllllllllllllllll',
            'image'    =>null,
            'user_id'      =>2,
        ]);


}
}
