<?php
include '../includes/header.php';
include '../config/database.php';

$error = "";
$success = "";

// Check if user ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);
$query = "SELECT * FROM users WHERE id = $id";
$result = $conn->query($query);
$userdata = $result->fetch_assoc();

if (!$userdata) {
    echo "<div class='alert alert-danger'>User not found!</div>";
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $password = trim($_POST['password']);

    if (!preg_match("/^[a-zA-Z\s]+$/", $name)) {
        $error = "Name must contain only letters and spaces.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Enter a valid email.";
    } elseif (!preg_match("/^[0-9]{10}$/", $mobile)) {
        $error = "Mobile must be exactly 10 digits.";
    } elseif (!empty($password) && strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        // Update with or without password
        if (!empty($password)) {
            $hashed_password = md5($password); // Recommend using password_hash() in production
            $stmt = $conn->prepare("UPDATE users SET name=?, email=?, mobile=?, password=? WHERE id=?");
            $stmt->bind_param("ssssi", $name, $email, $mobile, $hashed_password, $id);
        } else {
            $stmt = $conn->prepare("UPDATE users SET name=?, email=?, mobile=? WHERE id=?");
            $stmt->bind_param("sssi", $name, $email, $mobile, $id);
        }

        if ($stmt->execute()) {
            $success = "User updated successfully!";
            header("Location: index.php?updated=1");
            exit();
        } else {
            $error = "Error updating user.";
        }
    }
}
?>

<div class="d-flex">
    <?php include '../includes/header.php'; ?>

    <div id="content" class="p-4 w-100">
        <button class="btn btn-dark d-md-none mb-3" id="toggleSidebar">☰ Menu</button>
        <h2 class="text-center">Edit User</h2>

        <?php if (!empty($error))
            echo "<div class='alert alert-danger'>$error</div>"; ?>
        <?php if (!empty($success))
            echo "<div class='alert alert-success'>$success</div>"; ?>

        <form id="editUserForm" method="POST">
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" class="form-control" name="name" id="name"
                    value="<?= htmlspecialchars($userdata['name']) ?>">
                <span class="text-danger" id="nameError"></span>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" name="email" id="email"
                    value="<?= htmlspecialchars($userdata['email']) ?>">
                <span class="text-danger" id="emailError"></span>
            </div>
            <div class="mb-3">
                <label class="form-label">Mobile</label>
                <input type="text" class="form-control" name="mobile" id="mobile"
                    value="<?= htmlspecialchars($userdata['mobile']) ?>">
                <span class="text-danger" id="mobileError"></span>
            </div>
            <div class="mb-3">
                <label class="form-label">New Password (leave blank to keep current)</label>
                <input type="password" class="form-control" name="password" id="password">
                <span class="text-danger" id="passwordError"></span>
            </div>
            <button type="submit" class="btn btn-success">Update User</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        function isValidEmail(email) {
            let emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
            return emailPattern.test(email);
        }

        $("#editUserForm").submit(function (event) {
            event.preventDefault();
            $(".text-danger").text("");

            var name = $("#name").val().trim();
            var email = $("#email").val().trim();
            var mobile = $("#mobile").val().trim();
            var password = $("#password").val().trim();
            var valid = true;

            if (!/^[a-zA-Z\s]+$/.test(name)) {
                $("#nameError").text("Name must contain only letters and spaces.");
                valid = false;
            }
            if (!isValidEmail(email)) {
                $("#emailError").text("Enter a valid email.");
                valid = false;
            }
            if (!/^[0-9]{10}$/.test(mobile)) {
                $("#mobileError").text("Mobile must be 10 digits.");
                valid = false;
            }
            if (password.length > 0 && password.length < 6) {
                $("#passwordError").text("Password must be at least 6 characters.");
                valid = false;
            }

            if (valid) {
                this.submit();
            }
        });
    });
</script>

<?php include '../includes/footer.php'; ?>