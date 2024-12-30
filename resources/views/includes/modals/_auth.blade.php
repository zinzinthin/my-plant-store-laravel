<div id="authModal" class="modal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="card shadow-sm p-3 p-lg-5 w-100">
                <h3 class="card-title text-center">Register</h3>  
                @include('auth.login')
                @include('auth.register')
            </div>

            <div class="modal-footer justify-content-center">
                <span>Already have an account ?</span>
                <a href="javascript:void(0)" id="loginLink" class="dark-green text-uppercase ms-2">SIGN IN</a>
                <a href="javascript:void(0)" id="registerLink" class="dark-green text-uppercase ms-2" style="display: none;">REGISTER</a>
               
            </div>


        </div>
    </div>
</div>