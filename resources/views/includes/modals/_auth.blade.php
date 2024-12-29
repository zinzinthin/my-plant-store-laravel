<div id="authModal" class="modal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="card shadow-sm p-3 p-lg-5 w-100">
                <h3 class="card-title text-center">Login</h3>
                <!-- start login form -->
                <form action="{{route('login')}}" id="loginForm" class="py-3" method="post">
                    @csrf
                    <div class="form-group py-3">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" class="form-control p-2" required autofocus />
                    </div>
                    <div class="form-group py-3">
                        <label for="password">Password</label>
                        <input type="password" name="password" id="passwrod" class="form-control p-2" placeholder="" autocomplete="false" required />
                    </div>
                    <div class="form-group text-center py-3">
                        <a href="javascript:void(0)" class="text-decoration-none text-dark"><small>Forgot Your Password?</small></a>
                    </div>
                    <div class="text-center py-3">
                        <button type="submit" class="btn btn-dark text-white rounded">SIGN IN</button>
                    </div>

                </form>
                <!-- end login form -->

                <!-- start register form -->
                <form action="{{route('register')}}" id="registerForm" style="display: none;" method="POST">
                    @csrf
                    <div class="form-group py-3">
                        <label for="username">Name</label>
                        <input type="text" name="name" id="username" class="form-control p-2" autofocus>
                    </div>
                    <div class="form-group py-3">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" class="form-control p-2" />
                    </div>
                    <div class="form-group py-3">
                        <label for="password">Password</label>
                        <input type="password" name="password" id="password" class="form-control p-2" />
                    </div>
                    <div class="form-group py-3">
                        <label for="comfirm-password">Comfirm Passwrod</label>
                        <input type="password" name="password_confirmation" id="confirm-password" class="form-control p-2" />
                    </div>
                    <div class="form-group text-center py-3">
                        <input type="submit" class="btn btn-dark" value="CREATE" />
                    </div>
                </form>
                <!-- end register form -->
            </div>

            <div class="modal-footer justify-content-center">
                <span>Create account?</span>
                <a href="javascript:void(0)" id="registerLink" class="dark-green text-uppercase ms-2">REGISTER</a>
                <a href="javascript:void(0)" id="loginLink" class="dark-green text-uppercase ms-2" style="display: none;">SIGN IN</a>
            </div>


        </div>
    </div>
</div>