<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\frontend\frontendController;
use App\Http\Controllers\frontend\CareerFrontendController;
// Route::get('/', function () {
//     return view('frontend.index');
// });
Route::get('/', [frontendController::class, 'index'])->name('index');
Route::get('/arcylic-signages', [frontendController::class, 'arcylic_signages'])->name('arcylic_signages');
Route::get('/metal-signages', [frontendController::class, 'metal_signages'])->name('metal_signages');
Route::get('/digital-signages', [frontendController::class, 'digital_signages'])->name('digital_signages');
// Route::get('/digital-signages-2', [frontendController::class, 'digital_signages_2'])->name('digital_signages_2');
Route::get('/outdoor-signages', [frontendController::class, 'outdoor_signages'])->name('outdoor_signages');
Route::get('/indoor-signages', [frontendController::class, 'indoor_signages'])->name('indoor_signages');
Route::get('/neon-signages', [frontendController::class, 'neon_signages'])->name('neon_signages');
// Route::get('/neon-signages-2', [frontendController::class, 'neon_signages_2'])->name('neon_signages_2');
Route::get('/led-light-signages', [frontendController::class, 'led_signages'])->name('led_signages');
Route::get('/hospital-signages', [frontendController::class, 'hospital_signages'])->name('hospital_signages');
// Route::get('/hospital-signages-2', [frontendController::class, 'hospital_signages_2'])->name('hospital_signages_2');
Route::get('/restaurant-signages', [frontendController::class, 'restaurant_signages'])->name('restaurant_signages');
Route::get('/construction-safety-signages', [frontendController::class, 'construction_safety_signages'])->name('construction_safety_signages');
Route::get('/office-signages', [frontendController::class, 'office_signages'])->name('office_signages');
Route::get('/fire-safety-signages', [frontendController::class, 'fire_safety_signages'])->name('fire_safety_signages');
Route::get('/door-signages', [frontendController::class, 'door_signages'])->name('door_signages');
Route::get('/house-number-signages', [frontendController::class, 'house_number_signages'])->name('house_number_signages');
Route::get('/nameplate-signages', [frontendController::class, 'nameplate_signages'])->name('nameplate_signages');
Route::get('/restroom-signages', [frontendController::class, 'restroom_signages'])->name('restroom_signages');
Route::get('/restroom-signages-2', [frontendController::class, 'restroom_signages_2'])->name('restroom_signages_2');
Route::get('/prohibitory-signages', [frontendController::class, 'prohibitory_signages'])->name('prohibitory_signages');
Route::get('/office-desk-signages', [frontendController::class, 'office_desk_signages'])->name('office_desk_signages');
Route::get('/floor-signages', [frontendController::class, 'floor_signages'])->name('floor_signages');
Route::get('/modern-room-number-signs', [frontendController::class, 'room_name_plates'])->name('room_name_plates');
Route::get('/digital-signage-for-retail', [frontendController::class, 'digital_signage_for_retail'])->name('digital_signage_for_retail');
Route::get('/restaurant-menu-boards', [frontendController::class, 'restaurant_menu_boards'])->name('restaurant_menu_boards');
Route::get('/led-acrylic-3d-glow-sign-board', [frontendController::class, 'led_acrylic_glow_sign'])->name('led_acrylic_glow_sign');
Route::get('/3d-led-acrylic-letters', [frontendController::class, 'three_d_led_acrylic_letters'])->name('three_d_led_acrylic_letters');
Route::get('/3d-acrylic-letter-non-lit', [frontendController::class, 'three_d_acrylic_letters_nonlit'])->name('three_d_acrylic_letters_nonlit');
Route::get('/3d-acp-letter-acrylic', [frontendController::class, 'three_d_acrylic_letters_acp'])->name('three_d_acrylic_letters_acp');
Route::get('/acrylic-led-letter', [frontendController::class, 'acrylic_led_letter_two_d'])->name('acrylic_led_letter_two_d');
Route::get('/led-aluminum-channel-letters', [frontendController::class, 'aluminum_channel_letters'])->name('aluminum_channel_letters');
Route::get('/2d-stencil-cut-acrylic-led-letters', [frontendController::class, 'stencil_cut_letters'])->name('stencil_cut_letters');
Route::get('/metal-led-letters', [frontendController::class, 'metal_led_letters'])->name('metal_led_letters');
Route::get('/3d-crystal-led-letters', [frontendController::class, 'crystal_led_letters'])->name('crystal_led_letters');
Route::get('/sky-sign-boards', [frontendController::class, 'sky_signs'])->name('sky_signs');
Route::get('/led-dot-matrix-display', [frontendController::class, 'led_dot_matrix'])->name('led_dot_matrix');
Route::get('/flexible-led-display-boards', [frontendController::class, 'flexible_led_display'])->name('flexible_led_display');
Route::get('/sign-board-manufacturers', [frontendController::class, 'sign_board_manufacturers'])->name('sign_board_manufacturers');
//bengalore
Route::get('/acrylic-signage-manufacturer-bangalore', [frontendController::class, 'acrylic_signage_manufacturer_bangalore'])->name('acrylic_signage_manufacturer_bangalore');
Route::get('/steel-signage-manufacturer-bangalore', [frontendController::class, 'steel_signage_manufacturer_bangalore'])->name('steel_signage_manufacturer_bangalore');
Route::get('/digital-signage-company-bangalore', [frontendController::class, 'digital_signage_company_bangalore'])->name('digital_signage_company_bangalore');
Route::get('/neon-sign-board-bangalore', [frontendController::class, 'neon_sign_board_bangalore'])->name('neon_sign_board_bangalore');
Route::get('/signage-in-bangalore', [frontendController::class, 'signage_in_bangalore'])->name('signage_in_bangalore');
Route::get('/led-sign-board-in-bangalore', [frontendController::class, 'led_sign_board_in_bangalore'])->name('led_sign_board_in_bangalore');
Route::get('/hospital-signages-in-bangalore', [frontendController::class, 'hospital_signages_in_bangalore'])->name('hospital_signages_in_bangalore');
Route::get('/safety-signages-in-bangalore', [frontendController::class, 'safety_signages_in_bangalore'])->name('safety_signages_in_bangalore');
Route::get('/name-plate-signages-in-bangalore', [frontendController::class, 'name_plate_signages_in_bangalore'])->name('name_plate_signages_in_bangalore');
Route::get('/restroom-signs-in-bangalore', [frontendController::class, 'restroom_signs_in_bangalore'])->name('restroom_signs_in_bangalore');
Route::get('/office-desk-signs-in-bangalore', [frontendController::class, 'office_desk_signs_in_bangalore'])->name('office_desk_signs_in_bangalore');
Route::get('/name-board-designs-for-shops-bangalore', [frontendController::class, 'shop_name_board_bangalore'])->name('shop_name_board_bangalore');
Route::get('/light-board-design', [frontendController::class, 'led_light_board_design'])->name('led_light_board_design');
Route::get('/name-board-design-for-office-bangalore', [frontendController::class, 'name_board_office_bangalore'])->name('name_board_office_bangalore');
Route::get('/name-board-design-bangalore', [frontendController::class, 'board_design_bangalore'])->name('board_design_bangalore');
Route::get('/sign-board-design-bangalore', [frontendController::class, 'sign_board_design_bangalore'])->name('sign_board_design_bangalore');
Route::get('/doctor-name-board-design', [frontendController::class, 'doctor_name_board_design'])->name('doctor_name_board_design');
Route::get('/acrylic-name-board', [frontendController::class, 'acrylic_name_board'])->name('acrylic_name_board');
Route::get('/company-name-board', [frontendController::class, 'company_name_board'])->name('company_name_board');
Route::get('/house-name-board-design', [frontendController::class, 'house_name_board_design'])->name('house_name_board_design');
Route::get('/led-name-board-for-shop', [frontendController::class, 'led_name_board_for_shop'])->name('led_name_board_for_shop');
//chennai
Route::get('/signage-in-chennai', [frontendController::class, 'signage_company_in_chennai'])->name('signage_company_in_chennai');
Route::get('/acrylic-signages-in-chennai', [frontendController::class, 'acrylic_signages_in_chennai'])->name('acrylic_signages_in_chennai');
Route::get('/metal-and-stainless-steel-sign-boards-in-chennai', [frontendController::class, 'metal_sign_in_chennai'])->name('metal_sign_in_chennai');
Route::get('/leading-digital-signage-in-chennai', [frontendController::class, 'leading_digital_signages_manufacturer_in_chennai'])->name('leading_digital_signages_manufacturer_in_chennai');
Route::get('/custom-neon-sign-boards-in-chennai', [frontendController::class, 'custom_neon_sign_board_in_chennai'])->name('custom_neon_sign_board_in_chennai');
Route::get('/led-display-board-in-chennai', [frontendController::class, 'led_display_board_in_chennai'])->name('led_display_board_in_chennai');
Route::get('/hospital-medical-signages-chennai', [frontendController::class, 'hospital_medical_signages_chennai'])->name('hospital_medical_signages_chennai');
Route::get('/high-quality-safety-signages-in-chennai', [frontendController::class, 'high_quality_safety_signages_in_chennai'])->name('high_quality_safety_signages_in_chennai');
Route::get('/high-quality-restroom-signs-in-chennai', [frontendController::class, 'high_quality_restroom_signs_in_chennai'])->name('high_quality_restroom_signs_in_chennai');
//mumbai
Route::get('/leading-signage-company-in-mumbai', [frontendController::class, 'leading_signage_company_in_mumbai'])->name('leading_signage_company_in_mumbai');
Route::get('/premium-acrylic-sign-boards-in-mumbai', [frontendController::class, 'premium_acrylic_sign_boards_in_mumbai'])->name('premium_acrylic_sign_boards_in_mumbai');
Route::get('/digital-signages-manufacturer-in-mumbai', [frontendController::class, 'digital_signages_manufacturer_in_mumbai'])->name('digital_signages_manufacturer_in_mumbai');
Route::get('/led-display-board-in-mumbai', [frontendController::class, 'led_display_board_in_mumbai'])->name('led_display_board_in_mumbai');
Route::get('/hospital-and-medical-signages-in-mumbai', [frontendController::class, 'hospital_and_medical_signages_in_mumbai'])->name('hospital_and_medical_signages_in_mumbai');
Route::get('/construction-fire-safety-signages-in-mumbai', [frontendController::class, 'construction_fire_safety_signages_in_mumbai'])->name('construction_fire_safety_signages_in_mumbai');
Route::get('/name-plate-signs-manufacturer-mumbai', [frontendController::class, 'name_plate_signs_manufacturer_mumbai'])->name('name_plate_signs_manufacturer_mumbai');
Route::get('/office-signages-in-mumbai', [frontendController::class, 'office_signages_in_mumbai'])->name('office_signages_in_mumbai');
Route::get('/stainless-steel-sign-board-manufacturer-mumbai', [frontendController::class, 'stainless_steel_sign_board_manufacturer_mumbai'])->name('stainless_steel_sign_board_manufacturer_mumbai');
Route::get('/neon-sign-board-in-mumbai', [frontendController::class, 'neon_sign_board_in_mumbai'])->name('neon_sign_board_in_mumbai');
Route::get('/restroom-signs-in-mumbai', [frontendController::class, 'restroom_signs_in_mumbai'])->name('restroom_signs_in_mumbai');

