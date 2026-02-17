@extends('admin.layouts.app')
@section('title', 'Orders')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0 text-gray-800">Orders</h1>
    </div>
    @include('admin.messages')
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">User</th>
                    <th scope="col">Subtotal</th>
                    <th scope="col">Total</th>  
                    <th scope="col">Order Date</th>  
                    <th scope="col">Payment Type</th>  
                    <th scope="col">Payment Status</th>
                    <th scope="col">Order Status</th>
                </tr>
            </thead>
            <tbody>
                @if($orders)
                    @foreach($orders as $order)
                        <tr>
                            <th scope="row">{{ $order->id }}</th>
                            <td>{{ $order->user->name }}</td>
                            <td>{{ $order->subtotal }}</td>
                            <td>{{ $order->total }}</td>
                            <td>{{ date('d M Y', strtotime($order->created_at)) }}</td>
                            <td>{{ $order->payment_type }}</td>
                            <td>{{ $order->payment_status }}</td>
                            <td width="150">
                                @php $statusText = 'text-secondary'  @endphp
                                @switch($order->order_status)
                                    @case('Pending')
                                        <!-- <span class="badge bg-warning">Pending</span> -->
                                        @php $statusText = 'text-warning' @endphp
                                        @break
                                    @case('Completed')
                                        <!-- <span class="badge bg-success">Completed</span> -->
                                        @break
                                    @case('Cancelled')
                                        <!-- <span class="badge bg-danger">Cancelled</span> -->
                                        @break
                                    @default
                                        <!-- <span class="badge bg-secondary">Unknown</span> -->
                                @endswitch
                                <form action="#" method="post">
                                    @csrf
                                    <select class="form-select order-status" data-selected="{{$order->order_status}}" data-id="{{$order->id}}" id="update-order-status_{{$order->id}}" name="order_status">
                                        <option value="Pending" @if ($order->order_status == 'Pending') data-selected="Pending" selected @else data-selected="" @endif>Pending</option>
                                        <option value="Completed" @if ($order->order_status == 'Completed') data-selected="Completed" selected @else data-selected="" @endif>Completed</option>
                                        <option value="Cancelled" @if ($order->order_status == 'Cancelled') data-selected="Cancelled" selected @else data-selected="" @endif>Cancelled</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="3" class="text-center">No Orders found.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
    <div>{{$orders->links()}}</div>
@endsection