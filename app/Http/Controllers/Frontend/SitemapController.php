<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Accessibility;
use App\Models\Blog;
use App\Models\Page;
use App\Models\Product;
use App\Models\Project;
use App\Models\TeamMember;
use Illuminate\Http\Response;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $sitemap = Sitemap::create();

        $sitemap->add(Url::create('/')->setPriority(1.0)->setLastModificationDate(now()));
        $sitemap->add(Url::create('/contact')->setPriority(0.8)->setLastModificationDate(now()));
        $sitemap->add(Url::create('/accessibility')->setPriority(0.8)->setLastModificationDate(now()));
        $sitemap->add(Url::create('/blogs')->setPriority(0.9)->setLastModificationDate(now()));
        $sitemap->add(Url::create('/projects')->setPriority(0.9)->setLastModificationDate(now()));
        $sitemap->add(Url::create('/products')->setPriority(0.9)->setLastModificationDate(now()));
        $sitemap->add(Url::create('/headsets')->setPriority(0.8)->setLastModificationDate(now()));
        $sitemap->add(Url::create('/translate')->setPriority(0.8)->setLastModificationDate(now()));

        foreach (Blog::published()->select(['slug', 'updated_at'])->cursor() as $blog) {
            $sitemap->add(Url::create("/blogs/{$blog->slug}")->setPriority(0.7)->setLastModificationDate($blog->updated_at));
        }

        foreach (Project::select(['slug', 'updated_at'])->cursor() as $project) {
            $sitemap->add(Url::create("/projects/{$project->slug}")->setPriority(0.7)->setLastModificationDate($project->updated_at));
        }

        foreach (Product::select(['slug', 'updated_at'])->cursor() as $product) {
            $sitemap->add(Url::create("/products/{$product->slug}")->setPriority(0.7)->setLastModificationDate($product->updated_at));
        }

        foreach (Page::whereNull('redirect_to')->select(['slug', 'updated_at'])->cursor() as $page) {
            $sitemap->add(Url::create("/pages/{$page->slug}")->setPriority(0.7)->setLastModificationDate($page->updated_at));
        }

        foreach (Accessibility::select(['slug', 'updated_at'])->cursor() as $accessibility) {
            $sitemap->add(Url::create("/accessibility/{$accessibility->slug}")->setPriority(0.7)->setLastModificationDate($accessibility->updated_at));
        }

        foreach (TeamMember::published()->withProfile()->select(['slug', 'updated_at'])->cursor() as $author) {
            $sitemap->add(Url::create("/authors/{$author->slug}")->setPriority(0.6)->setLastModificationDate($author->updated_at));
        }

        return response($sitemap->render(), 200, [
            'Content-Type' => 'application/xml',
        ]);
    }
}