//hyderabad
Route::get('/leading-signage-company-in-hyderabad', [frontendController::class, 'leading_signage_company_in_hyderabad'])->name('leading_signage_company_in_hyderabad');
Route::get('/premium-acrylic-sign-boards-in-hyderabad', [frontendController::class, 'premium_acrylic_sign_boards_in_hyderabad'])->name('premium_acrylic_sign_boards_in_hyderabad');
Route::get('/digital-signages-manufacturer-in-hyderabad', [frontendController::class, 'digital_signages_manufacturer_in_hyderabad'])->name('digital_signages_manufacturer_in_hyderabad');
Route::get('/led-display-board-in-hyderabad', [frontendController::class, 'led_display_board_in_hyderabad'])->name('led_display_board_in_hyderabad');
Route::get('/hospital-and-medical-signages-in-hyderabad', [frontendController::class, 'hospital_and_medical_signages_in_hyderabad'])->name('hospital_and_medical_signages_in_hyderabad');
Route::get('/construction-fire-safety-signages-in-hyderabad', [frontendController::class, 'construction_fire_safety_signages_in_hyderabad'])->name('construction_fire_safety_signages_in_hyderabad');
Route::get('/name-plate-signs-manufacturer-hyderabad', [frontendController::class, 'name_plate_signs_manufacturer_hyderabad'])->name('name_plate_signs_manufacturer_hyderabad');
Route::get('/office-signages-in-hyderabad', [frontendController::class, 'office_signages_in_hyderabad'])->name('office_signages_in_hyderabad');
Route::get('/stainless-steel-sign-board-manufacturer-hyderabad', [frontendController::class, 'stainless_steel_sign_board_manufacturer_hyderabad'])->name('stainless_steel_sign_board_manufacturer_hyderabad');
Route::get('/neon-sign-board-in-hyderabad', [frontendController::class, 'neon_sign_board_in_hyderabad'])->name('neon_sign_board_in_hyderabad');
Route::get('/restroom-signs-in-hyderabad', [frontendController::class, 'restroom_signs_in_hyderabad'])->name('restroom_signs_in_hyderabad');

