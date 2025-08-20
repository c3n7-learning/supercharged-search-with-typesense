<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Rap2hpoutre\FastExcel\FastExcel;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dataPath = base_path("database/seeders/data/edx_courses.csv");
        // (new FastExcel())->import($dataPath, function (array $line) {
        //     return Course::factory()
        //         ->create([
        //             'name' => $line['Name'],
        //             'description' => $line['About']
        //         ]);
        // });

        (new FastExcel())->import($dataPath)
            ->chunk(500)
            ->each(function (Collection $chunk) {
                $data = $chunk
                    ->map(function (array $line) {
                        return Course::factory()->make([
                            'name' => $line['Name'],
                            'description' => $line['Course Description'],
                            'created_at' => now()
                        ]);
                    })
                    ->toArray();

                Course::insert($data);
            });
    }
}
