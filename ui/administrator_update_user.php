<?php
include('template.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update User</title>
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
        <h1>Update User</h1>
        <form id="updateUserForm">
            <input type="hidden" id="user_id" name="user_id">
            <div class="mb-3">
                <label for="first_name" class="form-label">First Name</label>
                <input type="text" class="form-control" id="first_name" name="first_name" required>
            </div>
            <div class="mb-3">
                <label for="last_name" class="form-label">Last Name</label>
                <input type="text" class="form-control" id="last_name" name="last_name" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="role" class="form-label">Role</label>
                <select class="form-select" id="role" name="role" required>
                    <option disabled selected="selected">Select a role</option>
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
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password">
                <small class="form-text text-muted">Leave blank to keep existing password</small>
            </div>
            <button type="submit" class="btn btn-primary">Update User</button>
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

            // Get user ID from URL
            const urlParams = new URLSearchParams(window.location.search);
            const userId = urlParams.get('id');
            if (!userId) {
                alert('Invalid user ID');
                window.location.href = 'administrator_user.php';
                return;
            }
            document.getElementById('user_id').value = userId;

            // Load existing user data
            async function loadUser() {
                try {
                    const response = await fetch(`../api/user.php?id=${userId}`, {
                        method: 'GET',
                        headers: headers
                    });

                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }

                    const result = await response.json();
                    
                    if (result.status !== 'success' || !result.data) {
                        throw new Error('Failed to load user data');
                    }

                    const user = result.data;
                    document.getElementById('first_name').value = user.first_name || '';
                    document.getElementById('last_name').value = user.last_name || '';
                    document.getElementById('email').value = user.email || '';
                    document.getElementById('role').value = user.role || 'student';

                    // If user is a student, show class field and populate classes
                    if (user.role === 'student') {
                        const classField = document.getElementById('classField');
                        const classSelect = document.getElementById('class');
                        classField.style.display = 'block';
                        
                        // Fetch and populate classes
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
                                        option.selected = classItem.id === user.class_id;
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

                } catch (error) {
                    console.error('Error loading user:', error);
                    alert('Failed to load user data. Please try again later.');
                }
            }

            // Handle form submission
            document.getElementById('updateUserForm').addEventListener('submit', async (e) => {
                e.preventDefault();
                
                const userId = document.getElementById('user_id').value;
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

                const requestData = {
                    id: userId,
                    first_name: firstName,
                    last_name: lastName,
                    email: email,
                    role: role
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

                // Only include password if it's provided
                if (password) {
                    requestData.password = password;
                }

                try {
                    const response = await fetch('../api/user.php', {
                        method: 'PUT',
                        headers: headers,
                        body: JSON.stringify(requestData)
                    });
                    
                    const result = await response.json();
                    if (result.status === 'success') {
                        alert('User updated successfully');
                        window.location.href = 'administrator_user.php';
                    } else {
                        alert('Error updating user: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('An error occurred while updating the user');
                }
            });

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

            // Initial load
            loadUser();
        })();
    </script>
</body>
</html>
