@extends('layouts.app2')
@section('content')

<div class="container mt-5">
    <div class="row justify-content-center">
        @auth('admin')
        <div class="col-md-8">
            <div class="card">
                <div class="card-header" style="background-color: #003366;">
                    <h5 class="text-center text-light mt-2">{{ __('ยินดีต้อนรับผู้ดูแลระบบ') }}</h5>
                </div>    
                <div class="card-body">
                    <h4 class="text-center">เข้าสู่ระบบสำเร็จ !</h4>
                </div>
            </div>
        </div>
        @else
        <div class="col-md-4">
            <div class="card">
                <div class="card-header" style="background-color: #003366;">
                    <h5 class="text-center text-light mt-2">{{ __('สำหรับสมาชิก') }}</h5>
                </div>    
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.login') }}">
                        @csrf 

                        @error('error')
                        <div class="alert alert-danger text-center">
                            {{ $errors->first('error') }}
                        </div>
                        @enderror

                        <div class="form-group row mt-3 mb-3">
                            <label for="admin_id" class="col-md-4 col-form-label text-md-right">{{ __('ชื่อผู้ใช้') }}</label>
                            <div class="col-md-6">
                                <input id="admin_id" type="text" class="form-control @error('admin_id') is-invalid @enderror" name="admin_id">
                                @error('admin_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group row mb-3">
                            <label for="admin_password" class="col-md-4 col-form-label text-md-right">{{ __('รหัสผ่าน') }}</label>
                            <div class="col-md-6">
                                <input id="admin_password" type="password" class="form-control @error('admin_password') is-invalid @enderror" name="admin_password">
                                @error('admin_password')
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
        @endauth
    </div>
</div>
@endsection