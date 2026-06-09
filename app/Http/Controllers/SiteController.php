<?php

namespace App\Http\Controllers;

use App\Models\Amenity;
use App\Models\GalleryImage;
use App\Models\RoomType;
use App\Models\Testimonial;
use App\Models\Treatment;
use App\Models\WellnessPackage;

class SiteController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'rooms' => RoomType::where('is_active', true)->orderBy('sort_order')->take(3)->get(),
            'packages' => WellnessPackage::where('is_active', true)->where('is_featured', true)->orderBy('sort_order')->get(),
            'treatmentGroups' => $this->treatmentGroups(),
            'amenities' => Amenity::where('is_active', true)->orderBy('sort_order')->take(8)->get(),
            'gallery' => GalleryImage::where('is_active', true)->orderBy('sort_order')->take(6)->get(),
            'testimonials' => Testimonial::where('is_active', true)->where('is_featured', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function thermal()
    {
        return view('pages.thermal', [
            'treatmentGroups' => $this->treatmentGroups(),
        ]);
    }

    public function rooms()
    {
        return view('pages.rooms', [
            'rooms' => RoomType::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function programs()
    {
        return view('pages.programs', [
            'packages' => WellnessPackage::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function amenities()
    {
        return view('pages.amenities', [
            'amenities' => Amenity::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function gallery()
    {
        return view('pages.gallery', [
            'images' => GalleryImage::where('is_active', true)->orderBy('sort_order')->get(),
            'categories' => GalleryImage::CATEGORIES,
        ]);
    }

    public function reservation()
    {
        return view('pages.reservation');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    /**
     * @return array<string, array{label:string, items:\Illuminate\Support\Collection}>
     */
    protected function treatmentGroups(): array
    {
        $treatments = Treatment::where('is_active', true)->orderBy('sort_order')->get()->groupBy('category');

        $groups = [];
        foreach (Treatment::CATEGORIES as $key => $label) {
            if ($treatments->has($key)) {
                $groups[$key] = ['label' => $label, 'items' => $treatments->get($key)];
            }
        }

        return $groups;
    }
}
