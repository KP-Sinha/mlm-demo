<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Vista Value Trips - Registration</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

.card{
    border:none;
    border-radius:15px;
}

.section-title{
    background:#0d6efd;
    color:#fff;
    padding:10px;
    border-radius:8px;
    margin-bottom:20px;
    font-weight:600;
}

.logo-title{
    font-size:30px;
    font-weight:bold;
    color:#0d6efd;
}

.required{
    color:red;
}

</style>

</head>

<body>

<div class="container my-5">

<div class="text-center mb-4">
    <div class="logo-title">Vista Value Trips</div>
    <p class="text-muted">Member Registration Form</p>
</div>

<div class="card shadow">

<div class="card-body p-4">

<form action="save_register.php" method="POST">

<!-- Sponsor Information -->

<div class="section-title">
Sponsor Information
</div>

<div class="row">

<div class="col-md-6 mb-3">
<label>Referring Companion ID</label>
<input type="text"
name="referring_companion_id"
class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Referring Companion Name</label>
<input type="text"
name="referring_companion_name"
class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Adjusted To Companion ID</label>
<input type="text"
name="adjusted_to_companion_id"
class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Adjusted Name</label>
<input type="text"
name="adjusted_name"
class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Position</label>
<select
name="position"
class="form-select">

<option value="">Select</option>
<option value="LEFT">LEFT</option>
<option value="RIGHT">RIGHT</option>

</select>
</div>

</div>

<!-- Personal Details -->

<div class="section-title">
Personal Details
</div>

<div class="row">

<div class="col-md-3 mb-3">
<label>Title</label>
<select
name="title"
class="form-select">

<option value="MR">MR</option>
<option value="MRS">MRS</option>
<option value="MS">MS</option>
<option value="M/S">M/S</option>

</select>
</div>

<div class="col-md-4 mb-3">
<label>First Name <span class="required">*</span></label>
<input
type="text"
name="first_name"
class="form-control"
required>
</div>

<div class="col-md-5 mb-3">
<label>Last Name</label>
<input
type="text"
name="last_name"
class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Date Of Birth</label>
<input
type="date"
name="dob"
class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Aadhaar Number</label>
<input
type="text"
name="aadhaar_no"
maxlength="12"
class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>PAN Number</label>
<input
type="text"
name="pan_no"
class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Email <span class="required">*</span></label>
<input
type="email"
name="email"
class="form-control"
required>
</div>

<div class="col-md-6 mb-3">
<label>Phone <span class="required">*</span></label>
<input
type="text"
name="phone"
class="form-control"
required>
</div>

<div class="col-md-6 mb-3">
<label>Password <span class="required">*</span></label>
<input
type="password"
name="password"
class="form-control"
required>
</div>

<div class="col-md-6 mb-3">
<label>Confirm Password</label>
<input
type="password"
id="confirm_password"
class="form-control"
required>
</div>

</div>

<!-- Address -->

<div class="section-title">
Address Details
</div>

<div class="row">

<div class="col-md-12 mb-3">
<label>Street Address</label>
<textarea
name="street_address"
rows="3"
class="form-control"></textarea>
</div>

<div class="col-md-3 mb-3">
<label>Zip Code</label>
<input
type="text"
name="zip_code"
class="form-control">
</div>

<div class="col-md-3 mb-3">
<label>Country</label>
<input
type="text"
name="country"
value="India"
class="form-control">
</div>

<div class="col-md-3 mb-3">
<label>State</label>
<input
type="text"
name="state"
class="form-control">
</div>

<div class="col-md-3 mb-3">
<label>City</label>
<input
type="text"
name="city"
class="form-control">
</div>

</div>

<!-- Nominee -->

<div class="section-title">
Nominee Details
</div>

<div class="row">

<div class="col-md-4 mb-3">
<label>Nominee Name</label>
<input
type="text"
name="nominee_name"
class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Nominee DOB</label>
<input
type="date"
name="nominee_dob"
class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Nominee Relation</label>
<input
type="text"
name="nominee_relation"
class="form-control">
</div>

</div>

<!-- Bank Information -->

<div class="section-title">
Bank Information
</div>

<div class="row">

<div class="col-md-6 mb-3">
<label>Account Holder Name</label>
<input
type="text"
name="account_holder_name"
class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Account Number</label>
<input
type="text"
name="account_no"
class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>IFSC Code</label>
<input
type="text"
name="ifsc_code"
class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Bank Name</label>
<input
type="text"
name="bank_name"
class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Branch Name</label>
<input
type="text"
name="branch_name"
class="form-control">
</div>

<div class="col-md-12 mb-3">
<label>Bank Address</label>
<textarea
name="bank_address"
rows="2"
class="form-control"></textarea>
</div>

</div>

<!-- Terms -->

<div class="form-check mb-4">
<input
class="form-check-input"
type="checkbox"
required>

<label class="form-check-label">
I agree to all Terms & Conditions.
</label>
</div>

<div class="d-grid">

<button
type="submit"
class="btn btn-primary btn-lg">

Register Now

</button>

</div>

<div class="text-center mt-3">

Already Registered?

<a href="login.php">
Login Here
</a>

</div>

</form>

</div>

</div>

</div>

<script>

document.querySelector("form").addEventListener("submit", function(e){

let pass =
document.querySelector('[name="password"]').value;

let confirm =
document.querySelector('#confirm_password').value;

if(pass !== confirm)
{
alert("Password and Confirm Password do not match.");
e.preventDefault();
}

});

</script>

</body>
</html>