<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $courses = [
            [
                'code' => 'CCIT 106',
                'name' => 'Application Development and Emerging Technologies',
                'description' => 'This course covers modern application development techniques and emerging technologies in the software industry.',
                'status' => 'active',
                'instructor_id' => null,
            ],
            [
                'code' => 'IT 317 A',
                'name' => 'Systems Integration and Architecture',
                'description' => 'Study of systems integration principles and architectural patterns for enterprise applications.',
                'status' => 'active',
                'instructor_id' => null,
            ],
            [
                'code' => 'IT 3110',
                'name' => 'Quantitative Methods',
                'description' => 'Introduction to quantitative methods and statistical analysis for information technology.',
                'status' => 'active',
                'instructor_id' => null,
            ],
            [
                'code' => 'ITA 315',
                'name' => 'Methods of Research in Computing',
                'description' => 'Research methodologies and techniques specific to computing and information technology.',
                'status' => 'active',
                'instructor_id' => null,
            ],
            [
                'code' => 'ELECT 1B',
                'name' => 'Elective 1: Web Systems Technology 2',
                'description' => 'Advanced web systems development and modern web technologies.',
                'status' => 'active',
                'instructor_id' => null,
            ],
            [
                'code' => 'ELECT 2B',
                'name' => 'Elective 2: Digital Forensics',
                'description' => 'Introduction to digital forensics techniques and tools for investigating cybercrimes.',
                'status' => 'active',
                'instructor_id' => null,
            ],
            [
                'code' => 'ITA 3110',
                'name' => 'English Proficiency Program',
                'description' => 'Enhancing English language skills for IT professionals and academic purposes.',
                'status' => 'active',
                'instructor_id' => null,
            ],
            [
                'code' => 'GE6',
                'name' => 'Art Appreciation',
                'description' => 'Study of various art forms and their cultural significance in society.',
                'status' => 'active',
                'instructor_id' => null,
            ],
            [
                'code' => 'IT 329',
                'name' => 'Social and Professional Issues',
                'description' => 'Exploration of social, ethical, and professional issues in information technology.',
                'status' => 'active',
                'instructor_id' => null,
            ],
            [
                'code' => 'IT 3210',
                'name' => 'Information Assurance and Security',
                'description' => 'Principles and practices of information security and assurance.',
                'status' => 'active',
                'instructor_id' => null,
            ],
            [
                'code' => 'IT 3211',
                'name' => 'Capstone Project 1',
                'description' => 'First part of the capstone project focusing on project planning and initial implementation.',
                'status' => 'active',
                'instructor_id' => null,
            ],
            [
                'code' => 'ELECT 3C',
                'name' => 'Elective 3',
                'description' => 'Third elective course allowing students to specialize in a chosen IT area.',
                'status' => 'active',
                'instructor_id' => null,
            ],
            [
                'code' => 'ELECT 4A',
                'name' => 'Elective 4',
                'description' => 'Fourth elective course for advanced specialization in IT topics.',
                'status' => 'active',
                'instructor_id' => null,
            ],
            [
                'code' => 'GE ELECT 8',
                'name' => 'Reading Visual Art',
                'description' => 'Analysis and interpretation of visual art forms across different cultures and periods.',
                'status' => 'active',
                'instructor_id' => null,
            ],
        ];

        foreach ($courses as $course) {
            Course::create($course);
        }
    }
}