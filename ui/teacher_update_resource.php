<?php
include('template.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Resource</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        .main-content {
            margin-left: 280px;
            padding: 20px;
            overflow-x: auto;
        }
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding: 10px;
            }
        }
        .invalid-feedback {
            display: block;
        }
    </style>
</head>
<body>
    <div class="main-content mt-4">
        <h1>Update Resource</h1>
        <form id="updateResourceForm" novalidate>
            <input type="hidden" id="id" name="id">
            
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" id="title" name="title" required>
                <div class="invalid-feedback">Please provide a title</div>
            </div>
            
            <div class="mb-3">
                <label for="class_id" class="form-label">Class</label>
                <select class="form-select" id="class_id" name="class_id" required>
                    <option value="">Loading classes...</option>
                </select>
                <div class="invalid-feedback">Please select a class</div>
            </div>
            
            <button type="submit" class="btn btn-primary">Update Resource</button>
            <a href="teacher_resource.php" class="btn btn-secondary">Back to List</a>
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

            let userId = null;
            let userRole = 'teacher'; // Default role for this page
            
            try {
                // Attempt to parse token payload if possible
                const tokenParts = token.split('.');
                if (tokenParts.length === 3) {
                    try {
                        const payload = JSON.parse(atob(tokenParts[1]));
                        if (payload?.id) {
                            userId = parseInt(payload.id);
                        }
                        if (payload?.role) {
                            userRole = payload.role;
                        }
                    } catch (e) {
                        console.warn('Token payload parsing failed, using basic auth');
                    }
                }

                // Fallback to localStorage if token parsing fails
                if (!userId) {
                    const storedUser = JSON.parse(localStorage.getItem('user') || '{}');
                    userId = parseInt(storedUser.id);
                }

                if (isNaN(userId) || userId <= 0) {
                    throw new Error('Invalid user ID');
                }
            } catch (error) {
                console.error('Authentication error:', error);
                alert('Session error. Please log in again.');
                window.location.href = '/login.html';
                return;
            }

            const headers = {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json'
            };

            // Get resource ID from URL
            const urlParams = new URLSearchParams(window.location.search);
            const resourceId = urlParams.get('id');
            if (!resourceId) {
                alert('Invalid resource ID');
                window.location.href = 'teacher_resource.php';
                return;
            }
            document.getElementById('id').value = resourceId;

            // Fetch and populate class options
            async function loadClasses() {
                const classSelect = document.getElementById('class_id');
                classSelect.innerHTML = '<option value="">Loading classes...</option>';
                
                try {
                    const response = await fetch('../api/classes.php', {
                        method: 'GET',
                        headers: headers
                    });

                    if (!response.ok) {
                        if (response.status === 401) {
                            alert('Session expired. Please log in again.');
                            window.location.href = 'login.html';
                            return;
                        }
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }

                    const result = await response.json();
                    
                    if (!result || result.status !== 'success' || !Array.isArray(result.data)) {
                        throw new Error('Invalid data format from server');
                    }
                    
                    const classes = result.data;
                    classSelect.innerHTML = '<option value="">Select a class</option>';
                    classes.forEach(cls => {
                        const option = document.createElement('option');
                        option.value = cls.id || cls.class_id || cls.value;
                        option.textContent = cls.name || cls.class_name || cls.label || 'Unnamed Class';
                        classSelect.appendChild(option);
                    });

                    if (classes.length === 0) {
                        classSelect.innerHTML = '<option value="">No classes available</option>';
                    }

                } catch (error) {
                    console.error('Error loading classes:', error);
                    classSelect.innerHTML = '<option value="">Error loading classes. Please try again later.</option>';
                    alert('Failed to load classes. Please refresh the page or contact support if the issue persists.');
                }
            }

            // Load existing resource data
            async function loadResource() {
                try {
                    const response = await fetch(`../api/resource.php?id=${resourceId}`, {
                        method: 'GET',
                        headers: headers
                    });

                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }

                    const result = await response.json();
                    
                    if (result.status !== 'success' || !result.data) {
                        throw new Error('Failed to load resource data');
                    }

                    const resource = result.data;
                    document.getElementById('title').value = resource.title || '';
                    document.getElementById('class_id').value = resource.class_id || '';

                } catch (error) {
                    console.error('Error loading resource:', error);
                    alert('Failed to load resource data. Please try again later.');
                }
            }

            // Handle form submission
            document.getElementById('updateResourceForm').addEventListener('submit', async (e) => {
                e.preventDefault();
                
                const form = e.target;
                form.classList.add('was-validated');
                
                // Clear previous validation states
                document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
                
                // Validate required fields
                const title = document.getElementById('title').value.trim();
                const classId = document.getElementById('class_id').value;
                
                let isValid = true;
                
                if (!title) {
                    document.getElementById('title').classList.add('is-invalid');
                    isValid = false;
                }
                
                if (!classId) {
                    document.getElementById('class_id').classList.add('is-invalid');
                    isValid = false;
                }
                
                if (!isValid) {
                    alert('Please fill out all required fields');
                    return;
                }

                try {
                    const data = {
                        id: resourceId,
                        title: title,
                        class_id: classId,
                        uploaded_by: userId
                    };

                    // Send the update request with JSON data
                    const response = await fetch('../api/resource.php', {
                        method: 'PUT',
                        headers: headers,
                        body: JSON.stringify(data)
                    });
                    
                    const result = await response.json();

                    if (result.status === 'success') {
                        alert('Resource updated successfully');
                        window.location.href = 'teacher_resource.php';
                    } else {
                        alert('Error updating resource: ' + (result.message || 'Unknown error'));
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('An error occurred while updating the resource');
                }
            });

            // Initial load
            loadClasses();
            loadResource();
        })();
    </script>
</body>
</html>
