@extends('layouts.app')

@section('content')

<h2 class="text-center">السيارات</h2>

@foreach($cars as $car)

<div class="row mt-3 p-3 bg-dark">

   <div class="col-md-4">
    <img src="{{ asset($car['image']) }}"  width="250" >
</div>

    <div class="col-md-4">
        <h4>{{ $car['name'] }}</h4>
        <p>الماركة: {{ $car['brand'] }}</p>
    </div>

    <div class="col-md-4">
        <p>السعر: {{ $car['price'] }} ريال</p>
        <p>الإجمالي: {{ $car['price'] * 1.15 }} ريال</p>
    </div>

</div>

@endforeach

@endsection