<?php

namespace App\Imports;

use App\Models\Question;
use App\Models\QuestionCategory;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\DB;

class QuestionsImport implements ToCollection, WithHeadingRow
{
    /**
    * @param Collection $rows
    */
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) 
        {
            // Find the category ID based on the name in the Excel file.
            // If the category doesn't exist, skip this row.
            $category = QuestionCategory::where('name', $row['kategori'])->first();
            if (!$category) {
                continue; // Skip this row if the category is not found
            }

            // Use a database transaction to ensure all parts of the question are saved together.
            DB::transaction(function () use ($row, $category) {
                // 1. Create the main question
                $question = Question::create([
                    'question_category_id' => $category->id,
                    'content'              => $row['pertanyaan'],
                ]);

                // 2. Create the answer options
                $question->options()->create(['content' => $row['opsi_a'], 'score' => $row['skor_a']]);
                $question->options()->create(['content' => $row['opsi_b'], 'score' => $row['skor_b']]);
                $question->options()->create(['content' => $row['opsi_c'], 'score' => $row['skor_c']]);
                $question->options()->create(['content' => $row['opsi_d'], 'score' => $row['skor_d']]);
                $question->options()->create(['content' => $row['opsi_e'], 'score' => $row['skor_e']]);

                // 3. Create the explanation
                $question->explanation()->create(['content' => $row['pembahasan']]);
            });
        }
    }
}