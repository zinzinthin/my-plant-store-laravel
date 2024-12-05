<div id="loginModal" class="modal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="card shadow-sm p-3 p-lg-5 w-100">
                <h3 class="text-center">Login</h3>
                <form action="" class="py-3" method="post">
                    <div class="form-group py-3">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" class="form-control p-2" autofocus />
                    </div>
                    <div class="form-group py-3">
                        <label for="password">Password</label>
                        <input type="password" name="" id="passwrod" class="form-control p-2" placeholder="" autocomplete="false" />
                    </div>
                    <div class="form-group text-center py-3">
                        <a href="javascript:void(0)" class="text-decoration-none text-dark"><small>Forgot Your Password?</small></a>
                    </div>
                    <div class="text-center py-3">
                        <button type="submit" class="btn btn-dark text-white rounded">SIGN IN</button>
                    </div>

                </form>
            </div>

            <div class="modal-footer justify-content-center">

                Create account?
                <a href="layouts/auth/register.php" class="dark-green">REGISTER</a>

            </div>


        </div>
    </div>
</div>