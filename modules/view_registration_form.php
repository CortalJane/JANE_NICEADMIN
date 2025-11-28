<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "niceadmin";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all registrations
$sql = "SELECT id, firstName, middleName, lastName, gender, email, eventAddress, events, timestamp FROM events_registrations ORDER BY timestamp DESC";
$result = $conn->query($sql);

$conn->close();
?>

<h5 class="card-title text-center">Event Registrations</h5>

<div class="green-form">
<?php if ($result->num_rows > 0): ?>
  <div class="table-responsive">
    <table class="table table-striped table-hover">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>First Name</th>
          <th>Middle Name</th>
          <th>Last Name</th>
          <th>Gender</th>
          <th>Email</th>
          <th>Address</th>
          <th>Event</th>
          <th>Timestamp</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?php echo htmlspecialchars($row['id']); ?></td>
            <td><?php echo htmlspecialchars($row['firstName']); ?></td>
            <td><?php echo htmlspecialchars($row['middleName']); ?></td>
            <td><?php echo htmlspecialchars($row['lastName']); ?></td>
            <td><?php echo htmlspecialchars($row['gender']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['eventAddress']); ?></td>
            <td><?php echo htmlspecialchars($row['events']); ?></td>
            <td><?php echo htmlspecialchars($row['timestamp']); ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
<?php else: ?>
  <p class="text-center">No registrations found.</p>
<?php endif; ?>
</div>

<style>
  .green-form {
    background-color: rgba(82, 180, 236, 0.84);
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(78, 150, 172, 0.75);
  }

  .green-form .table {
      background-color: #fff; /* White background for the table content */
      border-radius: 6px;
      overflow: hidden; /* Ensures rounded corners */
  }

  .green-form .table-dark {
    background-color: rgba(82, 180, 236, 0.84); /* Use a green from the scheme */
    border-color: #2522d8ff;
  }

  .green-form .table-dark th {
    color: white;
    border-color: #2522d8ff;
    background-color: #2522d8ff;
  }
</style>