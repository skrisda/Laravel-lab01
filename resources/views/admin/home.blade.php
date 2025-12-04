@extends('layouts.app2')
@section('content')

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header" style="background-color: #003366;">
                    <h5 class="text-center text-light mt-2">{{ __('สำหรับสมาชิก') }}</h5>
                </div>    
                <div class="card-body">
                    <form method="POST">
                        @csrf 

                        @if ($message = Session::get('error'))
                        <div class="alert alert-secondary alert-block">
                            <button type="button" class="close" data-dismiss="alert">x</button>
                            <strong> {{ $message }}</strong>
                        </div>
                        @endif
                        <div class="form-group row mt-3 mb-3">
                            <label for="username" class="col-md-4 col-form-label text-md-right">{{ __('ชื่อผู้ใช้') }}</label>
                            <div class="col-md-6">
                                <input id="name" type="text" class="form-control @error('password') is-invalid @enderror" name="name" required autocomplete="current-name">
                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-right">{{ __('รหัสผ่าน') }}</label>
                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <button type="submit" class="btn btn-primary" style="background-color: #003366;">
                                {{ __('เข้าสู่ระบบ') }}
                                </button>  
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection