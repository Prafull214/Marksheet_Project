<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    /**
     * Seed the 8 common Class 10 subjects.
     */
    public function run(): void
    {
        $subjects = [
            ['code' => 'ENG101', 'name' => 'English', 'max_marks' => 100, 'passing_marks' => 33, 'is_active' => true],
            ['code' => 'HIN102', 'name' => 'Hindi', 'max_marks' => 100, 'passing_marks' => 33, 'is_active' => true],
            ['code' => 'MAT103', 'name' => 'Mathematics', 'max_marks' => 100, 'passing_marks' => 33, 'is_active' => true],
            ['code' => 'SCI104', 'name' => 'Science', 'max_marks' => 100, 'passing_marks' => 33, 'is_active' => true],
            ['code' => 'SST105', 'name' => 'Social Science', 'max_marks' => 100, 'passing_marks' => 33, 'is_active' => true],
            ['code' => 'INF106', 'name' => 'Information Technology', 'max_marks' => 100, 'passing_marks' => 33, 'is_active' => true],
            ['code' => 'SAN107', 'name' => 'Sanskrit', 'max_marks' => 100, 'passing_marks' => 33, 'is_active' => true],
            ['code' => 'PHE108', 'name' => 'Physical & Health Education', 'max_marks' => 100, 'passing_marks' => 33, 'is_active' => true],
        ];

        foreach ($subjects as $subject) {
            Subject::updateOrCreate(
                ['code' => $subject['code']],
                $subject
            );
        }
    }
}