Route::get('/case-studies', [frontendController::class, 'case_study'])->name('case_study');
Route::get('/case-studies/titan-showroom-sign-board', [frontendController::class, 'titan_case_study'])->name('titan_case_study');
Route::get('/case-studies/fortis-hospital-sign-board', [frontendController::class, 'fortis_hospital_case_study'])->name('fortis_hospital_case_study');
Route::get('/case-studies/tanishq-sign-board', [frontendController::class, 'tanishq_case_study'])->name('tanishq_case_study');
Route::get('/case-studies/prestidge-group-sign-board', [frontendController::class, 'prestidge_group_case_study'])->name('prestidge_group_case_study');
Route::get('/case-studies/medplus-pharmacy-sign-board', [frontendController::class, 'medplus_pharmacy_case_study'])->name('medplus_pharmacy_case_study');
Route::get('/case-studies/cafe-mocha-sign-board', [frontendController::class, 'cafe_mocha_case_study'])->name('cafe_mocha_case_study');

//others
Route::get('/blogs', [frontendController::class, 'blogs'])->name('blogs');
Route::get('/blogs/{slug?}', [frontendController::class, 'blogsVariation'])->name('blogsVaritaion');
Route::get('/privacy-policy', [frontendController::class, 'privacyPolicy'])->name('privacyPolicy');
Route::get('/terms-and-conditions', [frontendController::class, 'termsAndConditions'])->name('termsAndConditions');
Route::get('/author-manoj-kaliyannan', [frontendController::class, 'bala_kumaranan'])->name('bala_kumaranan');
Route::get('/about-us', [frontendController::class, 'about_us'])->name('about_us');
Route::get('/contact-us', [frontendController::class, 'contact_us'])->name('contact_us');
Route::get('/faq', [frontendController::class, 'faq'])->name('faq');
Route::get('/reviews', [frontendController::class, 'testimonials'])->name('testimonials');
Route::post('/contact-us', [frontendController::class, 'store'])->name('contact.store')->middleware('throttle:10,1');
Route::get('sitemap.xml', [frontendController::class, 'sitemap'])->name('sitemap');
Route::post('/custom-inquiry', [frontendController::class, 'coustomInquiryStore'])->name('custom-inquiry.store')->middleware('throttle:10,1');
Route::get('/captcha/refresh', function () {
    return response()->json(['captcha' => captcha_img()]);
})->name('captcha.refresh');

