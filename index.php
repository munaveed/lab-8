<?php
// index.php
$title = 'Home page';
require_once './includes/header.php';
?>

<h1 class="mt-4">Client Info Form</h1>
<form method="post" action="receive.php" class="row g-3">
    <div class="col-md-12">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" required>
    </div>
    
    <div class="col-12">
        <label for="address" class="form-label">Address</label>
        <input type="text" class="form-control" id="address" name="address" required>
    </div>

    <div class="col-md-6">
        <label for="city" class="form-label">City</label>
        <input type="text" class="form-control" id="city" name="city" required>
    </div>
    
    <div class="col-md-4">
        <label for="province" class="form-label">Province</label>
        <select id="province" class="form-select" name="province" required>
            <option value="" disabled selected>Choose...</option>
            <option>Alberta</option>
            <option>British Columbia</option>
            <option>Manitoba</option>
            <option>New Brunswick</option>
            <option>Newfoundland and Labrador</option>
            <option>Northwest Territories</option>
            <option>Nova Scotia</option>
            <option>Nunavut</option>
            <option>Ontario</option>
            <option>Prince Edward Island</option>
            <option>Quebec</option>
            <option>Saskatchewan</option>
            <option>Yukon</option>
        </select>
    </div>

    <div class="col-md-2">
        <label for="postal_code" class="form-label">Area Code</label>
        <input type="text" class="form-control" id="postal_code" name="postal_code" required>
    </div>

    <div class="col-12 mt-4">
        <button type="submit" class="btn btn-primary">Submit</button>
    </div>
</form>

<div class="row justify-content-center mt-5">
    <div class="col-12">
        <a href="viewrecords.php" class="btn btn-info w-100">View Records</a>
    </div>
</div>

<div class="row justify-content-center mt-3 mb-5">
    <div class="col-12">
        <form method="post" action="delete.php">
            <div class="input-group">
                <input type="text" class="form-control bg-success-subtle" name="id_to_delete" placeholder="Primary Key" required>
                <button type="submit" class="btn btn-danger">To delete a record, click this button</button>
            </div>
        </form>
    </div>
</div>

<?php
require_once './includes/footer.php';
?>