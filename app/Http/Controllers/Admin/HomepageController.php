<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\HomepageSection;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomepageController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | FRONTEND HOMEPAGE
    |--------------------------------------------------------------------------
    */

    public function home()
    {
        /*
        |--------------------------------------------------------------------------
        | HOMEPAGE SECTIONS
        |--------------------------------------------------------------------------
        */

        $homepageSections = HomepageSection::query()
            ->ordered()
            ->get()
            ->keyBy('section_key');


        /*
        |--------------------------------------------------------------------------
        | HERO BANNERS
        |--------------------------------------------------------------------------
        |
        | Hanya banner dengan:
        | - type = hero
        | - status = aktif
        |
        */

        $heroBanners = Banner::query()
    ->active()
    ->ofType('hero')
    ->where('target_page', 'home')
    ->ordered()
    ->get();


        /*
        |--------------------------------------------------------------------------
        | PROMO / HOME BANNERS
        |--------------------------------------------------------------------------
        |
        | Hanya banner dengan:
        | - type = promo
        | - status = aktif
        |
        */

        $promoBanners = Banner::query()
    ->active()
    ->ofType('promo')
    ->where('target_page', 'home')
    ->ordered()
    ->get();


        /*
        |--------------------------------------------------------------------------
        | NEW ARRIVALS
        |--------------------------------------------------------------------------
        |
        | Produk aktif yang ditandai sebagai produk baru oleh Admin.
        |
        */

        $newArrivalProducts = Product::query()
            ->active()
            ->where('is_new', true)
            ->latest('id')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | RECOMMENDED PRODUCTS
        |--------------------------------------------------------------------------
        |
        | Database products saat ini tidak memiliki kolom "featured".
        |
        | Karena itu Recommended sementara mengambil produk aktif
        | terbaru berdasarkan ID.
        |
        */

        
   $recommendedProducts = Product::query()
    ->active()
    ->latest('id')
    ->get();


        /*
        |--------------------------------------------------------------------------
        | FRONTEND
        |--------------------------------------------------------------------------
        */

        return view('home', [
            'homepageSections' => $homepageSections,
            'heroBanners' => $heroBanners,
            'promoBanners' => $promoBanners,
            'newArrivalProducts' => $newArrivalProducts,
            'recommendedProducts' => $recommendedProducts,
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | ADMIN HOMEPAGE
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | AMBIL SECTION HOMEPAGE
        |--------------------------------------------------------------------------
        */

        $sections = HomepageSection::query()
            ->ordered()
            ->get()
            ->keyBy('section_key');


        /*
        |--------------------------------------------------------------------------
        | DEFAULT SECTION
        |--------------------------------------------------------------------------
        */

        $defaultSections = [

            'top_video' => [
                'title' => 'Top Video Banner',
                'subtitle' => 'Video paling atas pada homepage',
                'sort_order' => 1,
            ],

            'hero' => [
                'title' => 'Hero Banner',
                'subtitle' => 'Banner utama homepage',
                'sort_order' => 2,
            ],

            'new_arrivals' => [
                'title' => 'New Arrivals',
                'subtitle' => 'Produk terbaru',
                'sort_order' => 3,
            ],

            'home_banner' => [
                'title' => 'Home Banner',
                'subtitle' => 'Banner bagian tengah homepage',
                'sort_order' => 4,
            ],

            'recommended' => [
                'title' => 'Recommended Products',
                'subtitle' => 'Produk rekomendasi',
                'sort_order' => 5,
            ],

            'membership' => [
                'title' => 'Membership',
                'subtitle' => 'Section membership IBEX',
                'sort_order' => 6,
            ],

            'member_popup' => [
                'title' => 'Member Popup',
                'subtitle' => 'Popup untuk guest',
                'sort_order' => 7,
            ],

            /*
            |--------------------------------------------------------------------------
            | AUTH LOGIN
            |--------------------------------------------------------------------------
            */

            'auth_login' => [
                'title' => 'Login Page',
                'subtitle' => 'Pengaturan gambar halaman login',
                'sort_order' => 8,
            ],

            /*
            |--------------------------------------------------------------------------
            | AUTH REGISTER
            |--------------------------------------------------------------------------
            */

            'auth_register' => [
                'title' => 'Register Page',
                'subtitle' => 'Pengaturan gambar halaman register',
                'sort_order' => 9,
            ],

            'new_collection_page' => [
                'title' => 'New Collection',
                'subtitle' => 'Temukan koleksi terbaru IBEX Rainwear.',
                'sort_order' => 10,
            ],

            'bestseller_page' => [
                'title' => 'Bestseller',
                'subtitle' => 'Temukan produk terlaris pilihan pelanggan IBEX Rainwear.',
                'sort_order' => 11,
            ],

        ];


        /*
        |--------------------------------------------------------------------------
        | BUAT SECTION YANG BELUM ADA
        |--------------------------------------------------------------------------
        */

        foreach ($defaultSections as $key => $default) {

            if (! isset($sections[$key])) {

                HomepageSection::create([
                    'section_key' => $key,
                    'title' => $default['title'],
                    'subtitle' => $default['subtitle'],
                    'is_active' => true,
                    'sort_order' => $default['sort_order'],
                    'settings' => [],
                ]);
            }
        }


        /*
        |--------------------------------------------------------------------------
        | AMBIL ULANG SECTION
        |--------------------------------------------------------------------------
        */

        $sections = HomepageSection::query()
            ->ordered()
            ->get()
            ->keyBy('section_key');


        /*
        |--------------------------------------------------------------------------
        | HERO BANNERS
        |--------------------------------------------------------------------------
        |
        | Admin tetap melihat semua banner hero,
        | termasuk banner nonaktif.
        |
        */

        $heroBanners = Banner::query()
            ->ofType('hero')
            ->ordered()
            ->get();


        /*
        |--------------------------------------------------------------------------
        | PROMO BANNERS
        |--------------------------------------------------------------------------
        |
        | Admin tetap melihat semua banner promo,
        | termasuk banner nonaktif.
        |
        */

        $promoBanners = Banner::query()
            ->ofType('promo')
            ->ordered()
            ->get();


        /*
        |--------------------------------------------------------------------------
        | ADMIN HOMEPAGE VIEW
        |--------------------------------------------------------------------------
        */

        return view('admin.homepage.index', [
            'sections' => $sections,
            'heroBanners' => $heroBanners,
            'promoBanners' => $promoBanners,
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE ADMIN HOMEPAGE
    |--------------------------------------------------------------------------
    */

    public function update(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDATION
        |--------------------------------------------------------------------------
        */

        $request->validate([

            /*
            |--------------------------------------------------------------------------
            | TOP VIDEO
            |--------------------------------------------------------------------------
            */

            'top_video_enabled' => [
                'nullable',
                'boolean',
            ],

            'top_video_title' => [
                'nullable',
                'string',
                'max:255',
            ],

            'top_video_button_text' => [
                'nullable',
                'string',
                'max:255',
            ],

            'top_video_button_link' => [
                'nullable',
                'string',
                'max:500',
            ],

            'top_video' => [
                'nullable',
                'file',
                'mimetypes:video/mp4,video/webm,video/quicktime',
                'max:51200',
            ],


            /*
            |--------------------------------------------------------------------------
            | HERO
            |--------------------------------------------------------------------------
            */

            'hero_enabled' => [
                'nullable',
                'boolean',
            ],


            /*
            |--------------------------------------------------------------------------
            | NEW ARRIVALS
            |--------------------------------------------------------------------------
            */

            'new_arrivals_enabled' => [
                'nullable',
                'boolean',
            ],

            'new_arrivals_title' => [
                'nullable',
                'string',
                'max:255',
            ],

            'new_arrivals_subtitle' => [
                'nullable',
                'string',
                'max:500',
            ],


            /*
            |--------------------------------------------------------------------------
            | HOME BANNER
            |--------------------------------------------------------------------------
            */

            'home_banner_enabled' => [
                'nullable',
                'boolean',
            ],


            /*
            |--------------------------------------------------------------------------
            | RECOMMENDED
            |--------------------------------------------------------------------------
            */

            'recommended_enabled' => [
                'nullable',
                'boolean',
            ],

            'recommended_title' => [
                'nullable',
                'string',
                'max:255',
            ],

            'recommended_subtitle' => [
                'nullable',
                'string',
                'max:500',
            ],


            /*
            |--------------------------------------------------------------------------
            | MEMBERSHIP
            |--------------------------------------------------------------------------
            */

            'membership_enabled' => [
                'nullable',
                'boolean',
            ],

            'membership_title' => [
                'nullable',
                'string',
                'max:255',
            ],

            'membership_description' => [
                'nullable',
                'string',
            ],

            'membership_button_text' => [
                'nullable',
                'string',
                'max:255',
            ],

            'membership_button_link' => [
                'nullable',
                'string',
                'max:500',
            ],

            'membership_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],


            /*
            |--------------------------------------------------------------------------
            | MEMBER POPUP
            |--------------------------------------------------------------------------
            */

            'member_popup_enabled' => [
                'nullable',
                'boolean',
            ],

            'popup_title' => [
                'nullable',
                'string',
                'max:255',
            ],

            'popup_description' => [
                'nullable',
                'string',
            ],

            'popup_button_text' => [
                'nullable',
                'string',
                'max:255',
            ],

            'popup_button_link' => [
                'nullable',
                'string',
                'max:500',
            ],

            'popup_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],


            /*
            |--------------------------------------------------------------------------
            | LOGIN PAGE IMAGE
            |--------------------------------------------------------------------------
            */

            'auth_login_enabled' => [
                'nullable',
                'boolean',
            ],

            'auth_login_title' => [
                'nullable',
                'string',
                'max:255',
            ],

            'auth_login_subtitle' => [
                'nullable',
                'string',
                'max:500',
            ],

            'auth_login_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],


            /*
            |--------------------------------------------------------------------------
            | REGISTER PAGE IMAGE
            |--------------------------------------------------------------------------
            */

            'auth_register_enabled' => [
                'nullable',
                'boolean',
            ],

            'auth_register_title' => [
                'nullable',
                'string',
                'max:255',
            ],

            'auth_register_subtitle' => [
                'nullable',
                'string',
                'max:500',
            ],

            'auth_register_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            /*
            |--------------------------------------------------------------------------
            | NEW COLLECTION PAGE CONTENT
            |--------------------------------------------------------------------------
            */

            'new_collection_page_title' => [
                'nullable',
                'string',
                'max:255',
            ],

            'new_collection_page_subtitle' => [
                'nullable',
                'string',
                'max:500',
            ],

            /*
            |--------------------------------------------------------------------------
            | BESTSELLER PAGE CONTENT
            |--------------------------------------------------------------------------
            */

            'bestseller_page_title' => [
                'nullable',
                'string',
                'max:255',
            ],

            'bestseller_page_subtitle' => [
                'nullable',
                'string',
                'max:500',
            ],

        ]);


        /*
        |--------------------------------------------------------------------------
        | TOP VIDEO
        |--------------------------------------------------------------------------
        */

        $topVideo = HomepageSection::firstOrCreate(
            [
                'section_key' => 'top_video',
            ],
            [
                'title' => 'Top Video Banner',
                'subtitle' => 'Video paling atas pada homepage',
                'is_active' => true,
                'sort_order' => 1,
                'settings' => [],
            ]
        );

        $topVideo->is_active = $request->boolean(
            'top_video_enabled'
        );

        $topVideo->title = $request->input(
            'top_video_title',
            $topVideo->title
        );


        /*
        |--------------------------------------------------------------------------
        | UPLOAD VIDEO
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('top_video')) {

            if (
                $topVideo->video &&
                Storage::disk('public')->exists($topVideo->video)
            ) {
                Storage::disk('public')->delete(
                    $topVideo->video
                );
            }

            $topVideo->video = $request
                ->file('top_video')
                ->store(
                    'homepage/videos',
                    'public'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | VIDEO BUTTON
        |--------------------------------------------------------------------------
        */

        $topVideo->button_text = $request->input(
            'top_video_button_text'
        );

        $topVideo->button_link = $request->input(
            'top_video_button_link'
        );

        $topVideo->save();


        /*
        |--------------------------------------------------------------------------
        | HERO
        |--------------------------------------------------------------------------
        */

        $hero = HomepageSection::firstOrCreate(
            [
                'section_key' => 'hero',
            ],
            [
                'title' => 'Hero Banner',
                'subtitle' => 'Banner utama homepage',
                'is_active' => true,
                'sort_order' => 2,
                'settings' => [],
            ]
        );

        $hero->is_active = $request->boolean(
            'hero_enabled'
        );

        $hero->save();


        /*
        |--------------------------------------------------------------------------
        | NEW ARRIVALS
        |--------------------------------------------------------------------------
        */

        $newArrivals = HomepageSection::firstOrCreate(
            [
                'section_key' => 'new_arrivals',
            ],
            [
                'title' => 'New Arrivals',
                'subtitle' => 'Produk terbaru',
                'is_active' => true,
                'sort_order' => 3,
                'settings' => [],
            ]
        );

        $newArrivals->is_active = $request->boolean(
            'new_arrivals_enabled'
        );

        $newArrivals->title = $request->input(
            'new_arrivals_title',
            $newArrivals->title
        );

        $newArrivals->subtitle = $request->input(
            'new_arrivals_subtitle',
            $newArrivals->subtitle
        );

        $newArrivals->save();


        /*
        |--------------------------------------------------------------------------
        | HOME BANNER
        |--------------------------------------------------------------------------
        */

        $homeBanner = HomepageSection::firstOrCreate(
            [
                'section_key' => 'home_banner',
            ],
            [
                'title' => 'Home Banner',
                'subtitle' => 'Banner bagian tengah homepage',
                'is_active' => true,
                'sort_order' => 4,
                'settings' => [],
            ]
        );

        $homeBanner->is_active = $request->boolean(
            'home_banner_enabled'
        );

        $homeBanner->save();


        /*
        |--------------------------------------------------------------------------
        | RECOMMENDED
        |--------------------------------------------------------------------------
        */

        $recommended = HomepageSection::firstOrCreate(
            [
                'section_key' => 'recommended',
            ],
            [
                'title' => 'Recommended Products',
                'subtitle' => 'Produk rekomendasi',
                'is_active' => true,
                'sort_order' => 5,
                'settings' => [],
            ]
        );

        $recommended->is_active = $request->boolean(
            'recommended_enabled'
        );

        $recommended->title = $request->input(
            'recommended_title',
            $recommended->title
        );

        $recommended->subtitle = $request->input(
            'recommended_subtitle',
            $recommended->subtitle
        );

        $recommended->save();


        /*
        |--------------------------------------------------------------------------
        | MEMBERSHIP
        |--------------------------------------------------------------------------
        */

        $membership = HomepageSection::firstOrCreate(
            [
                'section_key' => 'membership',
            ],
            [
                'title' => 'Membership',
                'subtitle' => 'Section membership IBEX',
                'is_active' => true,
                'sort_order' => 6,
                'settings' => [],
            ]
        );

        $membership->is_active = $request->boolean(
            'membership_enabled'
        );

        $membership->title = $request->input(
            'membership_title',
            $membership->title
        );

        $membership->description = $request->input(
            'membership_description',
            $membership->description
        );

        $membership->button_text = $request->input(
            'membership_button_text',
            $membership->button_text
        );

        $membership->button_link = $request->input(
            'membership_button_link',
            $membership->button_link
        );


        /*
        |--------------------------------------------------------------------------
        | MEMBERSHIP IMAGE
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('membership_image')) {

            if (
                $membership->image &&
                Storage::disk('public')->exists(
                    $membership->image
                )
            ) {
                Storage::disk('public')->delete(
                    $membership->image
                );
            }

            $membership->image = $request
                ->file('membership_image')
                ->store(
                    'homepage/membership',
                    'public'
                );
        }

        $membership->save();


        /*
        |--------------------------------------------------------------------------
        | MEMBER POPUP
        |--------------------------------------------------------------------------
        */

        $popup = HomepageSection::firstOrCreate(
            [
                'section_key' => 'member_popup',
            ],
            [
                'title' => 'Member Popup',
                'subtitle' => 'Popup untuk guest',
                'is_active' => true,
                'sort_order' => 7,
                'settings' => [],
            ]
        );

        $popup->is_active = $request->boolean(
            'member_popup_enabled'
        );

        $popup->title = $request->input(
            'popup_title',
            $popup->title
        );

        $popup->description = $request->input(
            'popup_description',
            $popup->description
        );

        $popup->button_text = $request->input(
            'popup_button_text',
            $popup->button_text
        );

        $popup->button_link = $request->input(
            'popup_button_link',
            $popup->button_link
        );


        /*
        |--------------------------------------------------------------------------
        | POPUP IMAGE
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('popup_image')) {

            if (
                $popup->image &&
                Storage::disk('public')->exists($popup->image)
            ) {
                Storage::disk('public')->delete(
                    $popup->image
                );
            }

            $popup->image = $request
                ->file('popup_image')
                ->store(
                    'homepage/popup',
                    'public'
                );
        }

        $popup->save();


        /*
        |--------------------------------------------------------------------------
        | AUTH LOGIN
        |--------------------------------------------------------------------------
        */

        $authLogin = HomepageSection::firstOrCreate(
            [
                'section_key' => 'auth_login',
            ],
            [
                'title' => 'Login Page',
                'subtitle' => 'Pengaturan gambar halaman login',
                'is_active' => true,
                'sort_order' => 8,
                'settings' => [],
            ]
        );

        $authLogin->is_active = $request->boolean(
            'auth_login_enabled'
        );

        $authLogin->title = $request->input(
            'auth_login_title',
            $authLogin->title
        );

        $authLogin->subtitle = $request->input(
            'auth_login_subtitle',
            $authLogin->subtitle
        );


        /*
        |--------------------------------------------------------------------------
        | LOGIN IMAGE
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('auth_login_image')) {

            if (
                $authLogin->image &&
                Storage::disk('public')->exists(
                    $authLogin->image
                )
            ) {
                Storage::disk('public')->delete(
                    $authLogin->image
                );
            }

            $authLogin->image = $request
                ->file('auth_login_image')
                ->store(
                    'auth/login',
                    'public'
                );
        }

        $authLogin->save();


        /*
        |--------------------------------------------------------------------------
        | AUTH REGISTER
        |--------------------------------------------------------------------------
        */

        $authRegister = HomepageSection::firstOrCreate(
            [
                'section_key' => 'auth_register',
            ],
            [
                'title' => 'Register Page',
                'subtitle' => 'Pengaturan gambar halaman register',
                'is_active' => true,
                'sort_order' => 9,
                'settings' => [],
            ]
        );

        $authRegister->is_active = $request->boolean(
            'auth_register_enabled'
        );

        $authRegister->title = $request->input(
            'auth_register_title',
            $authRegister->title
        );

        $authRegister->subtitle = $request->input(
            'auth_register_subtitle',
            $authRegister->subtitle
        );

        /*
        |--------------------------------------------------------------------------
        | REGISTER IMAGE
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('auth_register_image')) {
            if (
                $authRegister->image &&
                Storage::disk('public')->exists($authRegister->image)
            ) {
                Storage::disk('public')->delete($authRegister->image);
            }

            $authRegister->image = $request
                ->file('auth_register_image')
                ->store('auth/register', 'public');
        }

        $authRegister->save();

        /*
        |--------------------------------------------------------------------------
        | NEW COLLECTION PAGE CONTENT
        |--------------------------------------------------------------------------
        */

        $newCollectionPage = HomepageSection::firstOrCreate(
            ['section_key' => 'new_collection_page'],
            [
                'title' => 'New Collection',
                'subtitle' => 'Temukan koleksi terbaru IBEX Rainwear.',
                'is_active' => true,
                'sort_order' => 10,
                'settings' => [],
            ]
        );

        $newCollectionPage->title = $request->input(
            'new_collection_page_title',
            $newCollectionPage->title
        );

        $newCollectionPage->subtitle = $request->input(
            'new_collection_page_subtitle',
            $newCollectionPage->subtitle
        );

        $newCollectionPage->save();

        /*
        |--------------------------------------------------------------------------
        | BESTSELLER PAGE CONTENT
        |--------------------------------------------------------------------------
        */

        $bestsellerPage = HomepageSection::firstOrCreate(
            ['section_key' => 'bestseller_page'],
            [
                'title' => 'Bestseller',
                'subtitle' => 'Temukan produk terlaris pilihan pelanggan IBEX Rainwear.',
                'is_active' => true,
                'sort_order' => 11,
                'settings' => [],
            ]
        );

        $bestsellerPage->title = $request->input(
            'bestseller_page_title',
            $bestsellerPage->title
        );

        $bestsellerPage->subtitle = $request->input(
            'bestseller_page_subtitle',
            $bestsellerPage->subtitle
        );

        $bestsellerPage->save();

        /*
        |--------------------------------------------------------------------------
        | REDIRECT
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('admin.homepage.index')
            ->with(
                'success',
                'Pengaturan Homepage berhasil disimpan.'
            );
    }
}
