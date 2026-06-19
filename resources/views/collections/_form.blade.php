@php
    $initialQuestions = isset($collection) && $collection->questions->count()
        ? $collection->questions->map(fn ($q) => [
            'text' => $q->title,
            'type' => $q->type,
            'options' => $q->options ?? [],
        ])->values()
        : [['text' => '', 'type' => 'text', 'options' => []]];

    $typeOptions = [
        'text' => ['label' => 'Short text', 'icon' => 'minus'],
        'paragraph' => ['label' => 'Paragraph', 'icon' => 'align-left'],
        'choice' => ['label' => 'Multiple choice', 'icon' => 'list'],
        'number' => ['label' => 'Number', 'icon' => 'hash'],
    ];

    $val = fn ($field, $default = '') => old($field, isset($collection) ? $collection->{$field} : $default);
    $statusVal = old('status', isset($collection) ? $collection->status : 'draft');
    $categoryVal = old('category_id', isset($collection) ? $collection->category_id : '');
@endphp

<div x-data="{ mode: 'build' }">
    @if ($showImport)
        <div class="mt-6 inline-flex rounded-xl border border-slate-200 bg-white p-1 shadow-sm">
            <button type="button" @click="mode = 'build'" :class="mode === 'build' ? 'dc-spectrum text-white shadow-glow' : 'text-slate-500 hover:text-slate-900'" class="flex items-center gap-2 rounded-lg px-4 py-2 text-sm font-medium transition">
                <i data-lucide="list-plus" class="h-4 w-4"></i> Build a survey
            </button>
            <button type="button" @click="mode = 'import'" :class="mode === 'import' ? 'dc-spectrum text-white shadow-glow' : 'text-slate-500 hover:text-slate-900'" class="flex items-center gap-2 rounded-lg px-4 py-2 text-sm font-medium transition">
                <i data-lucide="upload" class="h-4 w-4"></i> Import CSV
            </button>
        </div>
    @endif

    <form method="POST" action="{{ $action }}" x-show="mode === 'build'" class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3"
          x-data="{
              questions: @js($initialQuestions),
              addQuestion() { this.questions.push({ text: '', type: 'text', options: [] }); this.refresh(); },
              removeQuestion(i) { this.questions.splice(i, 1); this.refresh(); },
              setType(i, t) { this.questions[i].type = t; if (t === 'choice' && this.questions[i].options.length === 0) this.questions[i].options.push(''); this.refresh(); },
              addOption(i) { this.questions[i].options.push(''); this.refresh(); },
              removeOption(i, oi) { this.questions[i].options.splice(oi, 1); this.refresh(); },
              refresh() { this.$nextTick(() => window.lucide && window.lucide.createIcons()); }
          }">
        @csrf
        @if ($method !== 'POST') @method($method) @endif

        <div class="space-y-6 lg:col-span-2">
            <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-card">
                <h2 class="font-display text-lg font-semibold text-slate-900">Details</h2>
                <div class="mt-5 space-y-5">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">Title</label>
                        <input type="text" name="title" value="{{ $val('title') }}" required placeholder="e.g. Coffee Habits 2026" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm shadow-sm transition focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">Description</label>
                        <textarea name="description" rows="3" placeholder="What is this dataset about?" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm placeholder:text-slate-400 shadow-sm transition focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100">{{ $val('description') }}</textarea>
                    </div>
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-slate-700">Category</label>
                            <select name="category_id" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm shadow-sm transition focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100">
                                <option value="">Uncategorized</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected((string) $categoryVal === (string) $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-slate-700">Price (IDR)</label>
                            <input type="number" name="price" min="0" step="1000" value="{{ $val('price', 0) }}" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm shadow-sm transition focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100">
                        </div>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-card">
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-lg font-semibold text-slate-900">Questions</h2>
                    <button type="button" @click="addQuestion()" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-1.5 text-sm font-medium text-slate-600 transition hover:border-indigo-200 hover:text-indigo-600">
                        <i data-lucide="plus" class="h-4 w-4"></i> Add question
                    </button>
                </div>

                <div class="mt-5 space-y-4">
                    <template x-for="(q, i) in questions" :key="i">
                        <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4">
                            <div class="flex items-start gap-3">
                                <span class="mt-2 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-white font-mono text-xs font-semibold text-slate-500 shadow-sm" x-text="i + 1"></span>
                                <div class="flex-1">
                                    <input type="text" :name="`questions[${i}][text]`" x-model="q.text" placeholder="Question text" class="w-full rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-sm shadow-sm transition focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100">
                                    <input type="hidden" :name="`questions[${i}][type]`" :value="q.type">

                                    <div class="mt-2.5 flex flex-wrap gap-1.5">
                                        @foreach ($typeOptions as $key => $opt)
                                            <button type="button" @click="setType(i, '{{ $key }}')" :class="q.type === '{{ $key }}' ? 'border-indigo-300 bg-indigo-50 text-indigo-700' : 'border-slate-200 bg-white text-slate-500 hover:text-slate-700'" class="inline-flex items-center gap-1.5 rounded-lg border px-2.5 py-1 text-xs font-medium transition">
                                                <i data-lucide="{{ $opt['icon'] }}" class="h-3.5 w-3.5"></i> {{ $opt['label'] }}
                                            </button>
                                        @endforeach
                                    </div>

                                    <div x-show="q.type === 'choice'" x-cloak class="mt-3 space-y-2">
                                        <template x-for="(opt, oi) in q.options" :key="oi">
                                            <div class="flex items-center gap-2">
                                                <i data-lucide="circle" class="h-3.5 w-3.5 text-slate-300"></i>
                                                <input type="text" :name="`questions[${i}][options][]`" x-model="q.options[oi]" placeholder="Option" class="flex-1 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-sm shadow-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                                                <button type="button" @click="removeOption(i, oi)" class="text-slate-300 hover:text-rose-500"><i data-lucide="x" class="h-4 w-4"></i></button>
                                            </div>
                                        </template>
                                        <button type="button" @click="addOption(i)" class="inline-flex items-center gap-1.5 text-xs font-medium text-indigo-600 hover:text-indigo-700"><i data-lucide="plus" class="h-3.5 w-3.5"></i> Add option</button>
                                    </div>
                                </div>
                                <button type="button" @click="removeQuestion(i)" x-show="questions.length > 1" class="mt-1.5 flex h-7 w-7 items-center justify-center rounded-lg text-slate-300 transition hover:bg-rose-50 hover:text-rose-500">
                                    <i data-lucide="trash-2" class="h-4 w-4"></i>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <div class="lg:col-span-1">
            <div class="space-y-5 lg:sticky lg:top-24">
                <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-card">
                    <h3 class="font-display text-base font-semibold text-slate-900">Visibility</h3>
                    <div class="mt-3 space-y-2">
                        <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-3 transition has-[:checked]:border-indigo-300 has-[:checked]:bg-indigo-50/50">
                            <input type="radio" name="status" value="draft" @checked($statusVal === 'draft') class="mt-0.5 h-4 w-4 border-slate-300 text-indigo-600 focus:ring-indigo-200">
                            <span><span class="block text-sm font-medium text-slate-900">Draft</span><span class="block text-xs text-slate-500">Only you can see it</span></span>
                        </label>
                        <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-3 transition has-[:checked]:border-indigo-300 has-[:checked]:bg-indigo-50/50">
                            <input type="radio" name="status" value="published" @checked($statusVal === 'published') class="mt-0.5 h-4 w-4 border-slate-300 text-indigo-600 focus:ring-indigo-200">
                            <span><span class="block text-sm font-medium text-slate-900">Published</span><span class="block text-xs text-slate-500">Listed in the marketplace</span></span>
                        </label>
                    </div>
                    <button type="submit" class="dc-spectrum mt-5 inline-flex w-full items-center justify-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold text-white shadow-glow transition hover:brightness-110">
                        <i data-lucide="check" class="h-4 w-4"></i> {{ isset($collection) ? 'Save changes' : 'Create collection' }}
                    </button>
                </div>

                <div class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-card">
                    <p class="flex items-center gap-2 text-sm font-semibold text-slate-900"><i data-lucide="lightbulb" class="h-4 w-4 text-amber-500"></i> Tip</p>
                    <p class="mt-1.5 text-xs leading-relaxed text-slate-500">After collecting entries, run Clean 1 (free) to strip personal data, then Clean 2 to fully refine before selling.</p>
                </div>
            </div>
        </div>
    </form>

    @if ($showImport)
        <form method="POST" action="{{ route('collections.import') }}" enctype="multipart/form-data" x-show="mode === 'import'" x-cloak class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
            @csrf
            <div class="space-y-6 lg:col-span-2">
                <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-card">
                    <h2 class="font-display text-lg font-semibold text-slate-900">Import from CSV</h2>
                    <p class="mt-1 text-sm text-slate-500">Each column becomes a field, each row becomes an entry.</p>
                    <div class="mt-5 space-y-5">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-slate-700">Title</label>
                            <input type="text" name="title" value="{{ old('title') }}" required class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm shadow-sm transition focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100">
                        </div>
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-slate-700">Category</label>
                                <select name="category_id" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm shadow-sm transition focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100">
                                    <option value="">Uncategorized</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-slate-700">Price (IDR)</label>
                                <input type="number" name="price" min="0" step="1000" value="{{ old('price', 0) }}" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm shadow-sm transition focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100">
                            </div>
                        </div>
                        <div x-data="{ name: '' }">
                            <label class="mb-1.5 block text-sm font-medium text-slate-700">CSV file</label>
                            <label class="flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-slate-200 px-4 py-8 text-center transition hover:border-indigo-300 hover:bg-slate-50">
                                <span class="flex h-11 w-11 items-center justify-center rounded-full bg-slate-100 text-slate-500"><i data-lucide="file-spreadsheet" class="h-5 w-5"></i></span>
                                <p class="mt-3 text-sm font-medium text-slate-700" x-show="!name">Drop CSV or <span class="text-indigo-600">browse</span></p>
                                <p class="mt-3 flex items-center gap-1.5 text-sm font-medium text-emerald-600" x-show="name" x-cloak><i data-lucide="check-circle-2" class="h-4 w-4"></i><span x-text="name"></span></p>
                                <input type="file" name="csv_file" accept=".csv,text/csv" required class="hidden" @change="name = $event.target.files[0]?.name ?? ''">
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="lg:col-span-1">
                <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-card lg:sticky lg:top-24">
                    <h3 class="font-display text-base font-semibold text-slate-900">Visibility</h3>
                    <div class="mt-3 space-y-2">
                        <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-3 transition has-[:checked]:border-indigo-300 has-[:checked]:bg-indigo-50/50">
                            <input type="radio" name="status" value="draft" checked class="mt-0.5 h-4 w-4 border-slate-300 text-indigo-600 focus:ring-indigo-200">
                            <span><span class="block text-sm font-medium text-slate-900">Draft</span><span class="block text-xs text-slate-500">Only you can see it</span></span>
                        </label>
                        <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-3 transition has-[:checked]:border-indigo-300 has-[:checked]:bg-indigo-50/50">
                            <input type="radio" name="status" value="published" class="mt-0.5 h-4 w-4 border-slate-300 text-indigo-600 focus:ring-indigo-200">
                            <span><span class="block text-sm font-medium text-slate-900">Published</span><span class="block text-xs text-slate-500">Listed in the marketplace</span></span>
                        </label>
                    </div>
                    <button type="submit" class="dc-spectrum mt-5 inline-flex w-full items-center justify-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold text-white shadow-glow transition hover:brightness-110">
                        <i data-lucide="upload" class="h-4 w-4"></i> Import dataset
                    </button>
                </div>
            </div>
        </form>
    @endif
</div>
