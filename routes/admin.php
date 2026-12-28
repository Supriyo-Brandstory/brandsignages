<?php

use App\Http\Controllers\admin\auth\AuthController;
use App\Http\Controllers\admin\Blog\BlogController;
use App\Http\Controllers\admin\dashboard\DashboardController;
use App\Http\Controllers\admin\query\coustomQuery;
use App\Http\Controllers\admin\seo\SEOController;
use App\Http\Controllers\admin\sitemap\SitemapController;
use App\Http\Controllers\admin\Blog\CategoryController;
use App\Http\Controllers\admin\DatabaseController;
use App\Http\Controllers\admin\query\contactController;
use App\Http\Controllers\admin\MenuController;
use App\Http\Controllers\admin\MediaController;
use App\Http\Controllers\admin\CustomPageController;
use App\Http\Controllers\admin\BackupController;
use App\Http\Controllers\admin\CareerController;
use App\Models\Contact;
use Illuminate\Support\Facades\Route;

Route::get('admin/login', [AuthController::class, 'showLogin'])->name('admin.showlogin');
Route::post('admin/login', [AuthController::class, 'login'])->name('admin.login');

Route::group(['prefix' => 'admin', 'middleware' => 'admin'], function () {
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('admin.dashboard');

    // Media Manager
    Route::get('/media', [MediaController::class, 'index'])->name('admin.media.index');
    Route::post('/media/upload', [MediaController::class, 'upload'])->name('admin.media.upload');
    Route::post('/media/folder', [MediaController::class, 'createFolder'])->name('admin.media.folder');
    Route::delete('/media/delete', [MediaController::class, 'delete'])->name('admin.media.delete');

    Route::resource('/seo', SEOController::class);
    Route::post('/sitemap/sync', [SitemapController::class, 'sync'])->name('sitemap.sync');
    Route::resource('/sitemap', SitemapController::class);
    route::resource('categories', CategoryController::class);
    Route::resource('menus', MenuController::class);
    Route::post('/menus/update-order', [MenuController::class, 'updateOrder'])->name('menus.updateOrder');
    Route::post('/categories/update-order', [CategoryController::class, 'updateOrder'])->name('mcategories.updateOrder');
    Route::get('categories/{id}/edit/{type}', [CategoryController::class, 'edit'])->name('mcategories.edit');
    Route::delete('subcategories/{id}', [CategoryController::class, 'subcategorydestroy'])->name('subcategories.destroy');
    Route::get('/blogs/bulk-upload', [BlogController::class, 'bulkUploadForm'])->name('blogs.bulk-upload');
    Route::post('/blogs/bulk-upload', [BlogController::class, 'processBulkUpload'])->name('blogs.bulk-upload.process');
    Route::get('/blogs/demo/{type}', [BlogController::class, 'downloadDemo'])->name('blogs.demo');
    Route::get('/blogs/subcategories-by-category/{categoryId}', [BlogController::class, 'getSubCategoriesByCategory'])->name('blogs.subcategories-by-category');
    Route::get('/blogs/sample-file', [BlogController::class, 'downloadSampleFile'])->name('blogs.sample-file');
    Route::delete('/blogs/bulk-delete', [BlogController::class, 'bulkDelete'])->name('blogs.bulk-delete');
    route::resource('blogs', BlogController::class);
    Route::delete('blogs/{id}/gallery/{index}', [BlogController::class, 'deleteGalleryImage'])->name('blogs.deleteGalleryImage');
    route::resource('contacts', contactController::class);
    Route::get('/enquiries-export-csv', [contactController::class, 'exportCsv'])->name('admin.enquiries.export-csv');
    route::resource('custom-inquiries', coustomQuery::class);

    Route::post('/custom-pages/bulk-upload', [CustomPageController::class, 'bulkUpload'])->name('custom-pages.bulk-upload');
    Route::get('/custom-pages/sample-file', [CustomPageController::class, 'downloadSampleFile'])->name('custom-pages.sample-file');
    Route::delete('/custom-pages/bulk-delete', [CustomPageController::class, 'bulkDelete'])->name('custom-pages.bulk-delete');
    Route::resource('custom-pages', CustomPageController::class);
    Route::post('/custom-pages/visual-editor', [CustomPageController::class, 'visualEditorPreview'])->name('custom-pages.visual-editor');
    Route::get('/manage-css', [CustomPageController::class, 'manageCss'])->name('custom-pages.manage-css');
    Route::post('/manage-css', [CustomPageController::class, 'createCss'])->name('custom-pages.create-css');
    Route::get('/manage-css/{filename}/edit', [CustomPageController::class, 'editCss'])->name('custom-pages.edit-css');
    Route::post('/manage-css/{filename}/edit', [CustomPageController::class, 'updateCss'])->name('custom-pages.update-css');
    Route::delete('/manage-css/{filename}', [CustomPageController::class, 'destroyCss'])->name('custom-pages.destroy-css');

    Route::get('/careers/applications', [CareerController::class, 'applications'])->name('admin.careers.applications');
    Route::delete('/careers/applications/{application}', [CareerController::class, 'destroyApplication'])->name('admin.careers.applications.destroy');
    Route::resource('careers', CareerController::class)->names('admin.careers')->except(['show']);

    // Route to show the export page
    Route::get('/export-database', [DatabaseController::class, 'showExportPage'])->name('show.export.page');

    // Route to trigger the export process
    Route::get('/export-database/start', [DatabaseController::class, 'exportAll'])->name('export.database');
    Route::get('/export-database/csv', [DatabaseController::class, 'exportCsvAll'])->name('export.csv');
    Route::get('/export-database/csv-all', [DatabaseController::class, 'exportAllInOneCSV'])->name('export.csv.all');
    Route::get('/export-database/mysql-all', [DatabaseController::class, 'exportAllInOneMySQL'])->name('export.mysql.all');

    // Backup Routes
    Route::get('/backups', [BackupController::class, 'index'])->name('admin.backups.index');
    Route::get('/backups/create', [BackupController::class, 'create'])->name('admin.backups.create');
    Route::get('/backups/{id}/download', [BackupController::class, 'download'])->name('admin.backups.download');
    Route::get('/backups/{id}/email', [BackupController::class, 'sendEmail'])->name('admin.backups.email');
    Route::delete('/backups/{id}', [BackupController::class, 'destroy'])->name('admin.backups.destroy');
    Route::post('/backups/settings', [BackupController::class, 'updateSettings'])->name('admin.backups.settings');
    Route::post('/backups/import', [BackupController::class, 'import'])->name('admin.backups.import');


    Route::get('log-out', [AuthController::class, 'adminLogout'])->name('admin.logout');
});
