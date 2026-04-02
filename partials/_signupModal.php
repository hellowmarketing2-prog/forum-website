<div class="modal fade" id="signupModal" tabindex="-1" aria-labelledby="signupModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="signupModalLabel">Create an iDiscuss Account</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="partials/_handlesignup.php" method="post">
                    <div class="mb-3">
                        <label for="signupusername" class="form-label">Username</label>
                        <input type="text" class="form-control" id="signupusername" name="signupusername"
                            placeholder="Pick a username" required>
                    </div>
                    <div class="mb-3">
                        <label for="signupemail" class="form-label">Email address</label>
                        <input type="email" class="form-control" id="signupemail" name="signupemail"
                            placeholder="you@example.com" required>
                    </div>
                    <div class="mb-3">
                        <label for="signuppassword" class="form-label">Password</label>
                        <input type="password" class="form-control" id="signuppassword" name="signuppassword"
                            placeholder="Create a password" required>
                    </div>
                    <div class="mb-3">
                        <label for="signupcpassword" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="signupcpassword" name="signupcpassword"
                            placeholder="Repeat your password" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Create Account</button>
                </form>
            </div>
        </div>
    </div>
</div>
