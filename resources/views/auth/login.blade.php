<form action="{{route('login')}}" id="loginForm" class="py-3" style="display: none;" method="post">
    @csrf
    <div class="form-group py-3">
        <label for="email">Email</label>
        <input type="email" name="email" id="email" class="form-control p-2" required autofocus />
    </div>
    <div class="form-group py-3">
        <label for="password">Password</label>
        <input type="password" name="password" id="passwrod" class="form-control p-2" placeholder="" autocomplete="false" required />
    </div>
    @if(Route::has('password.request'))
    <div class="form-group text-center py-3">
        <a href="{{route('password.request')}}" class="text-decoration-none text-dark"><small>Forgot Your Password?</small></a>
    </div>
    @endif
    <div class="text-center py-3">
        <button type="submit" class="btn btn-dark text-white rounded">SIGN IN</button>
    </div>

</form>