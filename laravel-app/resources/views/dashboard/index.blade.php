@extends('layouts.userlayout')


@section('content')
    <div class="row">
        <div class="col-md-10 offset-md-1">
            <div class="card">
                <div class="card-header pb-0 p-3">
                    <h6 class="mb-2">Orders</h6>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">

                                @forelse($orders as $order)
                                    @php
                                        $items = json_decode($order->items, true);
                                        if ($order->status == 'paid') {
                                            $paymentColor = 'btn btn-success';
                                        }else {
                                            $paymentColor = 'btn btn-danger';
                                        }
                                        if ($order->deliveryStatus == 'processing') {
                                            $deliveryColor = 'btn btn-warning';
                                        }elseif($order->deliveryStatus == 'ongoing') {
                                            $deliveryColor = 'btn btn-dark';
                                        }else {
                                            $deliveryColor = 'btn btn-success';
                                        }
                                    @endphp
                                    @foreach ($items as $item)

                                        <div class="row align-items-center">
                                            
                                            <div class="col-4" style="background-image: url('{{ asset($item['image']) }}'); 
                                                        background-size: cover; 
                                                        background-position: center; 
                                                        height: 150px;">
                                                
                                            </div>
                                            <div class="col-8">
                                                <h4 class="mb-0 fs-5 fs-sm-6">{{ $item['name']}}</h4>
                                                <p class="mb-0 fs-6 fs-sm-7">REF: #{{$order->reference}}</p>
                                                <p class="mb-0 fs-6 fs-sm-7">Order id: #{{$order->id}}</p>
                                                <p class="mb-0 fs-6 fs-sm-7">Cost: {{$order->amount}}</p>
                                                <p class="mb-0 fs-6 fs-sm-7 p-1 {{$paymentColor }}">Payment: {{$order->status}}</p>
                                                <p class="mb-0 fs-6 fs-sm-7 p-1 mt-1 {{  $deliveryColor }}">Delivery: {{$order->deliveryStatus}}</p>
                                                <p class="mb-0 fs-6 fs-sm-7">Est. Delivery:  {{$order->estimatedDate}}</p>
                                            </div>
                                        </div>

                                    @endforeach
                                @empty
                                    <p>You have made no order yet</p>
                                @endforelse

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    

@endsection