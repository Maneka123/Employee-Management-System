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

    <form action="{{ route('leaves.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row justify-content-center">
            <!-- General Information -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Create Leave</div>
                    <div class="card-body">
                       
                        
                       

                        

                        

            

                        <div class="form-group">
                            <label for="start_from">From Date</label>
                            <input id="datepicker"  name="from" class="form-control @error('from') is-invalid @enderror" value="{{ old('start_from') }}" required>
                            @error('from')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="start_from">To Date</label>
                            <input id="datepicker1"  name="to" class="form-control @error('to') is-invalid @enderror" value="{{ old('start_from') }}" required>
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
                            <textarea name="description" class="form-control"></textarea>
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
                    <button type="submit" class="btn btn-primary ">Submit</button>
                </div>
            </div>
        </div>
    </form>






    <table class="table mt-5">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Date From</th>
      <th scope="col">Date To</th>
      <th scope="col">Description</th>
      <th scope="col">Type</th>
      <th scope="col">Reply</th>
      <th scope="col">Status</th>
      <th scope="col">Edit</th>
      <th scope="col">Delete</th>
    </tr>
  </thead>
  <tbody>
    @foreach($leaves as $leave)
    <tr>
      <th scope="row">1</th>
      <td>{{$leave->from}}</td>
      <td>{{$leave->to}}</td>
      <td>{{$leave->description}}</td>
      <td>{{$leave->type}}</td>
      <td>{{$leave->message}}</td>
      <td>@if($leave->status=='0')<span class="alert alert-danger">Pending</span>
            @else 
            <span class="alert alert-success">Approved</span>@endif
        </td>

    <td><a href="{{ route('leaves.edit', $leave->id) }}">
    <i class="fas fa-edit"></i>
  </a></td>

  <td><a href="{{route('leaves.edit',[$leave->id])}}" data-bs-toggle="modal" data-bs-target="#exampleModal{{$leave->id}}"><i class="fas fa-trash"></i></a>

                                        <!-- Modal -->
<div class="modal fade" id="exampleModal{{$leave->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="{{route('leaves.destroy',[$leave->id])}}" method="post" >@csrf
    {{method_field('DELETE')}}
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        {{$leave->id}}
        Do you want to delete?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-danger">Delete</button>
      </div>
    </div>
</form>
  </div>


</td>
    </tr>
    @endforeach
    
  </tbody>
</table>
</div>
@endsection
