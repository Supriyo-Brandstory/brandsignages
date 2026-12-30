<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogSubCategory;
use App\Models\Contact;
use App\Models\CustomInquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\SEO;
use App\Models\Sitemap;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;

class frontendController extends Controller

{
    public function customPage($slug)
    {
        $page = \App\Models\CustomPage::where('slug', $slug)->firstOrFail();
        $currentRoute = $slug;
        $seo = SEO::where('page_url', 'like', '%' . $slug . '%')->first();

        // Fetch blogs so @foreach ($blogs as $blog) works inside custom page content
        $blogs = Blog::orderBy('id', 'desc')->take(3)->get();

        // Compile the stored HTML content as a Blade template so that
        // {{ asset() }}, @foreach, <x-component />, etc. all work.
        $renderedContent = \Illuminate\Support\Facades\Blade::render(
            $page->content ?? '',
            ['blogs' => $blogs]
        );

        return view('frontend.custom_page', compact('page', 'seo', 'blogs', 'renderedContent'));
    }


    public function sitemap()
    {
        // Fetch sitemap data from the database
        $sitemap = Sitemap::first();

        // Return the view with the XML content and set the correct content type
        return Response::make(view('frontend.sitemap', compact('sitemap')), 200, [
            'Content-Type' => 'application/xml',
        ]);
    }
    public function index()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        $blogs = Blog::orderBy('id', 'desc')->where('blog_sub_category_id', 2)->take(3)->get();
        return view('frontend.index', compact('seo', 'blogs'));
    }

    public function services()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.service', compact('seo'));
    }

    public function our_clients()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.our-clients', compact('seo'));
    }

    public function products()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.products', compact('seo'));
    }

    //Signages
    public function arcylic_signages()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        $blogs = Blog::orderBy('id', 'desc')->where('blog_sub_category_id', 5)->take(3)->get();
        return view('frontend.signages.arcylic-signages', compact('seo', 'blogs'));
    }
    public function metal_signages()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.metal-signages', compact('seo'));
    }
    public function digital_signages()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        $blogs = Blog::orderBy('id', 'desc')->where('blog_sub_category_id', 3)->take(3)->get();
        return view('frontend.signages.digital-signages', compact('seo', 'blogs'));
    }
    public function digital_signages_2()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        $blogs = Blog::orderBy('id', 'desc')->where('blog_sub_category_id', 3)->take(3)->get();
        return view('frontend.signages.digital-signages-2', compact('seo', 'blogs'));
    }
    public function outdoor_signages()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.outdoor-signages', compact('seo'));
    }
    public function indoor_signages()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.indoor-signages', compact('seo'));
    }
    public function neon_signages()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        $blogs = Blog::orderBy('id', 'desc')->where('blog_sub_category_id', 8)->take(3)->get();
        return view('frontend.signages.neon-signages', compact('seo', 'blogs'));
    }
    // public function neon_signages_2()
    // {
    //     $currentRoute = Route::current()->uri();
    //     $seo = SEO::where('page_url', $currentRoute)->first();
    //     $blogs = Blog::orderBy('id', 'desc')->where('blog_sub_category_id', 8)->take(3)->get();
    //     return view('frontend.signages.neon-signages-2', compact('seo', 'blogs'));
    // }
    public function led_signages()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        $blogs = Blog::orderBy('id', 'desc')->where('blog_sub_category_id', 9)->take(3)->get();
        return view('frontend.signages.led-light-signages', compact('seo', 'blogs'));
    }
    public function hospital_signages()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.hospital-signages', compact('seo'));
    }
    // public function hospital_signages_2()
    // {
    //     $currentRoute = Route::current()->uri();
    //     $seo = SEO::where('page_url', $currentRoute)->first();
    //     return view('frontend.signages.hospital-signages-2', compact('seo'));
    // }
    public function restaurant_signages()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.restaurant-signages', compact('seo'));
    }
    public function construction_safety_signages()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.construction-safety-signages', compact('seo'));
    }
    public function office_signages()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.office-signages', compact('seo'));
    }
    public function fire_safety_signages()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.fire-safety-signages', compact('seo'));
    }
    public function door_signages()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.door-signages', compact('seo'));
    }
    public function house_number_signages()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.house-number-signages', compact('seo'));
    }
    public function nameplate_signages()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.nameplate-signages', compact('seo'));
    }
    public function restroom_signages()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.restroom-signages', compact('seo'));
    }
    public function restroom_signages_2()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        $blogs = Blog::orderBy('id', 'desc')->take(3)->get();
        return view('frontend.signages.restroom-signages-2', compact('seo', 'blogs'));
    }
    public function prohibitory_signages()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.prohibitory-signages', compact('seo'));
    }
    public function office_desk_signages()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.office-desk-signages', compact('seo'));
    }
    public function floor_signages()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.floor-signages', compact('seo'));
    }
    public function room_name_plates()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.room-name-plates', compact('seo'));
    }
    public function digital_signage_for_retail()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.digital-signage-for-retail', compact('seo'));
    }
    public function restaurant_menu_boards()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.restaurant-menu-boards', compact('seo'));
    }
    public function led_acrylic_glow_sign()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.led-acrylic-3d-glow-sign-board', compact('seo'));
    }
    public function three_d_led_acrylic_letters()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.3d-led-acrylic-letters', compact('seo'));
    }
    public function three_d_acrylic_letters_nonlit()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.3d-acrylic-letter-non-lit', compact('seo'));
    }
    public function three_d_acrylic_letters_acp()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.3d-acp-letter-acrylic', compact('seo'));
    }
    public function acrylic_led_letter_two_d()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.acrylic-led-letter', compact('seo'));
    }
    public function aluminum_channel_letters()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.led-aluminum-channel-letters', compact('seo'));
    }
    public function stencil_cut_letters()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.2d-stencil-cut-acrylic-led-letters', compact('seo'));
    }
    public function metal_led_letters()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.metal-led-letters', compact('seo'));
    }
    public function crystal_led_letters()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.3d-crystal-led-letters', compact('seo'));
    }
    public function sky_signs()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.sky-sign-boards', compact('seo'));
    }
    public function led_dot_matrix()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.led-dot-matrix-display', compact('seo'));
    }
    public function flexible_led_display()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.flexible-led-display-boards', compact('seo'));
    }

    //    signagesResion
    public function acrylic_signage_manufacturer_bangalore()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        $blogs = Blog::orderBy('id', 'desc')->where('blog_sub_category_id', 5)->take(3)->get();
        return view('frontend.signagesResion.acrylic-signage-manufacturer-bangalore', compact('seo', 'blogs'));
    }
    public function steel_signage_manufacturer_bangalore()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signagesResion.steel-signage-manufacturer-bangalore', compact('seo'));
    }
    public function digital_signage_company_bangalore()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        $blogs = Blog::orderBy('id', 'desc')->where('blog_sub_category_id', 3)->take(3)->get();
        return view('frontend.signagesResion.digital-signage-company-bangalore', compact('seo', 'blogs'));
    }
    public function neon_sign_board_bangalore()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        $blogs = Blog::orderBy('id', 'desc')->where('blog_sub_category_id', 8)->take(3)->get();
        return view('frontend.signagesResion.neon-sign-board-bangalore', compact('seo', 'blogs'));
    }

    public function signage_in_bangalore()
    {
        // $currentRoute = Route::current()->uri();
        // $seo = SEO::where('page_url', $currentRoute)->first();
        //  $blogs = Blog::orderBy('id', 'desc')->where('blog_sub_category_id',2)->take(3)->get();
        // return view('frontend.signagesResion.signage-in-bangalore', compact('seo','blogs'));
        return redirect('/')->setStatusCode(301);
    }
    public function led_sign_board_in_bangalore()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        $blogs = Blog::orderBy('id', 'desc')->where('blog_sub_category_id', 9)->take(3)->get();

        return view('frontend.signagesResion.led-sign-board-in-bangalore', compact('seo', 'blogs'));
    }

    public function hospital_signages_in_bangalore()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signagesResion.hospital-signages-in-bangalore', compact('seo'));
    }
    public function safety_signages_in_bangalore()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signagesResion.safety-signages-in-bangalore', compact('seo'));
    }

    public function name_plate_signages_in_bangalore()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signagesResion.name-plate-signages-in-bangalore', compact('seo'));
    }
    public function restroom_signs_in_bangalore()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signagesResion.restroom-signs-in-bangalore', compact('seo'));
    }
    public function office_desk_signs_in_bangalore()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signagesResion.office-desk-signs-in-bangalore', compact('seo'));
    }
    public function shop_name_board_bangalore()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        $blogs = Blog::orderBy('id', 'desc')->where('blog_sub_category_id', 11)->take(3)->get();
        return view('frontend.signages.name-board-designs-for-shops-bangalore', compact('seo', 'blogs'));
    }
    public function led_light_board_design()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        $blogs = Blog::orderBy('id', 'desc')->where('blog_sub_category_id', 11)->take(3)->get();
        return view('frontend.signages.light-board-design', compact('seo', 'blogs'));
    }
    public function name_board_office_bangalore()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.name-board-design-for-office-bangalore', compact('seo'));
    }
    public function board_design_bangalore()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.name-board-design-bangalore', compact('seo'));
    }
    public function sign_board_design_bangalore()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.sign-board-design-bangalore', compact('seo'));
    }

    public function doctor_name_board_design()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.doctor-name-board-design', compact('seo'));
    }

    public function acrylic_name_board()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.acrylic-name-board', compact('seo'));
    }

    public function company_name_board()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.company-name-board', compact('seo'));
    }

    public function house_name_board_design()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.house-name-board-design', compact('seo'));
    }
    public function led_name_board_for_shop()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.led-name-board-for-shop', compact('seo'));
    }
    public function sign_board_manufacturers()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.sign-board-manufacturers', compact('seo'));
    }

    //chennai
    public function signage_company_in_chennai()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        $blogs = Blog::orderBy('id', 'desc')->where('blog_sub_category_id', 10)->take(3)->get();
        return view('frontend.signagesResion.signages-in-chennai', compact('seo', 'blogs'));
    }
    public function acrylic_signages_in_chennai()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signagesResion.acrylic-signages-in-chennai', compact('seo'));
    }
    public function metal_sign_in_chennai()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signagesResion.metal-stainless-steel-chennai', compact('seo'));
    }
    public function leading_digital_signages_manufacturer_in_chennai()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signagesResion.leading-digital-signages-manufacturer-in-chennai', compact('seo'));
    }


    public function custom_neon_sign_board_in_chennai()
    {

        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signagesResion.custom-neon-sign-boards-in-chennai', compact('seo'));
    }
    public function led_display_board_in_chennai()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signagesResion.led-display-board-in-chennai', compact('seo'));
    }
    public function hospital_medical_signages_chennai()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signagesResion.hospital-medical-signages-chennai', compact('seo'));
    }
    public function high_quality_safety_signages_in_chennai()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signagesResion.high-quality-safety-signages-in-chennai', compact('seo'));
    }
    public function high_quality_restroom_signs_in_chennai()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signagesResion.high-quality-restroom-signs-in-chennai', compact('seo'));
    }
    //mumbai

    public function leading_signage_company_in_mumbai()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        $blogs = Blog::orderBy('id', 'desc')->where('blog_sub_category_id', 7)->take(3)->get();
        return view('frontend.signagesResion.leading-signage-company-in-mumbai', compact('seo', 'blogs'));
    }
    public function premium_acrylic_sign_boards_in_mumbai()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signagesResion.premium-acrylic-sign-boards-in-mumbai', compact('seo'));
    }
    public function digital_signages_manufacturer_in_mumbai()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signagesResion.digital-signages-manufacturer-in-mumbai', compact('seo'));
    }
    public function led_display_board_in_mumbai()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signagesResion.led-display-board-in-mumbai', compact('seo'));
    }
    public function hospital_and_medical_signages_in_mumbai()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signagesResion.hospital-and-medical-signages-in-mumbai', compact('seo'));
    }
    public function construction_fire_safety_signages_in_mumbai()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signagesResion.construction-fire-safety-signages-in-mumbai', compact('seo'));
    }
    public function name_plate_signs_manufacturer_mumbai()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signagesResion.name-plate-signs-manufacturer-mumbai', compact('seo'));
    }
    public function office_signages_in_mumbai()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signagesResion.office-signages-in-mumbai', compact('seo'));
    }
    public function stainless_steel_sign_board_manufacturer_mumbai()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signagesResion.stainless-steel-sign-board-manufacturer-mumbai', compact('seo'));
    }
    public function neon_sign_board_in_mumbai()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signagesResion.neon-sign-board-in-mumbai', compact('seo'));
    }
    public function restroom_signs_in_mumbai()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signagesResion.restroom-signs-in-mumbai', compact('seo'));
    }

