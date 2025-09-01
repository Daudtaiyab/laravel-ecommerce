@extends('admin.layout.auth-layout')
@section('auth-content')
    <div>
        <a class="hiddenanchor" id="signup"></a>
        <a class="hiddenanchor" id="signin"></a>

        <div class="login_wrapper">
            <div class="animate form login_form">
                <section class="login_content">
                    <form method="post" action="{{ route('user.store') }}">
                        @csrf
                        <h1>Register Form</h1>
                        <div>
                            <input type="text" name="name" class="form-control" placeholder="Fullname"
                                required="" />
                        </div>
                        <div>
                            <input type="text" name="email" class="form-control" placeholder="Email" required="" />
                        </div>
                        <div>
                            <input type="password" name="password" class="form-control" placeholder="Password"
                                required="" />
                        </div>
                        <div>
                            <button type="submit" class="btn btn-dark submit">Log in</button>
                        </div>

                        <div class="clearfix"></div>

                        <div class="separator">
                            <p class="change_link">Already Registered?
                                <a href="{{ route('user.login') }}" class="to_register"> Login </a>
                            </p>
                        </div>
                    </form>
                </section>
            </div>
        </div>
    </div>
@endsection
