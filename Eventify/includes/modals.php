<!-- ==========================
     Eventify Modal Components
     ========================== -->

<!-- ✅ Login Modal -->
<div class="modal fade" id="loginModal" tabindex="-1" role="dialog" aria-labelledby="loginModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content p-4">
      <h4 class="text-center mb-3">Login</h4>
      <form id="loginForm" method="POST" action="login.php">
        <div class="form-group">
          <label>Email</label>
          <input type="email" name="email" id="loginEmail" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Password</label>
          <input type="password" name="password" id="loginPassword" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Login</button>
        <p class="text-center mt-3">Don't have an account? 
          <a href="#" data-toggle="modal" data-target="#signupModal" data-dismiss="modal">Sign up</a>
        </p>
      </form>
    </div>
  </div>
</div>

<!-- ✅ Signup Modal -->
<div class="modal fade" id="signupModal" tabindex="-1" role="dialog" aria-labelledby="signupModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content p-4">
      <h4 class="text-center mb-3">Sign Up</h4>
      <form id="signupForm" method="POST" action="signup.php">
        <div class="form-group">
          <label>Full Name</label>
          <input type="text" name="name" id="signupName" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Email</label>
          <input type="email" name="email" id="signupEmail" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Password</label>
          <input type="password" name="password" id="signupPassword" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Register</button>
        <p class="text-center mt-3">Already have an account?
          <a href="#" data-toggle="modal" data-target="#loginModal" data-dismiss="modal">Login</a>
        </p>
      </form>
    </div>
  </div>
</div>

<!-- ✅ Booking Modal -->
<div class="modal fade" id="bookingModal" tabindex="-1" role="dialog" aria-labelledby="bookingModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
    <div class="modal-content p-4">
      <h4 class="text-center mb-3">Event Booking Form</h4>
      <form id="bookingForm" method="POST" action="booking.php">
        <!-- Personal Details -->
        <h5>Personal Details</h5>
        <div class="form-row">
          <div class="form-group col-md-6">
            <label>Full Name</label>
            <input type="text" name="fullName" class="form-control" required>
          </div>
          <div class="form-group col-md-6">
            <label>Email Address</label>
            <input type="email" name="email" class="form-control" required>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group col-md-6">
            <label>Phone Number</label>
            <input type="tel" name="phone" class="form-control" required>
          </div>
          <div class="form-group col-md-6">
            <label>Organization/Company</label>
            <input type="text" name="organization" class="form-control">
          </div>
        </div>

        <!-- Event Details -->
        <h5>Event Details</h5>
        <div class="form-row">
          <div class="form-group col-md-6">
            <label>Event Title</label>
            <input type="text" name="eventName" class="form-control" required>
          </div>
          <div class="form-group col-md-6">
            <label>Event Type</label>
            <select name="eventType" class="form-control" required>
              <option value="">Select Type</option>
              <option>Wedding</option>
              <option>Conference</option>
              <option>Workshop</option>
              <option>Birthday</option>
              <option>Concert</option>
            </select>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group col-md-4">
            <label>Event Date</label>
            <input type="date" name="eventDate" class="form-control" required>
          </div>
          <div class="form-group col-md-4">
            <label>Start Time</label>
            <input type="time" name="startTime" class="form-control" required>
          </div>
          <div class="form-group col-md-4">
            <label>End Time</label>
            <input type="time" name="endTime" class="form-control" required>
          </div>
        </div>

        <div class="form-group">
          <label>Number of Guests</label>
          <input type="number" name="guests" class="form-control" required>
        </div>

        <!-- Venue -->
        <h5>Venue Details</h5>
        <div class="form-group">
          <label>Preferred Venue</label>
          <input type="text" name="venue" class="form-control">
        </div>
        <div class="form-group">
          <label>Address</label>
          <input type="text" name="venueAddress" class="form-control">
        </div>

        <!-- Services -->
        <h5>Required Services</h5>
        <div class="form-check">
          <input type="checkbox" name="catering" class="form-check-input" id="catering">
          <label class="form-check-label" for="catering">Catering</label>
        </div>
        <div class="form-check">
          <input type="checkbox" name="decoration" class="form-check-input" id="decoration">
          <label class="form-check-label" for="decoration">Decoration</label>
        </div>
        <div class="form-check">
          <input type="checkbox" name="avEquipment" class="form-check-input" id="avEquipment">
          <label class="form-check-label" for="avEquipment">Audio/Visual Equipment</label>
        </div>
        <div class="form-check">
          <input type="checkbox" name="staffing" class="form-check-input" id="staffing">
          <label class="form-check-label" for="staffing">Staffing</label>
        </div>

        <!-- Budget -->
        <h5>Budget (Optional)</h5>
        <div class="form-group">
          <label>Estimated Budget (₹)</label>
          <input type="number" name="budget" class="form-control">
        </div>

        <!-- Special Requirements -->
        <h5>Special Requirements</h5>
        <div class="form-group">
          <textarea name="specialReq" class="form-control" rows="3" placeholder="Enter any specific requests..."></textarea>
        </div>

        <!-- Payment -->
        <h5>Payment</h5>
        <div class="form-group">
          <label>Payment Mode</label>
          <select name="paymentMode" class="form-control" required>
            <option value="">Select Mode</option>
            <option>Online Payment</option>
            <option>Bank Transfer</option>
            <option>Cash</option>
          </select>
        </div>

        <div class="form-check mb-3">
          <input type="checkbox" class="form-check-input" id="terms" required>
          <label class="form-check-label" for="terms">I agree to the Terms & Conditions</label>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Submit Booking</button>
      </form>
    </div>
  </div>
</div>
