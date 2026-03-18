<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        $allPosts = $this->postsCollection();

        if ($request->filled('search')) {
            $keyword = mb_strtolower((string) $request->search);
            $allPosts = $allPosts->filter(function (array $item) use ($keyword): bool {
                return str_contains(mb_strtolower((string) $item['title']), $keyword)
                    || str_contains(mb_strtolower((string) $item['content']), $keyword);
            });
        }

        if ($request->filled('category')) {
            $allPosts = $allPosts->where('category', $request->category);
        }

        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $perPage = 4;
        $currentItems = $allPosts->slice(($currentPage - 1) * $perPage, $perPage)->all();

        $posts = new LengthAwarePaginator($currentItems, $allPosts->count(), $perPage);
        $posts->setPath($request->url());

        $allPostsForSidebar = $this->postsCollection();
        $categories = $allPostsForSidebar->pluck('category')->unique();

        $savedPostIds = session()->get('saved_posts', []);
        $savedPostsList = $allPostsForSidebar->whereIn('id', $savedPostIds);

        return view('frontend.blog', compact('posts', 'categories', 'savedPostsList'));
    }

    public function show(string $slug): View
    {
        $posts = $this->postsCollection();
        $post = $posts->firstWhere('slug', $slug);
        abort_if(! $post, 404);

        $categories = $posts->pluck('category')->unique();
        $popularPosts = $posts->take(3);
        $savedPostIds = session()->get('saved_posts', []);
        $isSaved = in_array($post['id'], $savedPostIds, true);

        return view('frontend.blog-detail', compact('post', 'categories', 'popularPosts', 'isSaved'));
    }

    public function savePost(Request $request): JsonResponse
    {
        $postId = (int) $request->id;
        $savedPosts = session()->get('saved_posts', []);

        if (in_array($postId, $savedPosts, true)) {
            $savedPosts = array_values(array_diff($savedPosts, [$postId]));
            $action = 'removed';
            $message = 'Đã bỏ lưu bài viết!';
        } else {
            $savedPosts[] = $postId;
            $action = 'added';
            $message = 'Đã lưu bài viết vào mục Lưu trữ!';
        }

        session()->put('saved_posts', $savedPosts);

        $currentSavedPosts = $this->postsCollection()->whereIn('id', $savedPosts);
        $archiveHtml = $this->buildSavedPostsHtml($currentSavedPosts);

        return response()->json([
            'status' => 'success',
            'action' => $action,
            'message' => $message,
            'archiveHtml' => $archiveHtml,
        ]);
    }

    private function postsCollection(): Collection
    {
        return collect(config('blog_posts', []));
    }

    private function buildSavedPostsHtml(Collection $savedPosts): string
    {
        if ($savedPosts->isEmpty()) {
            return '<p class="text-muted font-italic small">Bạn chưa lưu bài viết nào.</p>';
        }

        $html = '';

        foreach ($savedPosts as $savedPost) {
            $url = route('blog.detail', $savedPost['slug']);
            $date = Carbon::parse($savedPost['date'])->format('d/m/Y');

            $html .= '
                <li class="spicy-archive-item mb-2 pb-2 border-bottom d-flex justify-content-between align-items-center">
                    <div style="width: 85%;">
                        <a href="'.$url.'" class="text-dark font-weight-bold" style="text-decoration: none; font-size: 14px; display: block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            '.$savedPost['title'].'
                        </a>
                        <span class="text-muted" style="font-size: 12px;">'.$date.'</span>
                    </div>
                    <span class="btn-remove-saved" onclick="savePost('.$savedPost['id'].', this)" title="Bỏ lưu">
                        <i class="fas fa-times"></i>
                    </span>
                </li>';
        }

        return $html;
    }
}
