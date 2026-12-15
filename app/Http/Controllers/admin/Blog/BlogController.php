<?php

namespace App\Http\Controllers\Admin\Blog;

use App\Http\Controllers\Controller;
use App\Models\Blog;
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
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('topic', 'LIKE', "%{$search}%")
                  ->orWhere('content', 'LIKE', "%{$search}%");
        }
        $blogs = $query->orderBy('id', 'desc')->paginate(10);
        $subcategories = BlogSubCategory::all();
        return view('admin.blogs.index', compact('blogs', 'subcategories'));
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
     * Bulk upload blogs from HTML/PHP files or ZIP archives with auto header/footer setup,
     * SEO metadata extraction, and automatic sitemap sync.
     */
    public function bulkUpload(Request $request)
    {
        $request->validate([
            'files' => 'required',
            'files.*' => 'file|max:51200',
            'blog_sub_category_id' => 'required|exists:blog_sub_categories,id',
            'default_topic' => 'nullable|string|max:255',
            'default_reading_time' => 'nullable|integer|min:1',
            'default_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'overwrite' => 'nullable|boolean',
        ]);

        @ini_set('memory_limit', '512M');
        @set_time_limit(300);

        $defaultSubCategoryId = (int) $request->input('blog_sub_category_id');
        $defaultTopic = trim((string) $request->input('default_topic', ''));
        $defaultReadingTime = $request->filled('default_reading_time') ? (int) $request->input('default_reading_time') : null;
        $overwrite = $request->boolean('overwrite');

        $defaultImagePath = null;
        if ($request->hasFile('default_image')) {
            $defaultImagePath = $request->file('default_image')->store('blogs', 'public');
        }

        $results = [
            'created' => 0,
            'updated' => 0,
            'skipped' => 0,
            'seo_updated' => 0,
            'sitemap_synced' => 0,
            'images' => 0,
            'errors' => [],
        ];

        $uploadedFiles = $request->file('files');
        if (!is_array($uploadedFiles)) {
            $uploadedFiles = [$uploadedFiles];
        }

        $imageExtensions = ['jpg', 'jpeg', 'png', 'webp', 'svg', 'gif', 'avif', 'ico', 'bmp'];
        $htmlExtensions = ['html', 'htm', 'php', 'blade'];

        // Map of lowercase filename => public storage relative path (e.g. 'blogs/bulk/img.webp')
        $uploadedImages = [];
        $htmlFiles = [];

        foreach ($uploadedFiles as $uploadedFile) {
            if (!$uploadedFile->isValid()) {
                $results['errors'][] = "Uploaded file {$uploadedFile->getClientOriginalName()} was invalid or failed to upload.";
                continue;
            }

            $origName = $uploadedFile->getClientOriginalName();
            $ext = strtolower($uploadedFile->getClientOriginalExtension());

            if ($ext === 'zip') {
                $this->processBlogZipUpload($uploadedFile, $uploadedImages, $htmlFiles, $results);
            } elseif (in_array($ext, $imageExtensions)) {
                $storedPath = $this->storeBulkBlogImage($uploadedFile->getRealPath(), $origName);
                if ($storedPath) {
                    $uploadedImages[strtolower($origName)] = $storedPath;
                    $results['images']++;
                }
            } elseif (in_array($ext, $htmlExtensions)) {
                $htmlFiles[] = [
                    'filename' => $origName,
                    'content' => File::get($uploadedFile->getRealPath()),
                ];
            } else {
                $results['errors'][] = "Unsupported file type for {$origName}. Allowed: .html, .htm, .php, .zip, and images.";
            }
        }

        foreach ($htmlFiles as $fileData) {
            $this->processSingleBlogHtml(
                $fileData['content'],
                $fileData['filename'],
                $defaultSubCategoryId,
                $defaultTopic,
                $defaultReadingTime,
                $defaultImagePath,
                $uploadedImages,
                $overwrite,
                $results
            );
        }

        $msg = "Bulk blog upload completed: {$results['created']} created, {$results['updated']} updated, {$results['seo_updated']} SEO updated, {$results['sitemap_synced']} synced to sitemap.";
        if ($results['images'] > 0) {
            $msg .= " {$results['images']} image(s) uploaded.";
        }
        if ($results['skipped'] > 0) {
            $msg .= " ({$results['skipped']} skipped).";
        }

        if (!empty($results['errors'])) {
            Session::flash('error', implode('; ', array_slice($results['errors'], 0, 5)));
        }

        Session::flash('msg', $msg);
        return redirect()->route('blogs.index');
    }

    /**
     * Extract HTML files and images from a ZIP archive for bulk blog upload.
     */
    protected function processBlogZipUpload($file, array &$uploadedImages, array &$htmlFiles, array &$results): void
    {
        $zip = new \ZipArchive();
        if ($zip->open($file->getRealPath()) !== true) {
            $results['errors'][] = "Could not open ZIP file: " . $file->getClientOriginalName();
            return;
        }

        $tempDir = storage_path('app/temp_blog_zip_' . uniqid());
        File::makeDirectory($tempDir, 0755, true);
        $zip->extractTo($tempDir);
        $zip->close();

        $imageExtensions = ['jpg', 'jpeg', 'png', 'webp', 'svg', 'gif', 'avif', 'ico', 'bmp'];
        $htmlExtensions = ['html', 'htm', 'php'];

        foreach (File::allFiles($tempDir) as $extractedFile) {
            $relPath = $extractedFile->getRelativePathname();
            $baseName = $extractedFile->getFilename();
            if (str_contains($relPath, '__MACOSX') || str_starts_with($baseName, '.')) {
                continue;
            }

            $ext = strtolower($extractedFile->getExtension());
            if (in_array($ext, $imageExtensions)) {
                $storedPath = $this->storeBulkBlogImage($extractedFile->getRealPath(), $baseName);
                if ($storedPath) {
                    $uploadedImages[strtolower($baseName)] = $storedPath;
                    $results['images']++;
                }
            } elseif (in_array($ext, $htmlExtensions)) {
                $htmlFiles[] = [
                    'filename' => $baseName,
                    'content' => File::get($extractedFile->getRealPath()),
                ];
            }
        }

        File::deleteDirectory($tempDir);
    }

    /**
     * Store a bulk-uploaded image into public storage under blogs/bulk.
     */
    protected function storeBulkBlogImage(string $sourcePath, string $originalName): ?string
    {
        $safeName = Str::slug(pathinfo($originalName, PATHINFO_FILENAME));
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $finalName = ($safeName ?: 'image') . '.' . $ext;
        $storagePath = 'blogs/bulk/' . $finalName;

        Storage::disk('public')->put($storagePath, File::get($sourcePath));
        return $storagePath;
    }

    /**
     * Parse a single HTML blog file, strip header/footer wrappers, update SEO, and sync sitemap.
     */
    protected function processSingleBlogHtml(
        string $rawContent,
        string $filename,
        int $defaultSubCategoryId,
        string $defaultTopic,
        ?int $defaultReadingTime,
        ?string $defaultImagePath,
        array $uploadedImages,
        bool $overwrite,
        array &$results
    ): void {
        $title = null;
        $slug = null;
        $topic = null;
        $readingTime = null;

        if (preg_match('/<!--\s*Title:\s*([^\n\r->]+)/i', $rawContent, $m)) {
            $title = trim($m[1]);
        }
        if (preg_match('/<!--\s*Slug:\s*([^\n\r->]+)/i', $rawContent, $m)) {
            $slug = trim($m[1]);
        }
        if (preg_match('/<!--\s*Topic:\s*([^\n\r->]+)/i', $rawContent, $m)) {
            $topic = trim($m[1]);
        }
        if (preg_match('/<!--\s*Reading\s*Time:\s*(\d+)/i', $rawContent, $m)) {
            $readingTime = (int) $m[1];
        }

        if (empty($title) && preg_match('/<h1[^>]*>(.*?)<\/h1>/si', $rawContent, $m)) {
            $title = trim(html_entity_decode(strip_tags($m[1]), ENT_QUOTES, 'UTF-8'));
        }
        if (empty($title) && preg_match('/<title[^>]*>(.*?)<\/title>/si', $rawContent, $m)) {
            $title = trim(html_entity_decode(strip_tags($m[1]), ENT_QUOTES, 'UTF-8'));
        }

        $cleanBase = pathinfo($filename, PATHINFO_FILENAME);
        $cleanBase = preg_replace('/(\.blade)$/i', '', $cleanBase);
        $cleanBase = preg_replace('/[_-]index$/i', '', $cleanBase);

        if (empty($title)) {
            $title = Str::title(str_replace(['-', '_'], ' ', $cleanBase));
        }

        $slug = !empty($slug) ? Str::slug($slug) : Str::slug($cleanBase ?: $title);
        if (empty($slug)) {
            $results['errors'][] = "Skipped {$filename}: could not determine valid slug.";
            $results['skipped']++;
            return;
        }

        $subCategoryId = $this->resolveBlogSubCategoryId($rawContent, $defaultSubCategoryId);
        $cleanContent = $this->cleanBlogHtmlContent($rawContent, $uploadedImages);

        if (empty($topic)) {
            if (preg_match('/<meta\b[^>]*name=["\']keywords["\'][^>]*content=["\']([^"\']+)/i', $rawContent, $m)) {
                $parts = array_filter(array_map('trim', explode(',', $m[1])));
                $topic = $parts[0] ?? '';
            }
        }
        if (empty($topic)) {
            if (!empty($defaultTopic)) {
                $topic = $defaultTopic;
            } else {
                $subCat = BlogSubCategory::find($subCategoryId);
                $topic = $subCat ? $subCat->name : 'Signages';
            }
        }

        if (empty($readingTime)) {
            $wordCount = str_word_count(strip_tags($cleanContent));
            $readingTime = $defaultReadingTime ?: max(1, (int) ceil($wordCount / 200));
        }

        $featuredImage = $this->resolveBlogFeaturedImage($rawContent, $uploadedImages, $defaultImagePath);
        $seoScript = $this->extractBlogSeoScript($rawContent, $title, $cleanContent);

        $existing = Blog::where('slug', $slug)->first();

        if ($existing) {
            if (!$overwrite) {
                $results['skipped']++;
                return;
            }

            $oldSlug = $existing->slug;
            $existing->blog_sub_category_id = $subCategoryId;
            $existing->title = $title;
            $existing->content = $cleanContent;
            $existing->topic = $topic;
            $existing->reding_time = $readingTime;
            if (!empty($featuredImage)) {
                $existing->image = $featuredImage;
            }
            $existing->save();
            $blog = $existing;
            $results['updated']++;
        } else {
            $blog = Blog::create([
                'blog_sub_category_id' => $subCategoryId,
                'title' => $title,
                'slug' => $slug,
                'content' => $cleanContent,
                'image' => $featuredImage,
                'gallery_images' => [],
                'topic' => $topic,
                'reding_time' => $readingTime,
            ]);
            $oldSlug = null;
            $results['created']++;
        }

        // Auto-update SEO data for blogs/{slug}
        if (!empty($seoScript)) {
            SEO::updateOrCreate(
                ['page_url' => 'blogs/' . $blog->slug],
                ['script' => $seoScript]
            );
            $results['seo_updated']++;
        }

        // Auto-add/update Sitemap
        try {
            $domain = SitemapService::getDomain();
            $oldUrl = !empty($oldSlug) ? $domain . '/blogs/' . ltrim($oldSlug, '/') : null;
            $newUrl = $domain . '/blogs/' . ltrim($blog->slug, '/');
            SitemapService::addOrUpdateUrl($newUrl, $oldUrl);
            $results['sitemap_synced']++;
        } catch (\Throwable $e) {
            Log::error('Sitemap blog bulk sync error: ' . $e->getMessage());
            $results['errors'][] = "Sitemap sync failed for {$blog->slug}: " . $e->getMessage();
        }
    }

    /**
     * Resolve subcategory from optional HTML comment, falling back to selected default.
     */
    protected function resolveBlogSubCategoryId(string $rawContent, int $defaultSubCategoryId): int
    {
        if (preg_match('/<!--\s*(?:Subcategory|Category):\s*([^\n\r->]+)/i', $rawContent, $m)) {
            $needle = trim($m[1]);
            $found = BlogSubCategory::where('slug', Str::slug($needle))
                ->orWhere('name', 'LIKE', $needle)
                ->first();
            if ($found) {
                return (int) $found->id;
            }
        }

        return $defaultSubCategoryId;
    }

    /**
     * Resolve featured image from comment, uploaded images, or default image.
     */
    protected function resolveBlogFeaturedImage(string $rawContent, array $uploadedImages, ?string $defaultImagePath): ?string
    {
        if (preg_match('/<!--\s*Image:\s*([^\n\r->]+)/i', $rawContent, $m)) {
            $imgKey = strtolower(basename(trim($m[1])));
            if (isset($uploadedImages[$imgKey])) {
                return $uploadedImages[$imgKey];
            }
        }

        if (preg_match('/<img\b[^>]*\bsrc=["\']([^"\']+)["\']/i', $rawContent, $m)) {
            $imgKey = strtolower(basename(parse_url($m[1], PHP_URL_PATH) ?: $m[1]));
            if (isset($uploadedImages[$imgKey])) {
                return $uploadedImages[$imgKey];
            }
        }

        return $defaultImagePath;
    }

    /**
     * Extract SEO <title>, <meta name="description">, and optional <style> into SEO script format.
     */
    protected function extractBlogSeoScript(string $rawContent, string $fallbackTitle, string $cleanContent): string
    {
        $metaTitle = null;
        $metaDescription = null;

        if (preg_match('/<!--\s*Meta\s*Title:\s*([^\n\r->]+)/i', $rawContent, $m)) {
            $metaTitle = trim($m[1]);
        } elseif (preg_match('/<title[^>]*>(.*?)<\/title>/si', $rawContent, $m)) {
            $metaTitle = trim(html_entity_decode(strip_tags($m[1]), ENT_QUOTES, 'UTF-8'));
        }
        $metaTitle = $metaTitle ?: $fallbackTitle;

        if (preg_match('/<!--\s*Meta\s*Description:\s*([^\n\r->]+)/i', $rawContent, $m)) {
            $metaDescription = trim($m[1]);
        } elseif (
            preg_match('/<meta\b[^>]*\bname=["\']description["\'][^>]*\bcontent=["\']([^"\']*)["\']/i', $rawContent, $m) ||
            preg_match('/<meta\b[^>]*\bcontent=["\']([^"\']*)["\'][^>]*\bname=["\']description["\']/i', $rawContent, $m) ||
            preg_match('/<meta\b[^>]*\bproperty=["\']og:description["\'][^>]*\bcontent=["\']([^"\']*)["\']/i', $rawContent, $m)
        ) {
            $metaDescription = trim(html_entity_decode($m[1], ENT_QUOTES, 'UTF-8'));
        }

        if (empty($metaDescription) && preg_match('/<p[^>]*>(.*?)<\/p>/si', $cleanContent, $m)) {
            $plainText = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($m[1]), ENT_QUOTES, 'UTF-8')));
            $metaDescription = Str::limit($plainText, 160, '');
        }

        $safeTitle = htmlspecialchars($metaTitle, ENT_QUOTES, 'UTF-8');
        $script = "<title>{$safeTitle}</title>\n";

        if (!empty($metaDescription)) {
            $safeDesc = htmlspecialchars($metaDescription, ENT_QUOTES, 'UTF-8');
            $script .= "<meta name=\"description\" content=\"{$safeDesc}\">\n";
        }

        if (preg_match('/<head\b[^>]*>.*?(<style\b[^>]*>.*?<\/style>).*?<\/head>/si', $rawContent, $styleMatch)) {
            $script .= $styleMatch[1] . "\n";
        }

        return trim($script);
    }

    /**
     * Strip header, footer, head, and layout wrappers so the blog renders cleanly inside appLayout.
     */
    protected function cleanBlogHtmlContent(string $content, array $uploadedImages): string
    {
        $content = preg_replace('/^\xEF\xBB\xBF/', '', $content);

        if (preg_match('/@section\([\'"]content[\'"]\)(.*?)@endsection/si', $content, $m)) {
            $content = $m[1];
        }

        $content = preg_replace('/@extends\([^\)]+\)/i', '', $content);
        $content = preg_replace('/@section\([^\)]+\)/i', '', $content);
        $content = preg_replace('/@endsection/i', '', $content);

        if (preg_match('/<body[^>]*>(.*?)<\/body>/si', $content, $m)) {
            $content = $m[1];
        }

        $content = preg_replace('/<head\b[^>]*>.*?<\/head>/si', '', $content);
        $content = preg_replace('/<header\b[^>]*>.*?<\/header>/si', '', $content);
        $content = preg_replace('/<footer\b[^>]*>.*?<\/footer>/si', '', $content);
        $content = preg_replace('/<!DOCTYPE[^>]*>/i', '', $content);
        $content = preg_replace('/<\/?html[^>]*>/i', '', $content);
        $content = preg_replace('/<\/?body[^>]*>/i', '', $content);

        // Rewrite relative image paths to /storage/blogs/bulk/... when uploaded in the same batch
        if (!empty($uploadedImages)) {
            $content = preg_replace_callback(
                '/(<(?:img|source)\b[^>]*?\bsrc\s*=\s*["\'])(?!https?:\/\/|\/\/|\/storage\/)([^"\'<>\s]+)(["\'][^>]*>)/i',
                function ($m) use ($uploadedImages) {
                    $key = strtolower(basename(parse_url($m[2], PHP_URL_PATH) ?: $m[2]));
                    if (isset($uploadedImages[$key])) {
                        return $m[1] . '/storage/' . $uploadedImages[$key] . $m[3];
                    }
                    return $m[0];
                },
                $content
            );
        }

        return trim($content);
    }

    /**
     * Download a sample ZIP template for bulk blog HTML upload.
     */
    public function downloadSampleFile()
    {
        $sampleHtml = <<<'HTML'
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Custom LED Sign Boards for Retail Stores | Brand Signages</title>
    <meta name="description" content="Explore how custom LED sign boards boost retail store visibility, brand recall, and foot traffic with durable, energy-efficient designs.">
</head>
<body>
    <!-- Optional metadata comments:
         Slug: custom-led-sign-boards-for-retail-stores
         Topic: LED Signages
         Reading Time: 4
    -->
    <header>
        <!-- Any <header> tag in uploaded HTML is automatically stripped so the site header is used -->
        <nav>Site Header Placeholder</nav>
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

        <h2>Choosing the Right Sign Board</h2>
        <p>Consider viewing distance, facade material, and local lighting regulations when selecting your storefront signage.</p>
    </main>

    <footer>
        <!-- Any <footer> tag in uploaded HTML is automatically stripped so the site footer is used -->
        <p>Site Footer Placeholder</p>
    </footer>
</body>
</html>
HTML;

        if (class_exists('\ZipArchive')) {
            $zipPath = storage_path('app/sample-bulk-blogs-' . uniqid() . '.zip');
            $zip = new \ZipArchive();
            if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === true) {
                $zip->addFromString('custom-led-sign-boards-for-retail-stores.html', $sampleHtml);
                $zip->addEmptyDir('images');
                $zip->close();

                return response()->download($zipPath, 'sample-bulk-blogs.zip')->deleteFileAfterSend(true);
            }
        }

        return response($sampleHtml, 200, [
            'Content-Type' => 'text/html',
            'Content-Disposition' => 'attachment; filename="sample-blog-post.html"',
        ]);
    }
}
