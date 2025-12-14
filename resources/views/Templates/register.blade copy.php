@extends('Templates.layouts')
@section('content')
<form action="{{route('store')}}" method="POST">
  @csrf
    <div class="mb-3 mt-5" >
    <label for="Name" class="form-label">Name</label>
    <input type="text" class="form-control" id="exampleInputPassword1" name="name">
    @error('name')<small class="text-danger">{{$message}}</small>@enderror
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Email address</label>
    <input type="text" class="form-control" id="exampleInputEmail1" name="email" aria-describedby="emailHelp">
    <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
        @error('email')<small class="text-danger">{{$message}}</small>@enderror
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Password</label>
    <input type="password" class="form-control" id="exampleInputPassword1" name="password">
        @error('password')<small class="text-danger">{{$message}}</small>@enderror
  </div>
  <div class="mb-3 form-check">
    <input type="checkbox" class="form-check-input" id="exampleCheck1">
    <label class="form-check-label" for="exampleCheck1">Check me out</label>
  </div>

  <button type="submit" class="btn btn-primary">Submit</button>
</form>
@endsection