//hyderabad

    public function leading_signage_company_in_hyderabad()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        $blogs = Blog::orderBy('id', 'desc')->where('blog_sub_category_id', 7)->take(3)->get();
        return view('frontend.signagesResion.leading-signage-company-in-hyderabad', compact('seo', 'blogs'));
    }
    public function premium_acrylic_sign_boards_in_hyderabad()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signagesResion.premium-acrylic-sign-boards-in-hyderabad', compact('seo'));
    }
    public function digital_signages_manufacturer_in_hyderabad()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signagesResion.digital-signages-manufacturer-in-hyderabad', compact('seo'));
    }
    public function led_display_board_in_hyderabad()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signagesResion.led-display-board-in-hyderabad', compact('seo'));
    }
    public function hospital_and_medical_signages_in_hyderabad()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signagesResion.hospital-and-medical-signages-in-hyderabad', compact('seo'));
    }
    public function construction_fire_safety_signages_in_hyderabad()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signagesResion.construction-fire-safety-signages-in-hyderabad', compact('seo'));
    }
    public function name_plate_signs_manufacturer_hyderabad()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signagesResion.name-plate-signs-manufacturer-hyderabad', compact('seo'));
    }
    public function office_signages_in_hyderabad()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signagesResion.office-signages-in-hyderabad', compact('seo'));
    }
    public function stainless_steel_sign_board_manufacturer_hyderabad()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signagesResion.stainless-steel-sign-board-manufacturer-hyderabad', compact('seo'));
    }
    public function neon_sign_board_in_hyderabad()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signagesResion.neon-sign-board-in-hyderabad', compact('seo'));
    }
    public function restroom_signs_in_hyderabad()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signagesResion.restroom-signs-in-hyderabad', compact('seo'));
    }

    public function contact_us()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.contact-us', compact('seo'));
    }


    public function about_us()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.about-us', compact('seo'));
    }

    public function faq()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.faq', compact('seo'));
    }

    public function testimonials()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.testimonials', compact('seo'));
    }

    public function titan_case_study()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.case-studies.titan-showroom-sign-board', compact('seo'));
    }

    public function fortis_hospital_case_study()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.case-studies.fortis-hospital-sign-board', compact('seo'));
    }

    public function case_study()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.case-studies.case-studies', compact('seo'));
    }

    public function tanishq_case_study()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.case-studies.tanishq-sign-board', compact('seo'));
    }

    public function prestidge_group_case_study()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.case-studies.prestidge-group-sign-board', compact('seo'));
    }

    public function medplus_pharmacy_case_study()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.case-studies.medplus-pharmacy-sign-board', compact('seo'));
    }

    public function cafe_mocha_case_study()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.case-studies.cafe-mocha-sign-board', compact('seo'));
    }




    //     public function __construct()
    // {
    //     session(['captcha_text' => $this->generateCaptcha()]);
    // }

    // private function generateCaptcha()
    // {
    //     $characters = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    //     return substr(str_shuffle($characters), 0, 6);
    // }

    // public function store(Request $request)
    // {
    //     // Check captcha
    //     if (strtolower($request->input('captcha_input')) !== strtolower(session('captcha_text'))) {
    //         return redirect()->back()
    //             ->withInput()
    //             ->with('captcha_error', 'Captcha is incorrect. Please try again.')
    //             ->with('captcha_text', $this->generateCaptcha());
    //     }

    //     // Validate other fields
    //     $request->validate([
    //         'first_name' => 'required|string|max:255',
    //         'last_name' => 'required|string|max:255',
    //         'email' => 'required|email',
    //         'phone_number' => 'required|string|max:20',
    //         'message' => 'nullable|string|max:5000',
    //     ]);

    //     Contact::create($request->except('captcha_input'));

    //     return redirect()->back()
    //         ->with('success', 'Your message has been sent successfully!')
    //         ->with('captcha_text', $this->generateCaptcha());
    // }

    public function store(Request $request)
    {
        if ($request->filled('website_url')) {
            return response()->json([
                'success' => true,
                'message' => 'Your message has been sent successfully!',
            ]);
        }

        $formType = $request->input('form_type', 'general');

        if ($formType === 'partner') {
            $rules = [
                'first_name'            => 'required|string|max:255',
                'business_name'         => 'required|string|max:255',
                'phone_number'          => 'required|string|max:20',
                'email'                 => 'required|email|max:255',
                'location'              => 'required|string|max:255',
                'company_website'       => 'nullable|string|max:255',
                'nature_of_business'    => 'required|string|max:255',
                'years_in_business'     => 'nullable|string|max:100',
                'serviceable_locations' => 'required|string|max:500',
                'message'               => 'required|string|max:5000',
                'portfolio_files'       => 'nullable|array',
                'portfolio_files.*'     => 'file|mimes:pdf,doc,docx,jpg,jpeg,png,webp,zip|max:10240',
                'privacy_consent'       => 'accepted',
                'captcha'               => 'nullable',
            ];
        } elseif ($formType === 'enquiry') {
            $rules = [
                'first_name'   => 'required|string|max:255',
                'company_name' => 'nullable|string|max:255',
                'phone_number' => 'required|string|max:20',
                'email'        => 'nullable|email|max:255',
                'location'     => 'required|string|max:255',
                'budget'       => 'nullable|string|max:100',
                'message'      => 'required|string|max:5000',
                'captcha'      => 'nullable',
            ];
        } else {
            $rules = [
                'first_name'   => 'required|string|max:255',
                'last_name'    => 'nullable|string|max:255',
                'email'        => 'nullable|email|max:255',
                'phone_number' => 'required|string|max:20',
                'message'      => 'nullable|string|max:5000',
                'location'     => 'nullable|string|max:255',
                'captcha'      => 'nullable',
            ];
        }

        $validator = Validator::make($request->all(), $rules, [
            'privacy_consent.accepted' => 'You must agree to the Privacy Policy to continue.',
            'portfolio_files.*.max' => 'Each uploaded file must not exceed 10MB.',
        ]);

        if ($validator->fails()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $first_name = trim((string) $request->input('first_name', ''));
        $last_name  = trim((string) $request->input('last_name', ''));

        if ($last_name === '' && $first_name !== '') {
            $nameParts = preg_split('/\s+/', $first_name);
            if (is_array($nameParts) && count($nameParts) > 1) {
                $last_name = array_pop($nameParts);
                $first_name = implode(' ', $nameParts);
            }
        }
        $email      = trim((string) $request->input('email', ''));
        $rawPhone   = trim((string) $request->input('phone_number', ''));
        $message    = trim((string) $request->input('message', ''));
        $location   = trim((string) $request->input('location', ''));

        $uploadedFilePaths = [];
        $uploadedFileUrls = [];
        if ($request->hasFile('portfolio_files')) {
            foreach ($request->file('portfolio_files') as $file) {
                if ($file && $file->isValid()) {
                    $stored = $file->store('contacts/portfolios', 'public');
                    $uploadedFilePaths[] = storage_path('app/public/' . $stored);
                    $uploadedFileUrls[] = asset('storage/' . $stored);
                }
            }
        }

        $detailLines = [];
        $companyOrBusiness = '';
        if ($formType === 'partner') {
            $companyOrBusiness = trim((string) $request->input('business_name', ''));
            $detailLines[] = 'Form Type: Business / Partner Registration';
            $detailLines[] = 'Business Name: ' . $companyOrBusiness;
            if ($location) $detailLines[] = 'Business Location: ' . $location;
            if ($request->filled('company_website')) $detailLines[] = 'Company Website: ' . trim($request->input('company_website'));
            $detailLines[] = 'Nature of Business: ' . trim((string) $request->input('nature_of_business'));
            if ($request->filled('years_in_business')) $detailLines[] = 'Years in Business: ' . trim($request->input('years_in_business'));
            $detailLines[] = 'Serviceable Locations: ' . trim((string) $request->input('serviceable_locations'));
            $detailLines[] = 'About Business: ' . $message;
            if (!empty($uploadedFileUrls)) {
                $detailLines[] = 'Portfolio Files: ' . implode(', ', $uploadedFileUrls);
            }
        } elseif ($formType === 'enquiry') {
            $companyOrBusiness = trim((string) $request->input('company_name', ''));
            $detailLines[] = 'Form Type: Project Enquiry';
            if ($companyOrBusiness) $detailLines[] = 'Company / Brand: ' . $companyOrBusiness;
            if ($location) $detailLines[] = 'Project Location: ' . $location;
            if ($request->filled('budget')) $detailLines[] = 'Estimated Budget (INR): ' . trim($request->input('budget'));
            $detailLines[] = 'Requirements: ' . $message;
        } else {
            if ($message) $detailLines[] = $message;
            if ($location) $detailLines[] = 'Location: ' . $location;
        }

        $fullMessage = implode("\n", $detailLines);

        $contact = Contact::create([
            'first_name'   => $first_name,
            'last_name'    => $last_name ?: null,
            'email'        => $email ?: null,
            'phone_number' => $rawPhone,
            'location'     => $location ?: null,
            'message'      => $fullMessage,
        ]);

        $phoneDigits = preg_replace('/\D+/', '', $rawPhone);
        $cleanPhone = preg_replace('/[\s\-()]+/', '', $rawPhone);
        if (strlen($phoneDigits) === 10) {
            $mondayPhone = [
                'phone' => '+91' . $phoneDigits,
                'countryShortName' => 'IN',
            ];
        } elseif (str_starts_with($cleanPhone, '+')) {
            $mondayPhone = $cleanPhone;
        } else {
            $mondayPhone = $phoneDigits;
        }
        $phone = $rawPhone;

        $itemName = trim($first_name . ($last_name ? ' ' . $last_name : ''));
        if (empty($itemName)) {
            $itemName = 'New Lead - ' . ($phone ?: 'Website Inquiry');
        }

        $apiToken = 'eyJhbGciOiJIUzI1NiJ9.eyJ0aWQiOjczNTYxODA4MSwiYWFpIjoxMSwidWlkIjo3ODE2NDU5OCwiaWFkIjoiMjAyNi0xMi0yM1QwNDo0NzoyNy40MzJaIiwicGVyIjoibWU6d3JpdGUiLCJhY3RpZCI6MzAzMTc0NjksInJnbiI6ImFwc2UyIn0.aJqfDwQJG82XO9gAqkcdjZvtPF2mcOKpjznV1RzXH88';

        $companyWebsite       = trim((string) $request->input('company_website', ''));
        $natureOfBusiness     = trim((string) $request->input('nature_of_business', ''));
        $yearsInBusiness      = trim((string) $request->input('years_in_business', ''));
        $serviceableLocations = trim((string) $request->input('serviceable_locations', ''));
        $budget               = trim((string) $request->input('budget', ''));

        $columnValues = [
            "date_mm0r5x7b"      => ["date" => now()->format('Y-m-d')],
            "text_mm0rryke"      => $first_name,
            "text_mm0rwxvf"      => $last_name,
            "phone_mm0ry4vs"     => $mondayPhone,
            "long_text_mm0r8jx2" => ["text" => $message ?: $fullMessage],
        ];

        if (!empty($email)) {
            $columnValues["email_mm0rwtqa"] = ["email" => $email, "text" => $email];
        }
        if (!empty($companyOrBusiness)) {
            $columnValues["text_mmahvh14"] = $companyOrBusiness;
        }
        if (!empty($location)) {
            $columnValues["text_mmahq2s5"] = $location;
        }
        if (!empty($budget)) {
            $columnValues["text_mmah9qae"] = $budget;
        }
        if (!empty($companyWebsite)) {
            $columnValues["text_mmahaea2"] = $companyWebsite;
        }
        if (!empty($natureOfBusiness)) {
            $columnValues["text_mmahzxrn"] = $natureOfBusiness;
        }
        if (!empty($yearsInBusiness)) {
            $columnValues["text_mmahdg1s"] = $yearsInBusiness;
        }
        if (!empty($serviceableLocations)) {
            $columnValues["text_mmahvx7q"] = $serviceableLocations;
        }

        $boardId = '5026737339';
        $groupId = match ($formType) {
            'partner' => 'group_mmahwr8x', // Business
            default   => 'topics',         // Inbound Leads (Project Enquiry & general)
        };

        $mutation = 'mutation ($boardId: ID!, $groupId: String!, $itemName: String!, $columnValues: JSON!) {
            create_item (
                board_id: $boardId,
                group_id: $groupId,
                item_name: $itemName,
                column_values: $columnValues
            ) {
                id
            }
        }';

        $postData = json_encode([
            'query' => $mutation,
            'variables' => [
                'boardId'      => (string) $boardId,
                'groupId'      => (string) $groupId,
                'itemName'     => (string) $itemName,
                'columnValues' => json_encode($columnValues, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ]
        ]);

        $ch = curl_init('https://api.monday.com/v2');

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'API-Version: 2024-10',
            'Authorization: ' . $apiToken
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);

        $response = curl_exec($ch);
        $mondayItemId = null;
        $mondaySyncStatus = 'failed';

        if (curl_errno($ch)) {
            Log::error('Curl Error: ' . curl_error($ch));
        } else {
            $result = json_decode($response, true);
            if (isset($result['errors'])) {
                Log::error('Monday Error: ' . print_r($result['errors'], true));
            } elseif (!empty($result['data']['create_item']['id'])) {
                $mondayItemId = (string) $result['data']['create_item']['id'];
                $mondaySyncStatus = 'synced';
            }
        }

        curl_close($ch);

        if ($mondayItemId && !empty($uploadedFilePaths)) {
            foreach ($uploadedFilePaths as $filePath) {
                if (file_exists($filePath)) {
                    $fileQuery = 'mutation ($file: File!) { add_file_to_column (item_id: ' . $mondayItemId . ', column_id: "file_mmahy7tx", file: $file) { id } }';
                    $fch = curl_init('https://api.monday.com/v2/file');
                    curl_setopt($fch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($fch, CURLOPT_POST, true);
                    curl_setopt($fch, CURLOPT_HTTPHEADER, [
                        'API-Version: 2024-10',
                        'Authorization: ' . $apiToken,
                    ]);
                    curl_setopt($fch, CURLOPT_POSTFIELDS, [
                        'query' => $fileQuery,
                        'map'   => json_encode(['image' => 'variables.file']),
                        'image' => new \CURLFile($filePath, mime_content_type($filePath) ?: 'application/octet-stream', basename($filePath)),
                    ]);
                    $fResp = curl_exec($fch);
                    if (curl_errno($fch)) {
                        Log::error('Monday Portfolio Upload Curl Error: ' . curl_error($fch));
                    } else {
                        $fDecoded = json_decode($fResp, true);
                        if (isset($fDecoded['errors'])) {
                            Log::error('Monday Portfolio Upload Error: ' . print_r($fDecoded['errors'], true));
                        }
                    }
                    curl_close($fch);
                }
            }
        }

        $contact->update([
            'monday_item_id' => $mondayItemId,
            'monday_sync_status' => $mondaySyncStatus,
        ]);

        try {
            \App\Services\LeadCsvService::append([
                'lead_type' => $formType === 'partner' ? 'Partner' : 'Contact',
                'name' => $itemName,
                'email' => $email,
                'phone' => $phone,
                'position' => $companyOrBusiness ?: 'Contact Inquiry',
                'experience' => $formType === 'partner' ? trim((string) $request->input('years_in_business', '')) : trim((string) $request->input('budget', '')),
                'nationality' => $location,
                'message' => $fullMessage,
                'page_url' => $request->headers->get('referer', url('/contact-us')),
                'monday_status' => $mondaySyncStatus === 'synced' ? 'Synced' : 'Not Synced',
                'monday_item_id' => $mondayItemId ?: '',
                'submitted_at' => $contact->created_at?->format('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            Log::warning('Contact CSV append error: ' . $e->getMessage());
        }

        try {
            $notifyTo = config('mail.from.address');
            if (!empty($notifyTo)) {
                $subjectPrefix = $formType === 'partner' ? 'New Business / Partner Registration' : 'New Website Lead';
                $mailBody = "{$subjectPrefix}\n"
                    . "Name: {$itemName}\n"
                    . "Phone: {$phone}\n"
                    . "Email: " . ($email ?: 'N/A') . "\n"
                    . "Location: " . ($location ?: 'N/A') . "\n"
                    . "Details:\n{$fullMessage}\n"
                    . "Monday Item ID: " . ($mondayItemId ?: 'N/A');

                \Illuminate\Support\Facades\Mail::raw($mailBody, function ($mail) use ($notifyTo, $itemName, $email, $subjectPrefix, $uploadedFilePaths) {
                    $mail->to($notifyTo)
                        ->cc(['leads@brandstory.in', 'bala@brandstory.in', 'supriyo@brandstory.in'])
                        ->subject("{$subjectPrefix}: {$itemName}");
                    if (!empty($email)) {
                        $mail->replyTo($email, $itemName);
                    }
                    foreach ($uploadedFilePaths as $filePath) {
                        if (file_exists($filePath)) {
                            $mail->attach($filePath);
                        }
                    }
                });
            }
        } catch (\Throwable $e) {
            Log::warning('Contact email notification error: ' . $e->getMessage());
        }

        $successMessage = $formType === 'partner'
            ? 'Thank you! Your business registration has been submitted successfully.'
            : 'Thank you! Your enquiry has been submitted successfully.';

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $successMessage]);
        }

        return redirect()->back()
            ->with('success', $successMessage);
    }


    public function blogs(Request $request)
    {
        // Fetch the search query
        $searchQuery = $request->query('search');

        if ($searchQuery) {
            // Search blogs by title or content
            $allBlogs = Blog::where('title', 'like', '%' . $searchQuery . '%')
                ->orWhere('content', 'like', '%' . $searchQuery . '%')
                ->orderBy('id', 'desc')
                ->paginate(15);

            $categories = BlogCategory::with('subCategories')->get();

            // Pass search query to the view for display in the search bar
            return view('frontend.blogs.index', compact('categories', 'allBlogs', 'searchQuery'));
        }

        // Fetch the latest 3 blogs for the banner/featured section
        $latestBlogs = Blog::orderBy('id', 'desc')->take(3)->get();
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        // Exclude the latest 3 blogs from the main list of all blogs
        $allBlogs = Blog::whereNotIn('id', $latestBlogs->pluck('id'))->orderBy('id', 'desc')->paginate(15);

        // Fetch categories with their subcategories
        $categories = BlogCategory::with('subCategories')->get();

        // You can set the banner here (e.g., static content or dynamic query)
        $banner = "Your Banner Content";

        // Pass variables to the view
        return view('frontend.blogs.index', compact('categories', 'allBlogs', 'latestBlogs', 'banner', 'seo'));
    }


    public function blogsVariation(Request $request, $slug)
    {
        // Check if the slug matches a blog category
        $currentRoute = request()->path();;
        $seo = SEO::where('page_url', $currentRoute)->first();


        $category = BlogCategory::where('slug', $slug)->first();

        // Check if it's a blog post slug
        $blog = Blog::join('blog_sub_categories', 'blog_sub_categories.id', '=', 'blogs.blog_sub_category_id')
            ->join('blog_categories', 'blog_categories.id', '=', 'blog_sub_categories.blog_category_id')
            ->select('blogs.*', 'blog_categories.name as category_name', 'blog_sub_categories.name as sub_category_name')
            ->where('blogs.slug', $slug)
            ->first();

        if ($blog) {
            $blogSeoData = [];

            if ($seo && !empty($seo->script)) {
                preg_match('/<title>(.*?)<\/title>/', $seo->script, $titleMatch);
                preg_match('/<meta name="description" content="(.*?)"/', $seo->script, $descriptionMatch);
                preg_match('/<style>.*?<\/style>/is', $seo->script, $styleMatch);

                $blogSeoData = [
                    'title' => $titleMatch[1] ?? null,
                    'meta_description' => $descriptionMatch[1] ?? null,
                    'canonical_url' => isset($seo->page_url) ? url($seo->page_url) : null,
                    'image' => $blog->image ?? null,
                    'style' => $styleMatch[0] ?? null,
                ];
            }

            // Fetch related blogs from the same subcategory, excluding the current blog
            $relatedBlogs = Blog::where('blog_sub_category_id', $blog->blog_sub_category_id)
                ->where('id', '!=', $blog->id)
                ->orderBy('id', 'desc')
                ->take(3)
                ->get();

            // If there are fewer than 3 related blogs, fetch other latest blogs to make it 3
            if ($relatedBlogs->count() < 3) {
                $additionalBlogs = Blog::where('id', '!=', $blog->id)
                    ->whereNotIn('id', $relatedBlogs->pluck('id'))
                    ->orderBy('id', 'desc')
                    ->take(3 - $relatedBlogs->count())
                    ->get();
                $relatedBlogs = $relatedBlogs->merge($additionalBlogs);
            }

            return view('frontend.blogs.details', compact('blog', 'blogSeoData', 'relatedBlogs'));
        }


        // If a search query exists
        if ($request->has('search') && !empty($request->input('search'))) {
            $searchTerm = $request->input('search');
            $allBlogs = Blog::where('title', 'LIKE', '%' . $searchTerm . '%')
                ->orWhere('content', 'LIKE', '%' . $searchTerm . '%')
                ->orderBy('id', 'desc')
                ->paginate(15);
        } elseif (!$category) {
            $subcategory = BlogSubCategory::where('slug', $slug)->first();
            if (!$subcategory) {
                abort(404, 'Category or Subcategory not found');
            }

            $allBlogs = Blog::where('blog_sub_category_id', $subcategory->id)->orderBy('id', 'desc')->paginate(15);
            $categories = BlogCategory::with('subCategories')->get();
            $category = $subcategory;

            return view('frontend.blogs.index', compact('allBlogs', 'categories', 'category', 'seo'));
        } else {
            $subCategoryIds = BlogSubCategory::where('blog_category_id', $category->id)->pluck('id');
            $allBlogs = Blog::whereIn('blog_sub_category_id', $subCategoryIds)->orderBy('id', 'desc')->paginate(15);
        }

        $categories = BlogCategory::with('subCategories')->get();

        return view('frontend.blogs.index', compact('allBlogs', 'categories', 'category', 'seo'));
    }

    public function privacyPolicy()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.privacy-policy', compact('seo'));
    }
    public function termsAndConditions()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.terms-and-conditions', compact('seo'));
    }

    public function bala_kumaranan()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.author-bala-kumaran', compact('seo'));
    }


    public function coustomInquiryStore(Request $request)
    {
        $validatedData = $request->validate([
            'type'   => 'required|string',
            'title'  => 'required|string',
            'height' => 'required|integer',
            'width'  => 'required|integer',
            'name'   => 'required|string',
            'email'  => 'required|email',
            'phone'  => 'required|string',
            'image'  => $request->type === 'upload' ? 'required|image' : 'nullable',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('inquiries', 'public');
            $validatedData['image'] = $imagePath;
        }

        $fullName = trim((string) $validatedData['name']);
        $firstName = $fullName;
        $lastName = '';
        $nameParts = preg_split('/\s+/', $fullName);
        if (is_array($nameParts) && count($nameParts) > 1) {
            $lastName = array_pop($nameParts);
            $firstName = implode(' ', $nameParts);
        }

        $rawPhone = trim((string) $validatedData['phone']);
        $phoneDigits = preg_replace('/\D+/', '', $rawPhone);
        $cleanPhone = preg_replace('/[\s\-()]+/', '', $rawPhone);
        if (strlen($phoneDigits) === 10) {
            $mondayPhone = [
                'phone' => '+91' . $phoneDigits,
                'countryShortName' => 'IN',
            ];
        } elseif (str_starts_with($cleanPhone, '+')) {
            $mondayPhone = $cleanPhone;
        } else {
            $mondayPhone = $phoneDigits;
        }

        $messageLines = [
            'Form Type: Custom Signage Inquiry',
            'Type: ' . $validatedData['type'],
            'Title: ' . $validatedData['title'],
            'Size (H x W): ' . $validatedData['height'] . ' x ' . $validatedData['width'],
        ];
        if (!empty($validatedData['image'])) {
            $messageLines[] = 'Uploaded Image: ' . asset('storage/' . $validatedData['image']);
        }
        $mondayMessage = implode("\n", $messageLines);

        $contact = Contact::create([
            'first_name'   => $firstName,
            'last_name'    => $lastName ?: null,
            'email'        => $validatedData['email'],
            'phone_number' => $rawPhone,
            'location'     => null,
            'message'      => $mondayMessage,
        ]);

        $mondayItemId = null;
        $mondaySyncStatus = 'failed';
        try {
            $apiToken = 'eyJhbGciOiJIUzI1NiJ9.eyJ0aWQiOjczNTYxODA4MSwiYWFpIjoxMSwidWlkIjo3ODE2NDU5OCwiaWFkIjoiMjAyNi0xMi0yM1QwNDo0NzoyNy40MzJaIiwicGVyIjoibWU6d3JpdGUiLCJhY3RpZCI6MzAzMTc0NjksInJnbiI6ImFwc2UyIn0.aJqfDwQJG82XO9gAqkcdjZvtPF2mcOKpjznV1RzXH88';
            $columnValues = [
                'date_mm0r5x7b'      => ['date' => now()->format('Y-m-d')],
                'text_mm0rryke'      => $firstName,
                'text_mm0rwxvf'      => $lastName,
                'email_mm0rwtqa'     => ['email' => $validatedData['email'], 'text' => $validatedData['email']],
                'phone_mm0ry4vs'     => $mondayPhone,
                'long_text_mm0r8jx2' => ['text' => $mondayMessage],
            ];

            $mutation = 'mutation ($boardId: ID!, $groupId: String!, $itemName: String!, $columnValues: JSON!) {
                create_item (
                    board_id: $boardId,
                    group_id: $groupId,
                    item_name: $itemName,
                    column_values: $columnValues
                ) {
                    id
                }
            }';

            $postData = json_encode([
                'query' => $mutation,
                'variables' => [
                    'boardId'      => '5026737339',
                    'groupId'      => 'topics', // Inbound Leads
                    'itemName'     => $fullName,
                    'columnValues' => json_encode($columnValues, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
                ],
            ]);

            $ch = curl_init('https://api.monday.com/v2');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json',
                'API-Version: 2024-10',
                'Authorization: ' . $apiToken,
            ]);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
            $response = curl_exec($ch);

            if (curl_errno($ch)) {
                Log::error('Monday Custom Inquiry Curl Error: ' . curl_error($ch));
            } else {
                $result = json_decode($response, true);
                if (isset($result['errors'])) {
                    Log::error('Monday Custom Inquiry Error: ' . print_r($result['errors'], true));
                } elseif (!empty($result['data']['create_item']['id'])) {
                    $mondayItemId = (string) $result['data']['create_item']['id'];
                    $mondaySyncStatus = 'synced';
                }
            }
            curl_close($ch);
        } catch (\Throwable $e) {
            Log::error('Monday Custom Inquiry Exception: ' . $e->getMessage());
        }

        $contact->update([
            'monday_item_id'     => $mondayItemId,
            'monday_sync_status' => $mondaySyncStatus,
        ]);

        try {
            \App\Services\LeadCsvService::append([
                'lead_type'      => 'Contact',
                'name'           => $fullName,
                'email'          => $validatedData['email'],
                'phone'          => $rawPhone,
                'position'       => 'Custom Signage Inquiry (' . $validatedData['title'] . ')',
                'experience'     => $validatedData['height'] . ' x ' . $validatedData['width'],
                'nationality'    => '',
                'message'        => $mondayMessage,
                'page_url'       => $request->headers->get('referer', url('/')),
                'monday_status'  => $mondaySyncStatus === 'synced' ? 'Synced' : 'Not Synced',
                'monday_item_id' => $mondayItemId ?: '',
                'submitted_at'   => $contact->created_at?->format('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            Log::warning('Custom inquiry CSV append error: ' . $e->getMessage());
        }

        try {
            $notifyTo = config('mail.from.address');
            if (!empty($notifyTo)) {
                $mailBody = "New Custom Inquiry\n"
                    . "Type: {$validatedData['type']}\n"
                    . "Title: {$validatedData['title']}\n"
                    . "Size (H x W): {$validatedData['height']} x {$validatedData['width']}\n"
                    . "Name: {$validatedData['name']}\n"
                    . "Email: {$validatedData['email']}\n"
                    . "Phone: {$validatedData['phone']}\n"
                    . "Monday Item ID: " . ($mondayItemId ?: 'N/A');

                \Illuminate\Support\Facades\Mail::raw($mailBody, function ($mail) use ($notifyTo, $validatedData) {
                    $mail->to($notifyTo)
                        ->cc(['leads@brandstory.in', 'bala@brandstory.in', 'supriyo@brandstory.in'])
                        ->replyTo($validatedData['email'], $validatedData['name'])
                        ->subject("New Custom Inquiry: {$validatedData['name']}");
                    if (!empty($validatedData['image'])) {
                        $imgFullPath = storage_path('app/public/' . $validatedData['image']);
                        if (file_exists($imgFullPath)) {
                            $mail->attach($imgFullPath);
                        }
                    }
                });
            }
        } catch (\Throwable $e) {
            Log::warning('Custom inquiry email notification error: ' . $e->getMessage());
        }

        return response()->json(['message' => 'Inquiry saved successfully!']);
    }



    public function acrylic_letters()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.acrylic-letters', compact('seo'));
    }

    public function commercial_display()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.commercial-display', compact('seo'));
    }

    public function touch_screen_kiosk()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.touch-screen-kiosk', compact('seo'));
    }

    public function digital_standee_display()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.digital-standee-display', compact('seo'));
    }

    public function display_video_wall()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.display-video-wall', compact('seo'));
    }

    public function flat_panel_display()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.flat-panel-display', compact('seo'));
    }


    public function lollipop_pylon_signage()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.lollipop-pylon-signage', compact('seo'));
    }
    public function directional_signages()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.directional-signages', compact('seo'));
    }
    public function directional_signages_2()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        $blogs = Blog::orderBy('id', 'desc')->take(3)->get();
        return view('frontend.signages.directional-signages-2', compact('seo', 'blogs'));
    }
    public function safety_signages()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.safety-signages', compact('seo'));
    }





    public function bank_sign_board()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.bank-sign-board', compact('seo'));
    }

    public function hotel_sign_board()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.hotel-sign-board', compact('seo'));
    }

    public function real_estate_signage()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.real-estate-signage', compact('seo'));
    }

    public function queue_manager()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.queue-manager', compact('seo'));
    }

    public function wall_graphics()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.wall-graphics', compact('seo'));
    }

    public function wall_decals()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.wall-decals', compact('seo'));
    }

    public function wall_stickers()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.wall-stickers', compact('seo'));
    }

    public function wall_murals()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.wall-murals', compact('seo'));
    }

    public function indoor_graphics()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.indoor-graphics', compact('seo'));
    }

    public function outdoor_graphics()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.outdoor-graphics', compact('seo'));
    }

    public function hoarding_boards()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.hoarding-boards', compact('seo'));
    }

    public function banner_printing()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        return view('frontend.signages.banner-printing', compact('seo'));
    }
}
