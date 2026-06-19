<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Entry;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UploadController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'price' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'status' => ['required', 'in:draft,published'],
            'csv_file' => ['required', 'file', 'mimes:csv,txt'],
        ]);

        $collection = DB::transaction(function () use ($request, $data) {
            $collection = Auth::user()->collections()->create([
                'category_id' => $data['category_id'] ?? null,
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'price' => $data['price'] ?? 0,
                'status' => $data['status'],
                'type' => 'upload',
            ]);

            $file = fopen($request->file('csv_file')->getRealPath(), 'r');
            $headers = fgetcsv($file);

            if (! $headers) {
                throw new \RuntimeException('The CSV file is empty or invalid.');
            }

            $questions = [];
            $position = 0;

            foreach ($headers as $header) {
                $header = trim($header);

                if ($header === '') {
                    continue;
                }

                $questions[] = Question::create([
                    'collection_id' => $collection->id,
                    'title' => $header,
                    'type' => 'text',
                    'position' => $position++,
                ]);
            }

            while (($row = fgetcsv($file)) !== false) {
                if (count(array_filter($row, fn ($v) => trim((string) $v) !== '')) === 0) {
                    continue;
                }

                $raw = [];

                foreach ($row as $index => $value) {
                    if (! isset($questions[$index])) {
                        continue;
                    }

                    $value = trim((string) $value);

                    if ($value !== '') {
                        $raw[$questions[$index]->title] = $value;
                    }
                }

                Entry::create([
                    'collection_id' => $collection->id,
                    'user_id' => Auth::id(),
                    'raw_data' => $raw,
                    'status' => 'raw',
                ]);
            }

            fclose($file);

            return $collection;
        });

        Activity::log(Auth::id(), 'collection', 'Dataset imported', $collection->title.' was imported from CSV.');

        return redirect()->route('marketplace.show', $collection)
            ->with('success', 'Dataset imported. Run Clean 1 to refine it.');
    }
}