Route::get('/acrylic-letters', [frontendController::class, 'acrylic_letters'])->name('acrylic_letters');

Route::get('/commercial-display', [frontendController::class, 'commercial_display'])->name('commercial_display');
Route::get('/bank-sign-board', [frontendController::class, 'bank_sign_board'])->name('bank_sign_board');
Route::get('/hotel-sign-board', [frontendController::class, 'hotel_sign_board'])->name('hotel_sign_board');
Route::get('/real-estate-signage', [frontendController::class, 'real_estate_signage'])->name('real_estate_signage');
Route::get('/touch-screen-kiosk', [frontendController::class, 'touch_screen_kiosk'])->name('touch_screen_kiosk');
Route::get('/digital-standee-display', [frontendController::class, 'digital_standee_display'])->name('digital_standee_display');
Route::get('/display-video-wall', [frontendController::class, 'display_video_wall'])->name('display_video_wall');
Route::get('/flat-panel-display', [frontendController::class, 'flat_panel_display'])->name('flat_panel_display');

Route::get('/lollipop-pylon-signage', [frontendController::class, 'lollipop_pylon_signage'])->name('lollipop_pylon_signage');
Route::get('/directional-signages', [frontendController::class, 'directional_signages'])->name('directional_signages');
Route::get('/directional-signages-2', [frontendController::class, 'directional_signages_2'])->name('directional_signages_2');
Route::get('/safety-signages', [frontendController::class, 'safety_signages'])->name('safety_signages');




Route::get('/queue-manager', [frontendController::class, 'queue_manager'])->name('queue_manager');
Route::get('/wall-graphics', [frontendController::class, 'wall_graphics'])->name('wall_graphics');
Route::get('/indoor-graphics', [frontendController::class, 'indoor_graphics'])->name('indoor_graphics');
Route::get('/outdoor-graphics', [frontendController::class, 'outdoor_graphics'])->name('outdoor_graphics');
Route::get('/hoarding-boards', [frontendController::class, 'hoarding_boards'])->name('hoarding_boards');
Route::get('/banner-printing', [frontendController::class, 'banner_printing'])->name('banner_printing');
Route::get('/wall-decals', [frontendController::class, 'wall_decals'])->name('wall_decals');
Route::get('/wall-stickers', [frontendController::class, 'wall_stickers'])->name('wall_stickers');
Route::get('/wall-murals', [frontendController::class, 'wall_murals'])->name('wall_murals');

Route::get('/our-clients', [frontendController::class, 'our_clients'])->name('our_clients');
Route::get('/careers', [CareerFrontendController::class, 'index'])->name('careers');
Route::post('/careers/apply', [CareerFrontendController::class, 'submit'])->name('careers.apply')->middleware('throttle:10,1');
Route::get('/careers/{slug}', [CareerFrontendController::class, 'show'])->name('careers.show');
Route::get('/products', [frontendController::class, 'products'])->name('products');
Auth::routes();
Route::get('/services', [frontendController::class, 'services'])->name('services');
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

require __DIR__ . '/admin.php';

Route::get('/{slug}', [frontendController::class, 'customPage'])->name('custom_page.show')->where('slug', '.*');
