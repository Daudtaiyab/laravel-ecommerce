@extends('admin.layout.auth-layout')
@section('auth-content')
    {{-- @php
        dd(Auth::guard('web')->user());
    @endphp --}}
    <div>
        <a class="hiddenanchor" id="signup"></a>
        <a class="hiddenanchor" id="signin"></a>
        @include('errors')
        <div class="login_wrapper">
            <div class="animate form login_form">
                <section class="login_content">
                    <form method="post" action="{{ route('user.Userlogin') }}">
                        @csrf
                        <h1>Login Form</h1>
                        <div>
                            <input type="email" name="email" class="form-control" placeholder="Email Address"
                                required="" />
                        </div>
                        <div>
                            <input type="password" name="password" class="form-control" placeholder="Password"
                                required="" />
                        </div>
                        <div>
                            <button type="submit" name="submit" class="btn btn-dark submit">Log in</button>
                            <a class="reset_pass" href="#">Lost your password?</a>
                        </div>

                        <div class="clearfix"></div>

                        <div class="separator">
                            <p class="change_link">New to site?
                                <a href="{{ route('user.register') }}" class="to_register"> Create Account </a>
                            </p>
                        </div>
                    </form>
                </section>
            </div>
        </div>
    </div>
@endsection
