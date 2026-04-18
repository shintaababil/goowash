@extends('adminlte::page')

@section('title', 'Edit Member')

@section('content_header')
    <h1>Edit Member</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('member.update', $member->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="customer_id">Pilih Customer</label>
                <select name="customer_id" 
                        class="form-control @error('customer_id') is-invalid @enderror" 
                        required>
                    
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}"
                            {{ $member->customer_id == $customer->id ? 'selected' : '' }}>
                            {{ $customer->nama_customer }}
                        </option>
                    @endforeach
                </select>

                @error('customer_id')
                    <span class="invalid-feedback">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('member.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@stop