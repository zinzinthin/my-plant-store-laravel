<form action="{{route('register')}}" id="registerForm" method="POST" style="display: none;">
    @csrf
    <div class="form-group py-3">
        <label for="username">Name</label>
        <input type="text" name="name" id="username" class="form-control p-2" required autofocus>
    </div>
    <div class="form-group py-3">
        <label for="email">Email</label>
        <input type="email" name="email" id="email" class="form-control p-2" />
    </div>
    <div class="form-group py-3">
        <label for="password">Password</label>
        <input type="password" name="password" id="password" class="form-control p-2" required />
    </div>
    <div class="form-group py-3">
        <label for="comfirm-password">Comfirm Passwrod</label>
        <input type="password" name="password_confirmation" id="confirm-password" class="form-control p-2" required />
    </div>
    <div class="form-group text-center py-3">
        <input type="submit" class="btn btn-dark" value="CREATE" />
    </div>
</form>
