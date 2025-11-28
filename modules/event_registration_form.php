<?php
// --- Database Configuration ---
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "niceadmin";

// --- Form Submission Handling ---
// Check if the form was submitted using the POST method.
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['submit'])) {

    // --- Input Sanitization and Validation ---
    $firstName  = trim($_POST['firstName'] ?? '');
    $middleName = trim($_POST['middleName'] ?? '');
    $lastName   = trim($_POST['lastName'] ?? '');
    $gender     = trim($_POST['gender'] ?? '');
    $email      = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $eventAddress    = trim($_POST['eventAddress'] ?? '');
    $events     = trim($_POST['events'] ?? '');

    // A flag to track validation errors.
    $errors = [];

    // Simple validation checks for required fields.
    if (empty($firstName)) {
        $errors[] = "First name is required.";
    }
    if (empty($lastName)) {
        $errors[] = "Last name is required.";
    }
    if (empty($gender)) {
        $errors[] = "Gender is required.";
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "A valid email is required.";
    }
    if (empty($eventAddress)) {
        $errors[] = "Event Address is required.";
    }
    if (empty($events)) {
        $errors[] = "Event selection is required.";
    }

    // If there are no validation errors, proceed with the database insertion.
    if (empty($errors)) {
        // Create database connection.
        $conn = new mysqli($servername, $username, $password, $dbname);

        // Check connection.
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // --- Use prepared statements to prevent SQL injection ---
        $stmt = $conn->prepare("INSERT INTO events_registrations (firstName, middleName, lastName, gender, email, eventAddress, events) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $firstName, $middleName, $lastName, $gender, $email, $eventAddress, $events);

        // Execute the statement and check for success.
        if ($stmt->execute()) {
            echo '<div class="alert alert-success">Registration submitted successfully!</div>';
        } else {
            echo '<div class="alert alert-danger">Error: ' . $stmt->error . '</div>';
        }

        // Close the statement and connection.
        $stmt->close();
        $conn->close();
    } else {
        // Display validation errors if any exist.
        echo '<div class="alert alert-danger">';
        echo '<ul>';
        foreach ($errors as $error) {
            echo '<li>' . $error . '</li>';
        }
        echo '</ul>';
        echo '</div>';
    }
}
?>

<h5 class="card-title text-center">Campus Event Registration Form</h5>

<div class="green-form">
  <form class="row g-3" method="POST" action="" novalidate>

    <div class="col-12">
      <h6 class="form-label fw-bold">Student Name</h6>
    </div>
    <div class="col-md-4">
      <div class="form-floating">
        <input type="text" class="form-control" id="firstName" name="firstName" placeholder="First Name" value="<?php echo htmlspecialchars($_POST['firstName'] ?? ''); ?>" required>
        <label for="firstName">First Name <span class="text-danger">*</span></label>
      </div>
    </div>
    <div class="col-md-4">
      <div class="form-floating">
        <input type="text" class="form-control" id="middleName" name="middleName" placeholder="Middle Name" value="<?php echo htmlspecialchars($_POST['middleName'] ?? ''); ?>">
        <label for="middleName">Middle Name</label>
      </div>
    </div>
    <div class="col-md-4">
      <div class="form-floating">
        <input type="text" class="form-control" id="lastName" name="lastName" placeholder="Last Name" value="<?php echo htmlspecialchars($_POST['lastName'] ?? ''); ?>" required>
        <label for="lastName">Last Name <span class="text-danger">*</span></label>
      </div>
    </div>

    <div class="col-md-6">
      <h6 class="form-label fw-bold">Gender <span class="text-danger">*</span></h6>
      <div class="form-floating">
        <select class="form-select" id="gender" name="gender" required>
          <option value="" disabled selected>Select Gender</option>
          <option value="Male" <?php echo (($_POST['gender'] ?? '') === 'Male') ? 'selected' : ''; ?>>Male</option>
          <option value="Female" <?php echo (($_POST['gender'] ?? '') === 'Female') ? 'selected' : ''; ?>>Female</option>
          <option value="Other" <?php echo (($_POST['gender'] ?? '') === 'Other') ? 'selected' : ''; ?>>Other</option>
        </select>
        <label for="gender">Gender</label>
      </div>
    </div>
    <div class="col-md-6">
      <h6 class="form-label fw-bold">Email <span class="text-danger">*</span></h6>
      <div class="form-floating">
        <input type="email" class="form-control" id="email" name="email" placeholder="Your Email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
        <label for="email">Email <span class="text-danger">*</span></label>
      </div>
    </div>

    <div class="col-md-6">
      <h6 class="form-label fw-bold">Event <span class="text-danger">*</span></h6>
      <div class="form-floating">
        <select class="form-select" id="eventAddress" name="eventAddress" required>
          <option value="" disabled selected>Select Address</option>
          <option value="Carmen" <?php echo (($_POST['eventAddress'] ?? '') === 'Carmen') ? 'selected' : ''; ?>>Carmen</option>
          <option value="Puerto" <?php echo (($_POST['eventAddress'] ?? '') === 'Puerto') ? 'selected' : ''; ?>>Puerto</option>
          <option value="Illigan" <?php echo (($_POST['eventAddress'] ?? '') === 'Illigan') ? 'selected' : ''; ?>>Illigan</option>
        </select>
        <label for="evetnAddress">Address</label>
      </div>
    </div>
    <div class="col-md-6">
      <h6 class="form-label fw-bold">List of Events <span class="text-danger">*</span></h6>
      <div class="form-floating">
        <select class="form-select" id="events" name="events" required>
          <option value="" disabled selected>Select Event</option>
          <option value="Palakasan" <?php echo (($_POST['events'] ?? '') === 'Palakasan') ? 'selected' : ''; ?>>Palakasan</option>
          <option value="IT Days" <?php echo (($_POST['events'] ?? '') === 'IT Days') ? 'selected' : ''; ?>>IT Days</option>
          <option value="Teachers Day" <?php echo (($_POST['events'] ?? '') === 'Teachers Day') ? 'selected' : ''; ?>>Teachers Day</option>
          <option value="Nutrition Month" <?php echo (($_POST['events'] ?? '') === 'Nutrition Month') ? 'selected' : ''; ?>>Nutrition Month</option>
          <option value="Science Fair" <?php echo (($_POST['events'] ?? '') === 'Science Fair') ? 'selected' : ''; ?>>Science Fair</option>
        </select>
        <label for="events">Events</label>
      </div>
    </div>

    <div class="text-center">
      <button type="submit" name="submit" class="btn btn-primary">Submit</button>
      <button type="reset" class="btn btn-secondary">Reset</button>
    </div>
  </form>
</div>

<br>

<style>
  .green-form {
    background-color: rgba(82, 180, 236, 0.84);
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
  }

  .form .form-control,
  .green-form .form-select {
    border: 1px solid #2522d8ff;
  }

  .green-form .form-control:focus,
  .green-form .form-select:focus {
    border-color: #2522d8ff;
    box-shadow: 0 0 5px rgba(33, 136, 56, 0.5);
  }

  .green-form .btn-primary {
    background-color: #466debff;
  }

  .green-form .btn-primary:hover {
    background-color: #218838;
    border-color: #1e7e34;
  }

  .green-form .btn-secondary {
    background-color: #6c757d;
    border-color: #6c757d;
  }

  .green-form .btn-secondary:hover {
    background-color: #5a6268;
    border-color: #545b62;
  }
</style>