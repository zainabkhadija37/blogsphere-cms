@extends('auth.layout.master')
@section('content')
<section class="material-half-bg">
    <div class="cover"></div>
</section>

<section class="login-content">
    <div class="logo">
        <h1>Login Form</h1>
    </div>
    <div class="login-box">
        <form class="login-form" action="{{ route('login.post') }}" method="POST">
            @csrf
            <h3 class="login-head"><i class="fa fa-lg fa-fw fa-user"></i>SIGN IN</h3>
            <div class="form-group">
                <label class="control-label">EMAIL</label>
                <input class="form-control" type="email" id="email_address" name="email" placeholder="Email" autofocus>
                @error('email')
                <span style="color: red;" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror
            </div>
            <div class="form-group">
                <label class="control-label">PASSWORD</label>
                <input class="form-control" type="password" id="password" placeholder="Password" name="password">
                @error('password')
                <span style="color: red;" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror
            </div>
            <div class="form-group">
                <div class="utility">
                    <div class="animated-checkbox">
                        <label>
                            <span class="label-text">Don't have an account</span>
                        </label>
                    </div>
                    <p class="semibold-text mb-2"><a href="{{ url('register') }}">Sign Up</a></p>
                </div>
            </div>
            <div class="form-group btn-container">
                <button type="submit" class="btn btn-primary btn-block"><i class="fa fa-sign-in fa-lg fa-fw"></i>SIGN IN</button>
            </div>
        </form>
    </div>
</section>

@endsection