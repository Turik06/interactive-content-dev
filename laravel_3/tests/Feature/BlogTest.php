<?php

namespace Tests\Feature;

use App\Events\CommentModerated;
use App\Events\CommentSubmitted;
use App\Events\PostPublished;
use App\Events\PostUnpublished;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class BlogTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_edit_publish_unpublish_and_soft_delete_post(): void
    {
        Event::fake([PostPublished::class, PostUnpublished::class]);

        $this->post(route('admin.posts.store'), [
            'title' => 'Тестовая статья',
            'description' => 'Описание',
            'content' => 'Текст статьи',
            'status' => Post::STATUS_DRAFT,
        ])->assertRedirect();

        $post = Post::firstOrFail();
        $this->assertEquals(Post::STATUS_DRAFT, $post->status);

        $this->get(route('posts.show', $post))->assertNotFound();

        $this->post(route('admin.posts.publish', $post))->assertRedirect();
        $post->refresh();
        $this->assertEquals(Post::STATUS_PUBLISHED, $post->status);
        Event::assertDispatched(PostPublished::class);

        $this->get(route('posts.show', $post))->assertOk();

        $this->post(route('admin.posts.unpublish', $post))->assertRedirect();
        $post->refresh();
        $this->assertEquals(Post::STATUS_UNPUBLISHED, $post->status);
        Event::assertDispatched(PostUnpublished::class);

        $this->delete(route('admin.posts.destroy', $post))->assertRedirect();
        $this->assertSoftDeleted('posts', ['id' => $post->id]);
    }

    public function test_scheduled_posts_are_published_by_command(): void
    {
        $duePost = Post::create([
            'title' => 'Пора публиковать',
            'slug' => 'pora-publikovat',
            'content' => 'Контент',
            'status' => Post::STATUS_PENDING,
            'scheduled_at' => now()->subMinutes(5),
        ]);

        $futurePost = Post::create([
            'title' => 'Рано публиковать',
            'slug' => 'rano-publikovat',
            'content' => 'Контент',
            'status' => Post::STATUS_PENDING,
            'scheduled_at' => now()->addHour(),
        ]);

        $this->artisan('posts:publish')->assertSuccessful();

        $duePost->refresh();
        $futurePost->refresh();

        $this->assertEquals(Post::STATUS_PUBLISHED, $duePost->status);
        $this->assertNotNull($duePost->published_at);
        $this->assertNull($duePost->scheduled_at);
        $this->assertEquals(Post::STATUS_PENDING, $futurePost->status);
    }

    public function test_comments_require_moderation_and_only_work_for_published_posts(): void
    {
        Event::fake([CommentSubmitted::class, CommentModerated::class]);

        $draft = Post::create([
            'title' => 'Черновик',
            'slug' => 'chernovik',
            'status' => Post::STATUS_DRAFT,
        ]);

        $this->post(route('posts.comments.store', $draft), [
            'author_name' => 'Иван',
            'content' => 'Коммент к черновику',
        ])->assertNotFound();

        $published = Post::create([
            'title' => 'Опубликованный пост',
            'slug' => 'opublikovannyy-post',
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);

        $this->post(route('posts.comments.store', $published), [
            'author_name' => 'Иван',
            'content' => 'Ждем модерацию',
        ])->assertRedirect(route('posts.show', $published));

        $comment = Comment::firstOrFail();
        $this->assertEquals(Comment::STATUS_PENDING, $comment->status);
        Event::assertDispatched(CommentSubmitted::class);

        $this->get(route('posts.show', $published))
            ->assertDontSee('Ждем модерацию');

        $this->post(route('admin.comments.approve', $comment))->assertRedirect();
        $comment->refresh();
        $this->assertEquals(Comment::STATUS_APPROVED, $comment->status);
        Event::assertDispatched(CommentModerated::class);

        $this->get(route('posts.show', $published))
            ->assertSee('Ждем модерацию');
    }
}
