<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\HomepageSection;
use App\Models\NewsletterSubscriber;
use App\Models\Tag;
use App\Support\ArticleHtmlSanitizer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $articles = Article::query()
            ->with('category')
            ->latest('updated_at')
            ->paginate(8);

        $counts = [
            'articles' => Article::count(),
            'published' => Article::published()->count(),
            'drafts' => Article::where('status', 'draft')->count(),
            'categories' => Category::count(),
            'subscribers' => NewsletterSubscriber::count(),
        ];

        return view('admin.dashboard', compact('articles', 'counts'));
    }

    public function createArticle(): View
    {
        return $this->articleForm(new Article(['status' => 'draft']));
    }

    public function editArticle(Article $article): View
    {
        $article->load('tags');

        return $this->articleForm($article);
    }

    private function articleForm(Article $article): View
    {
        $categories = Category::query()->orderBy('name')->get();
        $tagNames = $article->exists ? $article->tags->pluck('name')->implode(', ') : '';

        return view('admin.articles.form', compact('article', 'categories', 'tagNames'));
    }

    public function storeArticle(Request $request): RedirectResponse
    {
        return $this->saveArticle($request, new Article);
    }

    public function updateArticle(Request $request, Article $article): RedirectResponse
    {
        return $this->saveArticle($request, $article);
    }

    private function saveArticle(Request $request, Article $article): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'slug' => [
                'required',
                'string',
                'max:180',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('articles', 'slug')->ignore($article->id),
            ],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'new_category_name' => ['nullable', 'string', 'max:80', 'required_with:new_category_slug'],
            'new_category_slug' => [
                'nullable',
                'string',
                'max:100',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                'not_in:admin,buscar,noticias,up',
                'required_with:new_category_name',
                'unique:categories,slug',
            ],
            'tags' => ['nullable', 'string', 'max:500'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'image_alt' => ['nullable', 'string', 'max:180'],
            'seo_title' => ['nullable', 'string', 'max:180'],
            'seo_description' => ['nullable', 'string', 'max:300'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'published_at' => ['nullable', 'date'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($request, $article, $validated): void {
            $previousSlug = $article->slug;
            $wasExisting = $article->exists;
            $categoryId = $validated['category_id'] ?? null;

            if (! empty($validated['new_category_name'])) {
                $category = Category::create([
                    'name' => $validated['new_category_name'],
                    'slug' => $validated['new_category_slug'],
                    'is_active' => true,
                ]);
                $categoryId = $category->id;
            }

            $isFeatured = ($validated['status'] === 'published')
                && $request->boolean('is_featured');

            if ($isFeatured) {
                Article::query()
                    ->where('is_featured', true)
                    ->where('id', '!=', $article->id ?? 0)
                    ->update(['is_featured' => false]);
            }

            $article->fill([
                'user_id' => $article->user_id ?? $request->user()->id,
                'category_id' => $categoryId,
                'title' => $validated['title'],
                'slug' => $validated['slug'],
                'excerpt' => $validated['excerpt'] ?? null,
                'body' => ArticleHtmlSanitizer::sanitize($validated['body']),
                'image_alt' => $validated['image_alt'] ?? null,
                'seo_title' => $validated['seo_title'] ?? null,
                'seo_description' => $validated['seo_description'] ?? null,
                'status' => $validated['status'],
                'is_featured' => $isFeatured,
                'published_at' => $validated['published_at']
                    ?? $article->published_at
                    ?? ($validated['status'] === 'published' ? now() : null),
            ]);

            if ($request->hasFile('image')) {
                $article->featured_image = $request->file('image')->store('articles', 'public');
            }

            $article->save();
            $article->tags()->sync($this->resolveTags($validated['tags'] ?? ''));

            if ($wasExisting && $previousSlug !== $article->slug) {
                DB::table('slug_redirects')->updateOrInsert(
                    ['resource_type' => 'article', 'old_slug' => $previousSlug],
                    [
                        'article_id' => $article->id,
                        'category_id' => null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ],
                );
            }
        });

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'La noticia se guardó correctamente.');
    }

    public function destroyArticle(Article $article): RedirectResponse
    {
        $article->delete();

        return back()->with('success', 'La noticia se eliminó correctamente.');
    }

    public function uploadMedia(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'file' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $path = $validated['file']->store('articles/content', 'public');

        return response()->json(['location' => Storage::disk('public')->url($path)]);
    }

    private function resolveTags(string $input): array
    {
        $names = collect(explode(',', $input))
            ->map(fn (string $name) => trim($name))
            ->filter()
            ->unique(fn (string $name) => Str::lower($name))
            ->take(20);

        return $names->map(function (string $name): int {
            $slug = Str::slug($name);

            if ($slug === '') {
                throw ValidationException::withMessages([
                    'tags' => 'Cada etiqueta debe incluir al menos una letra o un número.',
                ]);
            }

            return Tag::firstOrCreate(
                ['slug' => $slug],
                ['name' => Str::limit($name, 60, '')],
            )->id;
        })->all();
    }

    public function organize(): View
    {
        $sections = HomepageSection::query()
            ->with(['articles' => fn ($query) => $query->published()->with('category')])
            ->orderBy('position')
            ->orderBy('id')
            ->get();

        $categories = Category::query()->orderBy('name')->get();

        $articles = Article::published()
            ->with('category')
            ->latest('published_at')
            ->get();

        $featuredArticle = $articles->firstWhere('is_featured', true);

        return view('admin.organize', compact('sections', 'categories', 'articles', 'featuredArticle'));
    }

    public function saveOrganization(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'sections' => ['present', 'array'],
            'sections.*.id' => ['required', 'integer', 'distinct', 'exists:homepage_sections,id'],
            'sections.*.articles' => ['present', 'array'],
            'sections.*.articles.*' => ['required', 'integer', 'distinct', 'exists:articles,id'],
            'featured_article_id' => ['nullable', 'integer', 'exists:articles,id'],
        ]);

        $articleIds = collect($validated['sections'])
            ->flatMap(fn (array $section) => $section['articles'])
            ->values();

        if ($articleIds->unique()->count() !== $articleIds->count()) {
            throw ValidationException::withMessages([
                'sections' => 'Cada noticia solo puede estar en una sección de la portada.',
            ]);
        }

        if ($articleIds->isNotEmpty()
            && Article::published()->whereIn('id', $articleIds)->count() !== $articleIds->count()) {
            throw ValidationException::withMessages([
                'sections' => 'Solo se pueden organizar noticias publicadas.',
            ]);
        }

        $featuredId = $validated['featured_article_id'] ?? null;

        if ($featuredId && ! Article::published()->whereKey($featuredId)->exists()) {
            throw ValidationException::withMessages([
                'featured_article_id' => 'La noticia principal debe estar publicada.',
            ]);
        }

        DB::transaction(function () use ($validated, $featuredId): void {
            DB::table('homepage_section_article')->delete();

            foreach ($validated['sections'] as $section) {
                foreach ($section['articles'] as $position => $articleId) {
                    DB::table('homepage_section_article')->insert([
                        'homepage_section_id' => $section['id'],
                        'article_id' => $articleId,
                        'position' => $position,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            Article::query()->update(['is_featured' => false]);

            if ($featuredId) {
                Article::whereKey($featuredId)->update(['is_featured' => true]);
            }
        });

        return response()->json(['message' => 'La portada se actualizó correctamente.']);
    }

    public function storeSection(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'slug' => ['required', 'string', 'max:100', 'alpha_dash:ascii', 'unique:homepage_sections,slug'],
        ]);

        HomepageSection::create($validated);

        return back()->with('success', 'La sección se creó correctamente.');
    }

    public function updateSection(Request $request, HomepageSection $section): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'slug' => [
                'required',
                'string',
                'max:100',
                'alpha_dash:ascii',
                Rule::unique('homepage_sections', 'slug')->ignore($section->id),
            ],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $section->update([
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'La sección se actualizó correctamente.');
    }

    public function destroySection(HomepageSection $section): RedirectResponse
    {
        $section->delete();

        return back()->with('success', 'La sección se eliminó correctamente.');
    }

    public function updateCategory(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'slug' => [
                'required',
                'string',
                'max:100',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                'not_in:admin,buscar,noticias,up',
                Rule::unique('categories', 'slug')->ignore($category->id),
            ],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($request, $category, $validated): void {
            $previousSlug = $category->slug;

            $category->update([
                'name' => $validated['name'],
                'slug' => $validated['slug'],
                'description' => $validated['description'] ?? null,
                'is_active' => $request->boolean('is_active'),
            ]);

            if ($previousSlug !== $category->slug) {
                DB::table('slug_redirects')->updateOrInsert(
                    ['resource_type' => 'category', 'old_slug' => $previousSlug],
                    [
                        'article_id' => null,
                        'category_id' => $category->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ],
                );
            }
        });

        return back()->with('success', 'La página temática se actualizó correctamente.');
    }

    public function destroyCategory(Category $category): RedirectResponse
    {
        $category->delete();

        return back()->with('success', 'La página se eliminó; las noticias se conservaron.');
    }
}
