<?php

namespace App\Http\Controllers\Admin\Blog;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogSubCategory;
use App\Models\SEO;
use App\Services\SitemapService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Blog::query();
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                    ->orWhere('slug', 'LIKE', "%{$search}%")
                    ->orWhere('topic', 'LIKE', "%{$search}%")
                    ->orWhere('content', 'LIKE', "%{$search}%");
            });
        }
        $perPage = (int) $request->input('per_page', 10);
        if (!in_array($perPage, [10, 25, 50, 100, 250, 500], true)) {
            $perPage = 10;
        }
        $blogs = $query->orderBy('id', 'desc')->paginate($perPage)->withQueryString();
        $subcategories = BlogSubCategory::all();
        return view('admin.blogs.index', compact('blogs', 'subcategories', 'perPage'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $subcategories = BlogSubCategory::all();
        return view('admin.blogs.create', compact('subcategories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'blog_sub_category_id' => 'required|exists:blog_sub_categories,id',
            'title' => 'required|string|max:255',
            'content' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'topic' => 'required|string|max:255',
            'reding_time' => 'required|integer',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('blogs', 'public');
        }

        $galleryImages = [];
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $file) {
                $galleryImages[] = $file->store('blogs/gallery', 'public');
            }
        }

        $blog = Blog::create([
            'blog_sub_category_id' => $request->blog_sub_category_id,
            'title' => $request->title,
            'content' => $request->content,
            'image' => $imagePath,
            'gallery_images' => $galleryImages,
            'topic' => $request->topic,
            'reding_time' => $request->reding_time,
        ]);

        // Explicitly sync to sitemap immediately
        try {
            if (!empty($blog->slug)) {
                $domain = \App\Services\SitemapService::getDomain();
                \App\Services\SitemapService::addOrUpdateUrl($domain . '/blogs/' . ltrim($blog->slug, '/'));
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Sitemap blog create sync error: ' . $e->getMessage());
        }

        Session::flash('msg', 'Blog created successfully!');
        return redirect()->route('blogs.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Blog $blog)
    {
        return view('blogs.show', compact('blog'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blog $blog)
    {
        $subcategories = BlogSubCategory::all();
        return view('admin.blogs.edit', compact('blog', 'subcategories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Blog $blog)
    {
        $request->validate([
            'blog_sub_category_id' => 'required|exists:blog_sub_categories,id',
            'title' => 'required|string|max:255',
            'content' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'topic' => 'required|string|max:255',
            'reding_time' => 'required|integer',
            'slug' => 'required|string|max:255|unique:blogs,slug,' . $blog->id,
        ]);

        if ($request->hasFile('image')) {
            // Delete the old image if it exists
            if ($blog->image && Storage::disk('public')->exists($blog->image)) {
                Storage::disk('public')->delete($blog->image);
            }

            // Store the new image
            $imagePath = $request->file('image')->store('blogs', 'public');
            $blog->image = $imagePath;
        }

        $galleryImages = $blog->gallery_images ?? [];
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $file) {
                $galleryImages[] = $file->store('blogs/gallery', 'public');
            }
        }

        $oldSlug = $blog->slug;

        $blog->update([
            'blog_sub_category_id' => $request->blog_sub_category_id,
            'title' => $request->title,
            'content' => $request->content,
            'slug' => $request->slug,
            'topic' => $request->topic,
            'reding_time' => $request->reding_time,
            'image' => $blog->image,
            'gallery_images' => $galleryImages,
        ]);

        // Explicitly update sitemap (replace old URL with new URL)
        try {
            $domain = \App\Services\SitemapService::getDomain();
            $oldUrl = !empty($oldSlug) ? $domain . '/blogs/' . ltrim($oldSlug, '/') : null;
            $newUrl = $domain . '/blogs/' . ltrim($blog->slug, '/');
            \App\Services\SitemapService::addOrUpdateUrl($newUrl, $oldUrl);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Sitemap blog update sync error: ' . $e->getMessage());
        }

        Session::flash('msg', 'Blog updated successfully!');
        return redirect()->route('blogs.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Blog $blog)
    {
        $deletedSlug = $blog->slug;

        if ($blog->image) {
            Storage::disk('public')->delete($blog->image);
        }
        if ($blog->gallery_images) {
            foreach ($blog->gallery_images as $image) {
                Storage::disk('public')->delete($image);
            }
        }
        $blog->delete();

        // Explicitly remove from sitemap
        try {
            if (!empty($deletedSlug)) {
                $domain = \App\Services\SitemapService::getDomain();
                \App\Services\SitemapService::removeUrl($domain . '/blogs/' . ltrim($deletedSlug, '/'));
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Sitemap blog delete sync error: ' . $e->getMessage());
        }

        Session::flash('msg', 'Blog deleted successfully!');
        return redirect()->route('blogs.index');
    }

    /**
     * Bulk delete selected blogs and clean up their images and sitemap entries.
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|exists:blogs,id',
        ]);

        $blogs = Blog::whereIn('id', $request->input('ids'))->get();
        $deletedCount = 0;

        foreach ($blogs as $blog) {
            $deletedSlug = $blog->slug;

            if ($blog->image) {
                Storage::disk('public')->delete($blog->image);
            }
            if ($blog->gallery_images) {
                foreach ($blog->gallery_images as $image) {
                    Storage::disk('public')->delete($image);
                }
            }

            $blog->delete();
            $deletedCount++;

            try {
                if (!empty($deletedSlug)) {
                    $domain = SitemapService::getDomain();
                    SitemapService::removeUrl($domain . '/blogs/' . ltrim($deletedSlug, '/'));
                }
            } catch (\Throwable $e) {
                Log::error('Sitemap blog bulk delete sync error: ' . $e->getMessage());
            }
        }

        Session::flash('msg', "{$deletedCount} selected blog(s) deleted successfully!");
        return redirect()->route('blogs.index');
    }

    public function deleteGalleryImage($id, $index)
    {
        $blog = Blog::findOrFail($id);
        $galleryImages = $blog->gallery_images;

        if (isset($galleryImages[$index])) {
            Storage::disk('public')->delete($galleryImages[$index]);
            unset($galleryImages[$index]);
            $blog->gallery_images = array_values($galleryImages);
            $blog->save();
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false, 'message' => 'Image not found.']);
    }

    /**
     * Show the dedicated Admin Bulk Blog Upload page.
     */
    public function bulkUploadForm()
    {
        $categories = BlogCategory::orderBy('name')->get();
        $subcategories = BlogSubCategory::orderBy('name')->get();

        return view('admin.blogs.bulk-upload', compact('categories', 'subcategories'));
    }

    /**
     * AJAX endpoint: return subcategories belonging to a given category.
     */
    public function getSubCategoriesByCategory($categoryId)
    {
        $subcategories = BlogSubCategory::where('blog_category_id', $categoryId)
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        return response()->json($subcategories);
    }

    /**
     * Process bulk blog upload (CSV or ZIP containing CSV/HTML files + images).
     */
    public function processBulkUpload(Request $request)
    {
        $request->validate([
            'bulk_file' => 'required|file|mimes:csv,txt,zip|max:102400',
            'default_category_id' => 'required|exists:blog_categories,id',
            'default_sub_category_id' => 'nullable|exists:blog_sub_categories,id',
            'update_mode' => 'required|in:update_existing,create_new_slug,skip_existing',
            'sync_seo' => 'nullable|boolean',
            'sync_sitemap' => 'nullable|boolean',
        ]);

        @ini_set('memory_limit', '512M');
        @set_time_limit(300);

        $defaultCategoryId = (int) $request->input('default_category_id');
        $defaultSubCategoryId = $request->filled('default_sub_category_id')
            ? (int) $request->input('default_sub_category_id')
            : null;
        $updateMode = $request->input('update_mode', 'update_existing');
        $syncSeo = $request->boolean('sync_seo');
        $syncSitemap = $request->boolean('sync_sitemap');

        $results = [
            'created' => 0,
            'updated' => 0,
            'skipped' => 0,
            'failed' => 0,
            'images' => 0,
            'items' => [],
        ];

        $uploadedFile = $request->file('bulk_file');
        $ext = strtolower($uploadedFile->getClientOriginalExtension());

        if ($ext === 'zip') {
            $this->handleZipArchive(
                $uploadedFile,
                $defaultCategoryId,
                $defaultSubCategoryId,
                $updateMode,
                $syncSeo,
                $syncSitemap,
                $results
            );
        } else {
            $this->handleCsvFile(
                $uploadedFile->getRealPath(),
                [],
                $defaultCategoryId,
                $defaultSubCategoryId,
                $updateMode,
                $syncSeo,
                $syncSitemap,
                $results
            );
        }

        return redirect()
            ->route('blogs.bulk-upload')
            ->with('bulk_results', $results);
    }

    /**
     * Extract a ZIP archive, index local images, and process CSV or HTML files inside.
     */
    protected function handleZipArchive(
        $zipFile,
        int $defaultCategoryId,
        ?int $defaultSubCategoryId,
        string $updateMode,
        bool $syncSeo,
        bool $syncSitemap,
        array &$results
    ): void {
        if (!class_exists('\ZipArchive')) {
            $results['failed']++;
            $results['items'][] = [
                'title' => $zipFile->getClientOriginalName(),
                'slug' => '—',
                'status' => 'failed',
                'message' => 'PHP ZipArchive extension is not enabled.',
            ];
            return;
        }

        $zip = new \ZipArchive();
        if ($zip->open($zipFile->getRealPath()) !== true) {
            $results['failed']++;
            $results['items'][] = [
                'title' => $zipFile->getClientOriginalName(),
                'slug' => '—',
                'status' => 'failed',
                'message' => 'Could not open ZIP archive.',
            ];
            return;
        }

        $tempDir = storage_path('app/temp_blog_bulk_' . uniqid());
        File::makeDirectory($tempDir, 0755, true);
        $zip->extractTo($tempDir);
        $zip->close();

        try {
            $imageExtensions = ['jpg', 'jpeg', 'png', 'webp', 'svg', 'gif', 'avif', 'ico', 'bmp'];
            $extractedImages = []; // lowercase relative path / basename => absolute source path
            $csvFiles = [];
            $htmlFiles = [];

            foreach (File::allFiles($tempDir) as $file) {
                $relPath = str_replace('\\', '/', $file->getRelativePathname());
                $baseName = $file->getFilename();

                if (str_contains($relPath, '__MACOSX') || str_starts_with($baseName, '.')) {
                    continue;
                }

                $ext = strtolower($file->getExtension());
                if (in_array($ext, $imageExtensions)) {
                    $extractedImages[strtolower($relPath)] = $file->getRealPath();
                    $extractedImages[strtolower($baseName)] = $file->getRealPath();
                } elseif (in_array($ext, ['csv', 'txt']) && strtolower($baseName) !== 'readme.txt') {
                    $csvFiles[] = $file->getRealPath();
                } elseif (in_array($ext, ['html', 'htm'])) {
                    $htmlFiles[] = [
                        'filename' => $baseName,
                        'relPath' => $relPath,
                        'path' => $file->getRealPath(),
                    ];
                }
            }

            foreach ($csvFiles as $csvPath) {
                $this->handleCsvFile(
                    $csvPath,
                    $extractedImages,
                    $defaultCategoryId,
                    $defaultSubCategoryId,
                    $updateMode,
                    $syncSeo,
                    $syncSitemap,
                    $results
                );
            }

            foreach ($htmlFiles as $htmlInfo) {
                $this->handleHtmlFile(
                    File::get($htmlInfo['path']),
                    $htmlInfo['filename'],
                    $extractedImages,
                    $defaultCategoryId,
                    $defaultSubCategoryId,
                    $updateMode,
                    $syncSeo,
                    $syncSitemap,
                    $results
                );
            }

            if (empty($csvFiles) && empty($htmlFiles)) {
                $results['failed']++;
                $results['items'][] = [
                    'title' => $zipFile->getClientOriginalName(),
                    'slug' => '—',
                    'status' => 'failed',
                    'message' => 'No .csv or .html/.htm files found inside the ZIP archive.',
                ];
            }
        } finally {
            File::deleteDirectory($tempDir);
        }
    }

    /**
     * Process a CSV file of blog posts.
     */
    protected function handleCsvFile(
        string $csvPath,
        array $extractedImages,
        int $defaultCategoryId,
        ?int $defaultSubCategoryId,
        string $updateMode,
        bool $syncSeo,
        bool $syncSitemap,
        array &$results
    ): void {
        $handle = fopen($csvPath, 'r');
        if (!$handle) {
            $results['failed']++;
            $results['items'][] = [
                'title' => basename($csvPath),
                'slug' => '—',
                'status' => 'failed',
                'message' => 'Unable to open CSV file.',
            ];
            return;
        }

        $header = fgetcsv($handle);
        if (!$header) {
            fclose($handle);
            return;
        }

        // Strip UTF-8 BOM from first header cell if present
        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header[0]);

        $map = [];
        foreach ($header as $idx => $col) {
            $cleanCol = strtolower(trim(str_replace([' ', '-'], '_', $col)));
            if (in_array($cleanCol, ['title', 'blog_title', 'name'])) $map['title'] = $idx;
            if (in_array($cleanCol, ['slug', 'url_slug'])) $map['slug'] = $idx;
            if (in_array($cleanCol, ['category', 'category_name'])) $map['category'] = $idx;
            if (in_array($cleanCol, ['subcategory', 'sub_category', 'blog_sub_category'])) $map['subcategory'] = $idx;
            if (in_array($cleanCol, ['topic', 'tag'])) $map['topic'] = $idx;
            if (in_array($cleanCol, ['reading_time', 'reding_time', 'read_time'])) $map['reading_time'] = $idx;
            if (in_array($cleanCol, ['content', 'html', 'body', 'html_body'])) $map['content'] = $idx;
            if (in_array($cleanCol, ['image', 'thumbnail', 'featured_image'])) $map['image'] = $idx;
            if (in_array($cleanCol, ['meta_title', 'seo_title'])) $map['meta_title'] = $idx;
            if (in_array($cleanCol, ['meta_description', 'seo_description', 'description'])) $map['meta_description'] = $idx;
            if (in_array($cleanCol, ['canonical', 'canonical_url'])) $map['canonical'] = $idx;
        }

        $rowNum = 1;
        while (($row = fgetcsv($handle)) !== false) {
            $rowNum++;
            if (empty(array_filter($row, fn ($v) => trim((string) $v) !== ''))) {
                continue;
            }

            $title = trim((string) ($row[$map['title'] ?? -1] ?? ''));
            $rawSlug = trim((string) ($row[$map['slug'] ?? -1] ?? ''));
            $catName = trim((string) ($row[$map['category'] ?? -1] ?? ''));
            $subCatName = trim((string) ($row[$map['subcategory'] ?? -1] ?? ''));
            $topic = trim((string) ($row[$map['topic'] ?? -1] ?? ''));
            $readingTime = trim((string) ($row[$map['reading_time'] ?? -1] ?? ''));
            $rawContent = (string) ($row[$map['content'] ?? -1] ?? '');
            $thumbnail = trim((string) ($row[$map['image'] ?? -1] ?? ''));
            $metaTitle = trim((string) ($row[$map['meta_title'] ?? -1] ?? ''));
            $metaDescription = trim((string) ($row[$map['meta_description'] ?? -1] ?? ''));
            $canonical = trim((string) ($row[$map['canonical'] ?? -1] ?? ''));

            if (empty($title)) {
                $results['failed']++;
                $results['items'][] = [
                    'title' => "CSV Row #{$rowNum}",
                    'slug' => $rawSlug ?: '—',
                    'status' => 'failed',
                    'message' => 'Missing required title.',
                ];
                continue;
            }

            $slug = Str::slug($rawSlug ?: $title);
            $subCategoryId = $this->resolveCategoryAndSubCategory(
                $catName,
                $subCatName,
                $defaultCategoryId,
                $defaultSubCategoryId
            );

            $featuredImage = $this->copyOrKeepThumbnail($thumbnail, $extractedImages, $results);
            $cleanContent = $this->rewriteAndCopyBodyImages($rawContent, $extractedImages, $results);

            if (empty($topic)) {
                $subCat = BlogSubCategory::find($subCategoryId);
                $topic = $subCat ? $subCat->name : 'Signages';
            }

            $calcReading = is_numeric($readingTime) && (int) $readingTime > 0
                ? (int) $readingTime
                : max(1, (int) ceil(str_word_count(strip_tags($cleanContent)) / 200));

            $seoScript = $this->buildSeoScript(
                $metaTitle ?: $title,
                $metaDescription ?: Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($cleanContent))), 160, ''),
                $canonical,
                ''
            );

            $this->persistBlogPost([
                'title' => $title,
                'slug' => $slug,
                'blog_sub_category_id' => $subCategoryId,
                'content' => $cleanContent,
                'image' => $featuredImage,
                'topic' => $topic,
                'reding_time' => $calcReading,
                'seo_script' => $seoScript,
            ], $updateMode, $syncSeo, $syncSitemap, $results);
        }

        fclose($handle);
    }

    /**
     * Parse an HTML file, extract metadata/SEO/thumbnail/body, copy local images, and save blog post.
     */
    protected function handleHtmlFile(
        string $rawHtml,
        string $filename,
        array $extractedImages,
        int $defaultCategoryId,
        ?int $defaultSubCategoryId,
        string $updateMode,
        bool $syncSeo,
        bool $syncSitemap,
        array &$results
    ): void {
        $rawHtml = preg_replace('/^\xEF\xBB\xBF/', '', $rawHtml);

        $title = $this->extractMetaContent($rawHtml, 'title');
        if (empty($title) && preg_match('/<title[^>]*>(.*?)<\/title>/si', $rawHtml, $m)) {
            $title = trim(html_entity_decode(strip_tags($m[1]), ENT_QUOTES, 'UTF-8'));
        }
        if (empty($title) && preg_match('/<h1[^>]*>(.*?)<\/h1>/si', $rawHtml, $m)) {
            $title = trim(html_entity_decode(strip_tags($m[1]), ENT_QUOTES, 'UTF-8'));
        }
        $cleanBase = preg_replace('/[_-]index$/i', '', pathinfo($filename, PATHINFO_FILENAME));
        if (empty($title)) {
            $title = Str::title(str_replace(['-', '_'], ' ', $cleanBase));
        }

        $metaSlug = $this->extractMetaContent($rawHtml, 'slug');
        if (empty($metaSlug) && preg_match('/<!--\s*Slug:\s*([^\n\r->]+)/i', $rawHtml, $m)) {
            $metaSlug = trim($m[1]);
        }
        $slug = Str::slug($metaSlug ?: $cleanBase ?: $title);

        if (empty($slug)) {
            $results['failed']++;
            $results['items'][] = [
                'title' => $filename,
                'slug' => '—',
                'status' => 'failed',
                'message' => 'Could not determine a valid slug.',
            ];
            return;
        }

        $catName = $this->extractMetaContent($rawHtml, 'category');
        $subCatName = $this->extractMetaContent($rawHtml, 'subcategory');
        $subCategoryId = $this->resolveCategoryAndSubCategory(
            $catName,
            $subCatName,
            $defaultCategoryId,
            $defaultSubCategoryId
        );

        // Featured thumbnail from <meta name="thumbnail"> or <meta property="og:image">
        $rawThumbnail = $this->extractMetaContent($rawHtml, 'thumbnail');
        if (empty($rawThumbnail) && preg_match('/<meta\b[^>]*\bproperty=["\']og:image["\'][^>]*\bcontent=["\']([^"\']+)["\']/i', $rawHtml, $m)) {
            $rawThumbnail = trim($m[1]);
        }
        $featuredImage = $this->copyOrKeepThumbnail($rawThumbnail, $extractedImages, $results);

        // Extract <body> inner HTML and strip <header>/<footer>/<head>/layout wrappers
        $bodyHtml = $rawHtml;
        if (preg_match('/<body[^>]*>(.*?)<\/body>/si', $bodyHtml, $m)) {
            $bodyHtml = $m[1];
        }
        $bodyHtml = preg_replace('/<head\b[^>]*>.*?<\/head>/si', '', $bodyHtml);
        $bodyHtml = preg_replace('/<header\b[^>]*>.*?<\/header>/si', '', $bodyHtml);
        $bodyHtml = preg_replace('/<footer\b[^>]*>.*?<\/footer>/si', '', $bodyHtml);
        $bodyHtml = preg_replace('/<!DOCTYPE[^>]*>/i', '', $bodyHtml);
        $bodyHtml = preg_replace('/<\/?(?:html|body)[^>]*>/i', '', $bodyHtml);

        // Strip duplicate top <h1> if it matches the extracted title
        $bodyHtml = preg_replace('/^\s*<h1[^>]*>.*?<\/h1>\s*/si', '', ltrim($bodyHtml), 1);

        // Strip duplicate hero thumbnail <img> at top if it references the same thumbnail filename
        if (!empty($rawThumbnail)) {
            $thumbBase = preg_quote(basename(parse_url($rawThumbnail, PHP_URL_PATH) ?: $rawThumbnail), '#');
            $bodyHtml = preg_replace('#^\s*(?:<div[^>]*>\s*)?<img\b[^>]*\bsrc=["\'][^"\']*' . $thumbBase . '["\'][^>]*>\s*(?:</div>\s*)?#si', '', ltrim($bodyHtml), 1);
        }

        $cleanContent = trim($this->rewriteAndCopyBodyImages($bodyHtml, $extractedImages, $results));

        $topic = $this->extractMetaContent($rawHtml, 'topic');
        if (empty($topic)) {
            $keywords = $this->extractMetaContent($rawHtml, 'keywords');
            if (!empty($keywords)) {
                $parts = array_filter(array_map('trim', explode(',', $keywords)));
                $topic = $parts[0] ?? '';
            }
        }
        if (empty($topic)) {
            $subCat = BlogSubCategory::find($subCategoryId);
            $topic = $subCat ? $subCat->name : 'Signages';
        }

        $rawReadTime = $this->extractMetaContent($rawHtml, 'reading_time');
        $readingTime = is_numeric($rawReadTime) && (int) $rawReadTime > 0
            ? (int) $rawReadTime
            : max(1, (int) ceil(str_word_count(strip_tags($cleanContent)) / 200));

        // Extract SEO data from <head>
        $seoTitle = $this->extractMetaContent($rawHtml, 'title');
        if (empty($seoTitle) && preg_match('/<title[^>]*>(.*?)<\/title>/si', $rawHtml, $m)) {
            $seoTitle = trim(html_entity_decode(strip_tags($m[1]), ENT_QUOTES, 'UTF-8'));
        }
        $seoDescription = $this->extractMetaContent($rawHtml, 'description');
        if (empty($seoDescription)) {
            $seoDescription = Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($cleanContent))), 160, '');
        }
        $canonical = '';
        if (preg_match('/<link\b[^>]*\brel=["\']canonical["\'][^>]*\bhref=["\']([^"\']+)["\']/i', $rawHtml, $m)) {
            $canonical = trim($m[1]);
        }
        $extraHead = '';
        if (preg_match('/<head\b[^>]*>(.*?)<\/head>/si', $rawHtml, $hm)) {
            if (preg_match_all('/<style\b[^>]*>.*?<\/style>|<script\b[^>]*type=["\']application\/ld\+json["\'][^>]*>.*?<\/script>/si', $hm[1], $extraMatches)) {
                $extraHead = implode("\n", $extraMatches[0]);
            }
        }

        $seoScript = $this->buildSeoScript($seoTitle ?: $title, $seoDescription, $canonical, $extraHead);

        $this->persistBlogPost([
            'title' => $title,
            'slug' => $slug,
            'blog_sub_category_id' => $subCategoryId,
            'content' => $cleanContent,
            'image' => $featuredImage,
            'topic' => $topic,
            'reding_time' => $readingTime,
            'seo_script' => $seoScript,
        ], $updateMode, $syncSeo, $syncSitemap, $results);
    }

    /**
     * Save or update a Blog record according to update_mode, then sync SEO and Sitemap.
     */
    protected function persistBlogPost(
        array $data,
        string $updateMode,
        bool $syncSeo,
        bool $syncSitemap,
        array &$results
    ): void {
        try {
            $slug = $data['slug'];
            $existing = Blog::where('slug', $slug)->first();
            $oldSlug = $existing?->slug;

            if ($existing) {
                if ($updateMode === 'skip_existing') {
                    $results['skipped']++;
                    $results['items'][] = [
                        'title' => $data['title'],
                        'slug' => $slug,
                        'status' => 'skipped',
                        'message' => 'Slug already exists (skipped).',
                    ];
                    return;
                }

                if ($updateMode === 'create_new_slug') {
                    $base = $slug;
                    $i = 1;
                    while (Blog::where('slug', "{$base}-{$i}")->exists()) {
                        $i++;
                    }
                    $slug = "{$base}-{$i}";
                    $blog = Blog::create([
                        'blog_sub_category_id' => $data['blog_sub_category_id'],
                        'title' => $data['title'],
                        'slug' => $slug,
                        'content' => $data['content'],
                        'image' => $data['image'],
                        'gallery_images' => [],
                        'topic' => $data['topic'],
                        'reding_time' => $data['reding_time'],
                    ]);
                    $oldSlug = null;
                    $results['created']++;
                    $status = 'created';
                    $message = "Created with unique slug '{$slug}'.";
                } else {
                    $existing->blog_sub_category_id = $data['blog_sub_category_id'];
                    $existing->title = $data['title'];
                    $existing->content = $data['content'];
                    $existing->topic = $data['topic'];
                    $existing->reding_time = $data['reding_time'];
                    if (!empty($data['image'])) {
                        $existing->image = $data['image'];
                    }
                    $existing->save();
                    $blog = $existing;
                    $results['updated']++;
                    $status = 'updated';
                    $message = 'Updated existing blog post.';
                }
            } else {
                $blog = Blog::create([
                    'blog_sub_category_id' => $data['blog_sub_category_id'],
                    'title' => $data['title'],
                    'slug' => $slug,
                    'content' => $data['content'],
                    'image' => $data['image'],
                    'gallery_images' => [],
                    'topic' => $data['topic'],
                    'reding_time' => $data['reding_time'],
                ]);
                $oldSlug = null;
                $results['created']++;
                $status = 'created';
                $message = 'Created new blog post.';
            }

            if ($syncSeo && !empty($data['seo_script'])) {
                SEO::updateOrCreate(
                    ['page_url' => 'blogs/' . $blog->slug],
                    ['script' => $data['seo_script']]
                );
            }

            if ($syncSitemap) {
                $domain = SitemapService::getDomain();
                $oldUrl = !empty($oldSlug) ? $domain . '/blogs/' . ltrim($oldSlug, '/') : null;
                $newUrl = $domain . '/blogs/' . ltrim($blog->slug, '/');
                SitemapService::addOrUpdateUrl($newUrl, $oldUrl);
            }

            $results['items'][] = [
                'title' => $blog->title,
                'slug' => $blog->slug,
                'status' => $status,
                'message' => $message,
            ];
        } catch (\Throwable $e) {
            Log::error('Bulk blog persist error: ' . $e->getMessage());
            $results['failed']++;
            $results['items'][] = [
                'title' => $data['title'] ?? 'Unknown',
                'slug' => $data['slug'] ?? '—',
                'status' => 'failed',
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Resolve or auto-create Category and SubCategory, falling back to form defaults when blank.
     */
    protected function resolveCategoryAndSubCategory(
        string $catName,
        string $subCatName,
        int $defaultCategoryId,
        ?int $defaultSubCategoryId
    ): int {
        $categoryId = $defaultCategoryId;
        if (!empty($catName)) {
            $catSlug = Str::slug($catName);
            $category = BlogCategory::where('slug', $catSlug)
                ->orWhere('name', 'LIKE', $catName)
                ->first();
            if (!$category) {
                $category = BlogCategory::create([
                    'name' => $catName,
                    'slug' => $catSlug,
                ]);
            }
            $categoryId = (int) $category->id;
        }

        if (!empty($subCatName)) {
            $subSlug = Str::slug($subCatName);
            $subCategory = BlogSubCategory::where('blog_category_id', $categoryId)
                ->where(function ($q) use ($subSlug, $subCatName) {
                    $q->where('slug', $subSlug)->orWhere('name', 'LIKE', $subCatName);
                })
                ->first();
            if (!$subCategory) {
                $subCategory = BlogSubCategory::create([
                    'blog_category_id' => $categoryId,
                    'name' => $subCatName,
                    'slug' => $subSlug,
                ]);
            }
            return (int) $subCategory->id;
        }

        if ($defaultSubCategoryId) {
            return $defaultSubCategoryId;
        }

        $firstSub = BlogSubCategory::where('blog_category_id', $categoryId)->first();
        if ($firstSub) {
            return (int) $firstSub->id;
        }

        $cat = BlogCategory::find($categoryId);
        $fallbackName = $cat ? $cat->name : 'General';
        $created = BlogSubCategory::create([
            'blog_category_id' => $categoryId,
            'name' => $fallbackName,
            'slug' => Str::slug($fallbackName) . '-general',
        ]);

        return (int) $created->id;
    }

    /**
     * Copy a local thumbnail image from ZIP into public storage & /uploads/images/blog/ or keep HTTP URL.
     */
    protected function copyOrKeepThumbnail(string $rawThumbnail, array $extractedImages, array &$results): ?string
    {
        if (empty($rawThumbnail)) {
            return null;
        }

        if (str_starts_with($rawThumbnail, 'http://') || str_starts_with($rawThumbnail, 'https://')) {
            return $rawThumbnail;
        }

        $sourcePath = $this->findExtractedImage($rawThumbnail, $extractedImages);
        if (!$sourcePath) {
            return null;
        }

        return $this->saveBlogAssetImage($sourcePath, basename($rawThumbnail), $results, true);
    }

    /**
     * Rewrite local <img src="..."> paths in HTML body and copy referenced files from extracted ZIP.
     */
    protected function rewriteAndCopyBodyImages(string $html, array $extractedImages, array &$results): string
    {
        if (empty($extractedImages) || empty($html)) {
            return $html;
        }

        return preg_replace_callback(
            '/(<(?:img|source)\b[^>]*?\bsrc\s*=\s*["\'])(?!https?:\/\/|\/\/|data:|\/storage\/|\/uploads\/)([^"\'<>\s]+)(["\'][^>]*>)/i',
            function ($m) use ($extractedImages, &$results) {
                $sourcePath = $this->findExtractedImage($m[2], $extractedImages);
                if (!$sourcePath) {
                    return $m[0];
                }
                $publicUrl = $this->saveBlogAssetImage($sourcePath, basename($m[2]), $results, false);
                return $m[1] . $publicUrl . $m[3];
            },
            $html
        );
    }

    protected function findExtractedImage(string $rawPath, array $extractedImages): ?string
    {
        $clean = ltrim(str_replace('\\', '/', parse_url($rawPath, PHP_URL_PATH) ?: $rawPath), './');
        $keyFull = strtolower($clean);
        $keyBase = strtolower(basename($clean));

        return $extractedImages[$keyFull] ?? $extractedImages[$keyBase] ?? null;
    }

    /**
     * Save image to public/uploads/images/blog/ and storage/app/public/blogs/bulk/.
     */
    protected function saveBlogAssetImage(string $sourcePath, string $originalName, array &$results, bool $returnStorageRelative): string
    {
        $base = Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) ?: 'image';
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION)) ?: 'webp';
        $finalName = $base . '.' . $ext;

        $uploadsDir = public_path('uploads/images/blog');
        if (!File::isDirectory($uploadsDir)) {
            File::makeDirectory($uploadsDir, 0755, true);
        }

        $bytes = File::get($sourcePath);
        File::put($uploadsDir . '/' . $finalName, $bytes);

        $storageRel = 'blogs/bulk/' . $finalName;
        Storage::disk('public')->put($storageRel, $bytes);

        $results['images']++;

        return $returnStorageRelative ? $storageRel : '/uploads/images/blog/' . $finalName;
    }

    protected function extractMetaContent(string $html, string $name): string
    {
        $quoted = preg_quote($name, '/');
        if (
            preg_match('/<meta\b[^>]*\bname=["\']' . $quoted . '["\'][^>]*\bcontent=["\']([^"\']*)["\']/i', $html, $m) ||
            preg_match('/<meta\b[^>]*\bcontent=["\']([^"\']*)["\'][^>]*\bname=["\']' . $quoted . '["\']/i', $html, $m)
        ) {
            return trim(html_entity_decode($m[1], ENT_QUOTES, 'UTF-8'));
        }
        return '';
    }

    protected function buildSeoScript(string $title, string $description, string $canonical, string $extraHead): string
    {
        $script = '<title>' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . "</title>\n";
        if (!empty($description)) {
            $script .= '<meta name="description" content="' . htmlspecialchars($description, ENT_QUOTES, 'UTF-8') . "\">\n";
        }
        if (!empty($canonical)) {
            $script .= '<link rel="canonical" href="' . htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8') . "\">\n";
        }
        if (!empty($extraHead)) {
            $script .= $extraHead . "\n";
        }
        return trim($script);
    }

    /**
     * Download demo CSV or ZIP template.
     */
    public function downloadDemo(string $type)
    {
        $csvContent = "title,slug,category,subcategory,topic,reading_time,image,meta_title,meta_description,content\n"
            . "\"Custom LED Sign Boards for Retail Stores\",\"custom-led-sign-boards-for-retail-stores\",\"Signages\",\"LED Signages\",\"LED Signages\",4,\"\",\"Custom LED Sign Boards | Brand Signages\",\"Explore how custom LED sign boards boost retail store visibility.\",\"<h2>Why Choose LED Sign Boards?</h2><p>LED sign boards deliver 24/7 storefront visibility with low energy consumption.</p>\"\n"
            . "\"Acrylic 3D Letters Guide for Offices\",\"acrylic-3d-letters-guide-for-offices\",\"Signages\",\"Acrylic Signages\",\"Acrylic Signages\",3,\"\",\"Acrylic 3D Letters Guide | Brand Signages\",\"Complete guide to laser-cut acrylic 3D letters for modern office branding.\",\"<h2>Benefits of Acrylic 3D Letters</h2><p>Precision laser-cut acrylic signage creates a sleek, professional reception look.</p>\"\n";

        if ($type === 'csv') {
            return response($csvContent, 200, [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="demo-bulk-blogs.csv"',
            ]);
        }

        $sampleHtml = <<<'HTML'
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Custom LED Sign Boards for Retail Stores | Brand Signages</title>
    <meta name="description" content="Explore how custom LED sign boards boost retail store visibility, brand recall, and foot traffic with durable, energy-efficient designs.">
    <meta name="slug" content="custom-led-sign-boards-for-retail-stores">
    <meta name="category" content="Signages">
    <meta name="subcategory" content="LED Signages">
    <meta name="topic" content="LED Signages">
    <meta name="reading_time" content="4">
    <meta name="thumbnail" content="images/sample-banner.webp">
</head>
<body>
    <header>
        <nav>Site Header (auto-stripped)</nav>
    </header>

    <main>
        <h1>Custom LED Sign Boards for Retail Stores</h1>
        <p>High-visibility LED sign boards help retail businesses stand out day and night while keeping energy costs low.</p>
        <h2>Benefits of LED Retail Signage</h2>
        <ul>
            <li>Bright, uniform illumination for 24/7 storefront visibility</li>
            <li>Weather-resistant acrylic and aluminum construction</li>
            <li>Custom typography, colors, and brand logo fabrication</li>
        </ul>
    </main>

    <footer>
        <p>Site Footer (auto-stripped)</p>
    </footer>
</body>
</html>
HTML;

        $readme = "BRAND SIGNAGES - BULK BLOG UPLOAD GUIDE\n"
            . "======================================\n\n"
            . "Option 1 (ZIP with HTML files + images/):\n"
            . "- Place your .html files in the ZIP and put referenced images in an images/ folder.\n"
            . "- Supported <meta> tags inside <head>:\n"
            . "  * <title> / <meta name=\"title\"> -> Blog & SEO title\n"
            . "  * <meta name=\"description\"> -> SEO meta description\n"
            . "  * <meta name=\"slug\"> -> URL slug\n"
            . "  * <meta name=\"category\"> & <meta name=\"subcategory\"> -> Auto-matched or created\n"
            . "  * <meta name=\"topic\"> & <meta name=\"reading_time\">\n"
            . "  * <meta name=\"thumbnail\"> -> Local relative path (images/...) or https:// URL\n"
            . "- <header>, <footer>, and <head> are stripped automatically.\n\n"
            . "Option 2 (CSV):\n"
            . "- Upload sample-blogs.csv directly or inside a ZIP with an images/ folder.\n";

        if (class_exists('\ZipArchive')) {
            $zipPath = storage_path('app/demo-bulk-blogs-' . uniqid() . '.zip');
            $zip = new \ZipArchive();
            if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === true) {
                $zip->addFromString('README.txt', $readme);
                $zip->addFromString('sample-blogs.csv', $csvContent);
                $zip->addFromString('custom-led-sign-boards-for-retail-stores.html', $sampleHtml);
                $zip->addEmptyDir('images');
                $zip->close();

                return response()->download($zipPath, 'demo-bulk-blogs.zip')->deleteFileAfterSend(true);
            }
        }

        return response($sampleHtml, 200, [
            'Content-Type' => 'text/html',
            'Content-Disposition' => 'attachment; filename="sample-blog-post.html"',
        ]);
    }

    public function downloadSampleFile()
    {
        return $this->downloadDemo('zip');
    }
}
