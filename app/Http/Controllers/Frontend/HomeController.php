<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Category;
use App\Models\Product;
use App\Models\Settings;

class HomeController extends Controller
{
    public function index()
    {
        $settings = Settings::first();
        $categories = Category::where("status", true)->with(["products" => function($query) {
            $query->where("status", true);
        }])->get();

        $featuredProducts = Product::where("promotion", true)->where("status", true)->limit(5)->get();

        $is_open = false;
        $opening_message = "";

        if ($settings && $settings->opening_time && $settings->closing_time) {
            $now = now();
            $opening_time = \Carbon\Carbon::parse($settings->opening_time);
            $closing_time = \Carbon\Carbon::parse($settings->closing_time);

            if ($now->between($opening_time, $closing_time)) {
                $is_open = true;
                $minutes_to_close = $now->diffInMinutes($closing_time);
                $opening_message = "Fechamos em " . $minutes_to_close . " minutos. Online até " . $closing_time->format("H:i");
            } else {
                $is_open = false;
                if ($now->lt($opening_time)) {
                    $opening_message = "Fechado. Abrimos às " . $opening_time->format("H:i");
                } else {
                    $opening_message = "Fechado. Abrimos amanhã às " . $opening_time->format("H:i");
                }
            }
        }
        
        return view("frontend.home", compact("categories", "settings", "is_open", "opening_message", "featuredProducts"));
    }
}
