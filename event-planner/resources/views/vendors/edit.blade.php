@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4" style="margin-bottom: 1rem;">Edit Vendor</h1>
    <form action="{{ route('vendors.update', $vendor->id) }}" method="POST">
        @csrf
        @method('PUT')
 @include('vendors.form', ['vendor' => $vendor])
       
        <button type="submit" class="btn btn-primary mt-3" style="margin-top: 1rem; padding: 0.75rem 1.5rem; background-color: #007bff; color: #fff; border: 1px solid #007bff; border-radius: 0.25rem; cursor: pointer;">Update Vendor</button>
    </form>
</div>
@endsection


