<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CollectionController extends Controller
{
    public function index()
    {
        $collections = Auth::user()->collections()
            ->with('category')
            ->withCount('entries')
            ->latest()
            ->get();

        return view('collections.index', compact('collections'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('collections.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        $collection = DB::transaction(function () use ($data, $request) {
            $collection = Auth::user()->collections()->create([
                'category_id' => $data['category_id'] ?? null,
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'price' => $data['price'] ?? 0,
                'status' => $data['status'],
                'type' => 'survey',
            ]);

            $this->syncQuestions($collection, $request->input('questions', []));

            return $collection;
        });

        Activity::log(Auth::id(), 'collection', 'Collection created', $collection->title.' is now '.$collection->status.'.');

        return redirect()->route('collections.index')->with('success', '"'.$collection->title.'" was created successfully.');
    }

    public function edit(Collection $collection)
    {
        $this->authorizeOwner($collection);
        $collection->load('questions');
        $categories = Category::orderBy('name')->get();

        return view('collections.edit', compact('collection', 'categories'));
    }

    public function update(Request $request, Collection $collection)
    {
        $this->authorizeOwner($collection);
        $data = $this->validateData($request);

        DB::transaction(function () use ($collection, $data, $request) {
            $collection->update([
                'category_id' => $data['category_id'] ?? null,
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'price' => $data['price'] ?? 0,
                'status' => $data['status'],
            ]);

            $collection->questions()->delete();
            $this->syncQuestions($collection, $request->input('questions', []));
        });

        return redirect()->route('collections.index')->with('success', '"'.$collection->title.'" was updated.');
    }

    public function destroy(Collection $collection)
    {
        $this->authorizeOwner($collection);
        $title = $collection->title;
        $collection->delete();

        return redirect()->route('collections.index')->with('success', '"'.$title.'" was deleted.');
    }

    public function export(Collection $collection): StreamedResponse
    {
        abort_unless($collection->user_id === Auth::id() || $collection->purchasedBy(Auth::user()), 403);

        $collection->load(['questions', 'entries']);
        $headers = $collection->questions->pluck('title')->all();
        $filename = $collection->slug.'-'.$collection->cleanState().'.csv';

        return response()->streamDownload(function () use ($collection, $headers) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $headers);

            foreach ($collection->entries as $entry) {
                $source = $entry->clean2_data ?? $entry->clean1_data ?? $entry->raw_data ?? [];
                $row = [];

                foreach ($collection->questions as $question) {
                    $row[] = $source[$question->title] ?? '';
                }

                fputcsv($out, $row);
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'price' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'status' => ['required', 'in:draft,published'],
            'questions' => ['array'],
            'questions.*.text' => ['required_with:questions', 'string', 'max:255'],
            'questions.*.type' => ['required_with:questions', 'in:text,paragraph,choice,number'],
            'questions.*.options' => ['array'],
        ]);
    }

    private function syncQuestions(Collection $collection, array $questions): void
    {
        foreach (array_values($questions) as $i => $q) {
            if (empty($q['text'])) {
                continue;
            }

            $options = array_values(array_filter($q['options'] ?? [], fn ($o) => filled($o)));

            Question::create([
                'collection_id' => $collection->id,
                'title' => $q['text'],
                'type' => $q['type'] ?? 'text',
                'options' => ($q['type'] ?? null) === 'choice' ? $options : null,
                'position' => $i,
            ]);
        }
    }

    private function authorizeOwner(Collection $collection): void
    {
        abort_unless($collection->user_id === Auth::id(), 403);
    }
}
