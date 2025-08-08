<?php
include('template.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create User</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
    <style>
        .main-content {
            margin-left: 280px; /* Match sidebar width */
            padding: 20px;
            overflow-x: auto;
        }
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding: 10px;
            }
        }
    </style>
    <div class="main-content mt-4">
        <h1>Create New User</h1>
        <form id="createUserForm">
            <div class="mb-3">
                <label for="first_name" class="form-label">First Name</label>
                <input type="text" class="form-control" id="first_name" name="first_name" required>
            </div>
            <div class="mb-3">
                <label for="last_name" class="form-label">Last Name</label>
                <input type="text" class="form-control" id="last_name" name="last_name" required>
            </div>
            <div class="mb-3">
                <label for="role" class="form-label">Role</label>
                <select class="form-select" id="role" name="role" required>
                    <option  disabled selected="selected">Select a role</option>
                    <option value="student">Student</option>
                    <option value="teacher">Teacher</option>
                    <option value="administrator">Administrator</option>
                </select>
            </div>
            <div class="mb-3" id="classField" style="display: none;">
                <label for="class" class="form-label">Class</label>
                <select class="form-select" id="class" name="class">
                    <option value="" disabled selected>Select a class</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary">Create User</button>
            <a href="administrator_user.php" class="btn btn-secondary">Back to List</a>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function() {
            // Get and validate token
            const token = localStorage.getItem('token');
            if (!token || typeof token !== 'string' || token.split('.').length !== 3) {
                alert('Invalid or expired session. Please login again.');
                window.location.href = '/login.html';
                return;
            }

            // Verify token is properly formatted
            try {
                const tokenParts = token.split('.');
                const payload = JSON.parse(atob(tokenParts[1]));
                if (!payload?.id || !payload?.role) {
                    throw new Error('Invalid token payload');
                }
            } catch (error) {
                console.error('Token validation error:', error);
                alert('Invalid session token. Please login again.');
                window.location.href = '/login.html';
                return;
            }

            const headers = {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json'
            };

            // Handle form submission
            document.getElementById('createUserForm').addEventListener('submit', async (e) => {
                e.preventDefault();
                
                // Get form data
                const firstName = document.getElementById('first_name').value.trim();
                const lastName = document.getElementById('last_name').value.trim();
                const email = document.getElementById('email').value.trim();
                const role = document.getElementById('role').value;
                const password = document.getElementById('password').value;

                // Validate required fields
                if (!firstName) {
                    alert('Please enter a first name');
                    return;
                }
                if (!lastName) {
                    alert('Please enter a last name');
                    return;
                }
                if (!email) {
                    alert('Please enter an email');
                    return;
                }
                if (!role) {
                    alert('Please select a role');
                    return;
                }
                if (!password) {
                    alert('Please enter a password');
                    return;
                }

                const requestData = {
                    first_name: firstName,
                    last_name: lastName,
                    email: email,
                    role: role,
                    password: password
                };

                // Add class_id if role is student
                if (role === 'student') {
                    const classId = document.getElementById('class').value;
                    if (!classId) {
                        alert('Please select a class for the student');
                        return;
                    }
                    requestData.class = classId;
                }

                try {
                    const response = await fetch('../api/user.php', {
                        method: 'POST',
                        headers: headers,
                        body: JSON.stringify(requestData)
                    });
                    
                    const result = await response.json();
                    if (result.status === 'success') {
                        alert('User created successfully');
                        window.location.href = 'administrator_user.php';
                    } else {
                        alert('Error creating user: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('An error occurred while creating the user');
                }
            });
        })();

        // Handle role change to show/hide class field
        document.getElementById('role').addEventListener('change', function() {
            const classField = document.getElementById('classField');
            const classSelect = document.getElementById('class');
            
            if (this.value === 'student') {
                classField.style.display = 'block';
                
                // Fetch classes if not already loaded
                if (classSelect.options.length === 1) {
                    fetch('../api/classes.php')
                        .then(response => response.json())
                        .then(data => {
                            if (data.status === 'success') {
                                // Clear existing options except the first
                                classSelect.innerHTML = '<option value="" disabled selected>Select a class</option>';
                                
                                // Add new options
                                data.data.forEach(classItem => {
                                    const option = document.createElement('option');
                                    option.value = classItem.id;
                                    option.textContent = classItem.class_name;
                                    classSelect.appendChild(option);
                                });
                            } else {
                                console.error('Failed to fetch classes:', data.message);
                            }
                        })
                        .catch(error => {
                            console.error('Error fetching classes:', error);
                        });
                }
            } else {
                classField.style.display = 'none';
            }
        });
    </script>
</body>
</html>
