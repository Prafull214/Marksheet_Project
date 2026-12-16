<?php

namespace Database\Seeders;

use App\Models\Mark;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Database\Seeder;

class StudentMarkSeeder extends Seeder
{
    /**
     * Seed 20 Indian Class 10 students and their marks across 8 subjects.
     */
    public function run(): void
    {
        $subjects = Subject::orderBy('id')->get();
        if ($subjects->isEmpty()) {
            return;
        }

        // [roll, name, father, mother, dob, gender, section, [8 subject marks]]
        $records = [
            ['1001', 'Aarav Sharma', 'Rajesh Sharma', 'Sunita Sharma', '2011-04-12', 'Male', 'A', [92, 88, 97, 95, 90, 96, 91, 94]],
            ['1002', 'Ananya Iyer', 'Subramanian Iyer', 'Lakshmi Iyer', '2011-06-21', 'Female', 'A', [95, 91, 96, 94, 93, 98, 94, 95]],
            ['1003', 'Vivaan Patel', 'Mahesh Patel', 'Kiran Patel', '2011-01-15', 'Male', 'A', [82, 79, 88, 84, 80, 90, 76, 85]],
            ['1004', 'Diya Nair', 'Suresh Nair', 'Meera Nair', '2011-08-03', 'Female', 'A', [89, 85, 84, 87, 88, 92, 83, 86]],
            ['1005', 'Aditya Verma', 'Anil Verma', 'Rekha Verma', '2011-03-19', 'Male', 'A', [74, 71, 78, 75, 72, 81, 69, 77]],
            ['1006', 'Ishita Chatterjee', 'Debashis Chatterjee', 'Anjali Chatterjee', '2011-09-27', 'Female', 'A', [91, 86, 89, 90, 92, 93, 85, 88]],
            ['1007', 'Rohan Kulkarni', 'Prakash Kulkarni', 'Sneha Kulkarni', '2011-05-08', 'Male', 'A', [68, 64, 73, 70, 66, 75, 62, 74]],
            ['1008', 'Kavya Reddy', 'Venkatesh Reddy', 'Padma Reddy', '2011-11-14', 'Female', 'A', [85, 82, 91, 88, 84, 94, 80, 87]],
            ['1009', 'Arjun Singh', 'Vikram Singh', 'Pooja Singh', '2011-02-26', 'Male', 'A', [58, 55, 62, 59, 57, 65, 53, 68]],
            ['1010', 'Sanya Malhotra', 'Rohit Malhotra', 'Neha Malhotra', '2011-07-09', 'Female', 'A', [79, 76, 81, 77, 80, 84, 74, 82]],
            ['1011', 'Kabir Joshi', 'Deepak Joshi', 'Shalini Joshi', '2011-10-18', 'Male', 'B', [48, 52, 28, 45, 50, 56, 44, 61]], // Fail in Math
            ['1012', 'Meera Deshmukh', 'Sanjay Deshmukh', 'Vandana Deshmukh', '2011-12-02', 'Female', 'B', [87, 84, 86, 85, 89, 90, 81, 88]],
            ['1013', 'Devansh Gupta', 'Manoj Gupta', 'Ritu Gupta', '2011-03-30', 'Male', 'B', [63, 60, 67, 64, 61, 70, 58, 69]],
            ['1014', 'Priya Menon', 'Ramesh Menon', 'Geetha Menon', '2011-05-25', 'Female', 'B', [76, 74, 79, 78, 75, 83, 72, 80]],
            ['1015', 'Harshvardhan Tiwari', 'Alok Tiwari', 'Suman Tiwari', '2011-01-29', 'Male', 'B', [42, 46, 39, 31, 44, 49, 29, 55]], // Fail in Science & Sanskrit
            ['1016', 'Nandini Bansal', 'Gaurav Bansal', 'Kavita Bansal', '2011-08-17', 'Female', 'B', [90, 88, 93, 91, 87, 95, 86, 92]],
            ['1017', 'Siddharth Rao', 'Kishore Rao', 'Bhavana Rao', '2011-04-06', 'Male', 'B', [71, 68, 74, 72, 69, 78, 66, 75]],
            ['1018', 'Tanvi Kapoor', 'Nitin Kapoor', 'Seema Kapoor', '2011-06-11', 'Female', 'B', [83, 80, 85, 82, 84, 88, 79, 86]],
            ['1019', 'Yashwant Yadav', 'Rambabu Yadav', 'Savita Yadav', '2011-09-04', 'Male', 'B', [54, 59, 51, 53, 56, 60, 50, 64]],
            ['1020', 'Riya Mukherjee', 'Soumen Mukherjee', 'Rupa Mukherjee', '2011-11-23', 'Female', 'B', [77, 75, 82, 79, 76, 85, 73, 81]],
        ];

        foreach ($records as $data) {
            [$roll, $name, $father, $mother, $dob, $gender, $section, $scores] = $data;

            $student = Student::updateOrCreate(
                ['roll_number' => $roll],
                [
                    'name' => $name,
                    'father_name' => $father,
                    'mother_name' => $mother,
                    'dob' => $dob,
                    'gender' => $gender,
                    'class_name' => '10th',
                    'section' => $section,
                    'status' => 'active',
                ]
            );

            foreach ($subjects->values() as $index => $subject) {
                $score = $scores[$index] ?? 0;
                Mark::updateOrCreate(
                    [
                        'student_id' => $student->id,
                        'subject_id' => $subject->id,
                    ],
                    ['marks_obtained' => $score]
                );
            }
        }
    }
}
