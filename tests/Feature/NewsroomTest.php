<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\HomepageSection;
use App\Models\NewsletterSubscriber;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NewsroomTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_and_category_pages_render_published_news(): void
    {
        $category = Category::create(['name' => 'Seguridad', 'slug' => 'seguridad']);
        $article = $this->publishedArticle($category);

        $this->get('/')
            ->assertOk()
            ->assertSee($article->title);

        $this->get('/seguridad')
            ->assertOk()
            ->assertSee($article->title);

        $this->get('/noticias/'.$article->slug)
            ->assertOk()
            ->assertSee($article->title)
            ->assertSee('Compartir en Facebook')
            ->assertSee('Compartir en X')
            ->assertSee('Compartir por WhatsApp')
            ->assertDontSee('<script>', false);
    }

    public function test_frontend_shows_only_configured_safe_social_links(): void
    {
        Config::set([
            'socials.instagram' => 'https://instagram.com/click21',
            'socials.youtube' => 'https://youtube.com/@click21',
            'socials.facebook' => 'javascript:alert(1)',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Click 21 en Instagram')
            ->assertSee('Click 21 en Youtube')
            ->assertDontSee('javascript:alert(1)');
    }

    public function test_editor_login_and_admin_routes_require_authentication(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));

        $editor = User::factory()->create(['email' => 'editor@click21.test']);

        $this->post(route('admin.login.store'), [
            'email' => $editor->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get('/admin')->assertOk()->assertSee('Noticias');
        $this->get(route('admin.articles.create'))
            ->assertOk()
            ->assertSee('data-media-upload')
            ->assertSee('tinymce@7.9.1');
    }

    public function test_editor_can_publish_a_story_with_a_category_tag_and_uploaded_cover(): void
    {
        Storage::fake('public');
        $editor = User::factory()->create();
        $category = Category::create(['name' => 'Cultura', 'slug' => 'cultura']);

        $response = $this->actingAs($editor)->post(route('admin.articles.store'), [
            'title' => 'Una historia de nuestra ciudad',
            'slug' => 'una-historia-de-nuestra-ciudad',
            'excerpt' => 'Historias locales contadas desde cerca.',
            'body' => '<p>Una historia <script>alert(1)</script><a href="javascript:alert(1)" onclick="alert(1)">segura</a>.</p>',
            'category_id' => $category->id,
            'tags' => 'comunidad, cultura',
            'image' => UploadedFile::fake()->image('historia.jpg'),
            'image_alt' => 'Una escena del barrio',
            'status' => 'published',
            'is_featured' => '1',
        ]);

        $article = Article::where('slug', 'una-historia-de-nuestra-ciudad')->firstOrFail();

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertSame('published', $article->status);
        $this->assertSame($category->id, $article->category_id);
        $this->assertTrue($article->is_featured);
        $this->assertStringNotContainsString('<script', $article->body);
        $this->assertStringNotContainsString('javascript:', $article->body);
        $this->assertCount(2, $article->tags);
        Storage::disk('public')->assertExists($article->featured_image);

        $this->get('/noticias/'.$article->slug)
            ->assertOk()
            ->assertSeeText('Una historia segura');
    }

    public function test_editor_can_assign_a_published_story_to_a_homepage_section(): void
    {
        $editor = User::factory()->create();
        $section = HomepageSection::create(['name' => 'Cultura local', 'slug' => 'cultura-local']);
        $article = $this->publishedArticle();

        $this->actingAs($editor)
            ->get(route('admin.organize'))
            ->assertOk()
            ->assertSee('Portada y secciones')
            ->assertSee('Categorías y direcciones');

        $this->actingAs($editor)
            ->postJson(route('admin.organize.save'), [
                'sections' => [
                    ['id' => $section->id, 'articles' => [$article->id]],
                ],
                'featured_article_id' => $article->id,
            ])
            ->assertOk()
            ->assertJsonPath('message', 'La portada se actualizó correctamente.');

        $this->assertDatabaseHas('homepage_section_article', [
            'homepage_section_id' => $section->id,
            'article_id' => $article->id,
            'position' => 0,
        ]);
        $this->assertTrue($article->fresh()->is_featured);
    }

    public function test_editor_can_change_a_category_page_slug(): void
    {
        $editor = User::factory()->create();
        $category = Category::create(['name' => 'Seguridad', 'slug' => 'seguridad']);
        $this->publishedArticle($category);

        $this->actingAs($editor)
            ->put(route('admin.categories.update', $category), [
                'name' => 'Seguridad local',
                'slug' => 'seguridad-local',
                'description' => 'Historias de nuestra comunidad.',
                'is_active' => '1',
            ])
            ->assertRedirect();

        $this->get('/seguridad-local')
            ->assertOk()
            ->assertSee('Seguridad local')
            ->assertSee('Una historia cercana');

        $this->get('/seguridad')
            ->assertStatus(301)
            ->assertRedirect('/seguridad-local');
    }

    public function test_old_article_slug_redirects_after_an_editor_changes_it(): void
    {
        $editor = User::factory()->create();
        $article = $this->publishedArticle();

        $this->actingAs($editor)
            ->put(route('admin.articles.update', $article), [
                'title' => 'Una historia cercana, actualizada',
                'slug' => 'una-historia-cercana-actualizada',
                'excerpt' => 'Una historia para la comunidad.',
                'body' => '<p>La noticia actualizada.</p>',
                'status' => 'published',
            ])
            ->assertRedirect(route('admin.dashboard'));

        $this->get('/noticias/una-historia-cercana')
            ->assertStatus(301)
            ->assertRedirect('/noticias/una-historia-cercana-actualizada');
    }

    public function test_newsletter_signups_require_consent_and_can_be_managed_by_an_editor(): void
    {
        $this->from('/')
            ->post(route('newsletter.store'), [
                'email' => 'lectora@example.com',
            ])
            ->assertRedirect('/')
            ->assertSessionHasErrors('consent');

        $this->from('/')
            ->post(route('newsletter.store'), [
                'email' => 'Lectora@example.com',
                'consent' => '1',
            ])
            ->assertRedirect('/')
            ->assertSessionHas('newsletter_status');

        $this->assertDatabaseHas('newsletter_subscribers', [
            'email' => 'lectora@example.com',
        ]);

        $this->post(route('newsletter.store'), [
            'email' => 'lectora@example.com',
            'consent' => '1',
        ])->assertSessionHas('newsletter_status');

        $this->assertDatabaseCount('newsletter_subscribers', 1);

        $editor = User::factory()->create();
        $subscriber = NewsletterSubscriber::firstOrFail();

        $this->actingAs($editor)
            ->get(route('admin.newsletter.index'))
            ->assertOk()
            ->assertSee($subscriber->email);

        $this->actingAs($editor)
            ->delete(route('admin.newsletter.destroy', $subscriber))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('newsletter_subscribers', ['email' => $subscriber->email]);
    }

    private function publishedArticle(?Category $category = null): Article
    {
        return Article::create([
            'category_id' => $category?->id,
            'title' => 'Una historia cercana',
            'slug' => 'una-historia-cercana',
            'excerpt' => 'Una historia para la comunidad.',
            'body' => '<p>Una noticia local.</p>',
            'status' => 'published',
            'published_at' => now()->subHour(),
        ]);
    }
}
