<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index()
    {
        return view('land_page');
    }

    public function ListCar($brand)
    {
        $cars = [
            ["name"=>"Camry","brand"=>"Toyota","price"=>120000,"image"=>"images/camary.jpg"],
            ["name"=>"Corolla","brand"=>"Toyota","price"=>90000,"image"=>"images/corlla.jpg"],
            ["name"=>"Elantra","brand"=>"Hyundai","price"=>80000,"image"=>"images/Honday.jpg"],
            ["name"=>"Sportage","brand"=>"Kia","price"=>110000,"image"=>"images/KiaSpo.jpg"],
            ["name"=>"Mazda 6","brand"=>"Mazda","price"=>100000,"image"=>"images/a.jpg"],
        ];

        $filtered = array_filter($cars, function($car) use ($brand) {
            return $car['brand'] == $brand;
        });

        return view('car', ['cars' => $filtered]);
    }
}