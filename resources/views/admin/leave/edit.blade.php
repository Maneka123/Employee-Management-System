@extends('admin.layouts.master')

@section('content')
<div class="container mt-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item active" aria-current="page">Leave Form</li>
        </ol>
    </nav>

    @if(Session::has('message'))
        <div class="alert alert-success">
            {{ Session::get('message') }}
        </div>
    @endif

    <form action="{{ route('leaves.update',[$leave->id]) }}" method="POST" enctype="multipart/form-data">
        @csrf
    {{method_field('PATCH')}}
        <div class="row justify-content-center">
            <!-- General Information -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Create Leave</div>
                    <div class="card-body">
                       
                        
                       

                        

                        

            

                        <div class="form-group">
                            <label for="start_from">From Date</label>
                            <input id="datepicker"  name="from" class="form-control @error('from') is-invalid @enderror" value="{{ $leave->from }}" required>
                            @error('from')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="start_from">To Date</label>
                            <input id="datepicker1"  name="to" class="form-control @error('to') is-invalid @enderror" value="{{ $leave->to }}" required>
                            @error('to')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="leaveType">Type of Leave</label>
                            <select class="form-control @error('type') is-invalid @enderror" name="type">
                                <option value="annualLeave">Annual Leave</option>
                                <option value="sickLeave">Sick Leave</option>
                                <option value="parentalLeave">Parental Leave</option>
                                <option value="other">Other</option>
                            </select>
                            @error('type')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea name="description" class="form-control">{{$leave -> description}}</textarea>
                            @error('description')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                        
                    </div>
                </div>
            </div>

            <!-- Login Information -->
            <!-- <div class="col-md-4">
                <div class="card">
                    <div class="card-header">Login Information</div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input id="email" type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                            @error('email')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                            @error('password')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        {{-- Optional: Confirm Password --}}
                        {{-- 
                        <div class="form-group">
                            <label for="password_confirmation">Confirm Password</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" class="form-control">
                        </div>
                        --}}

                        <div class="form-group">
                            <label for="role_id">Role</label>
                            <select id="role_id" name="role_id" class="form-control @error('role_id') is-invalid @enderror" required>
                                <option value="">-- Select Role --</option>
                                @foreach(App\Models\Role::all() as $role)
                                    <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('role_id')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                    </div>
                </div>

                <br>-->

                <div class="form-group">
                    <button type="submit" class="btn btn-primary ">Update</button>
                </div>
            </div>
        </div>
    </form>






    
</div>
@endsection
