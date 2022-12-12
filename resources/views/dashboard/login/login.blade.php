@extends('.layout.loginHeader')
@section('content')
<section>
    <div class="container">
        <div class="user login">
            {{-- <div class="imgbg"><img src="assets/images/logo/logobukos.png"></div> --}}
            <div class="form">
                <form method="POST">
                    <h2>Sign In</h2>
                    <input name="username" type="text" placeholder="Username" required="required">
                    <input name="password" type="password" placeholder="Password" required="required">
                    <input name="submit" id="submit" type="submit" value="SIGN IN" required="required">
                </form>
            </div>
        </div>
    </div>
</section>
@endsection