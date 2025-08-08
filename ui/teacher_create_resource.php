<?php
include('template.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Resource</title>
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
        <h1>Create New Resource</h1>
        <form id="createResourceForm" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" id="title" name="title" required>
            </div>
            <div class="mb-3">
                <label for="class_id" class="form-label">Class</label>
                <select class="form-select" id="class_id" name="class_id" required>
                    <!-- Class options will be populated by JavaScript -->
                </select>
            </div>
            <div class="mb-3">
                <label for="file" class="form-label">Resource File</label>
                <input type="file" class="form-control" id="file" name="file" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.jpg,.png,.zip" required>
            </div>
            <button type="submit" class="btn btn-primary">Create Resource</button>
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

            // Fetch and populate class options
            async function loadClasses() {
                const classSelect = document.getElementById('class_id');
                classSelect.innerHTML = '<option value="">Loading classes...</option>';
                
                try {
                    console.log('Fetching classes from API...');
                    const response = await fetch('../api/classes.php', {
                        method: 'GET',
                        headers: headers
                    });

                    console.log('API response status:', response.status);
                    
                    if (!response.ok) {
                        if (response.status === 401) {
                            alert('Session expired. Please log in again.');
                            window.location.href = 'login.html';
                            return;
                        }
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }

                    const result = await response.json();
                    console.log('API response data:', result);
                    
                    if (!result) {
                        console.error('No response data received');
                        throw new Error('No response data received from server');
                    }
                    if (result.status !== 'success') {
                        console.error('API returned error status:', result.status);
                        throw new Error(`API error: ${result.message || 'Unknown error'}`);
                    }
                    if (!Array.isArray(result.data)) {
                        console.error('Invalid data format:', typeof result.data);
                        throw new Error('Invalid data format from server');
                    }
                    
                    const classes = result.data;
                    console.log('Classes data:', classes);

                    classSelect.innerHTML = '<option value="">Select a class</option>';
                    classes.forEach(cls => {
                        try {
                            const option = document.createElement('option');
                            option.value = cls.id || cls.class_id || cls.value;
                            option.textContent = cls.name || cls.class_name || cls.label || 'Unnamed Class';
                            classSelect.appendChild(option);
                        } catch (error) {
                            console.error('Error creating option:', error);
                        }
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

            // Handle form submission
            document.getElementById('createResourceForm').addEventListener('submit', async (e) => {
                e.preventDefault();
                
                // Get form elements
                const title = document.getElementById('title').value.trim();
                const classId = document.getElementById('class_id').value;
                const file = document.getElementById('file').files[0];

                // Validate required fields
                if (!title) {
                    alert('Please enter a title');
                    return;
                }
                if (!classId) {
                    alert('Please select a class');
                    return;
                }
                if (!file) {
                    alert('Please select a file');
                    return;
                }

                // Create FormData object
                const formData = new FormData();
                formData.append('title', title);
                formData.append('class_id', classId);
                formData.append('file', file);
                formData.append('uploaded_by', userId);

                try {
                    const response = await fetch('../api/resource.php', {
                        method: 'POST',
                        headers: {
                            'Authorization': `Bearer ${token}`
                        },
                        body: formData
                    });
                
                    const result = await response.json();
                    if (result.status === 'success') {
                        alert('Resource created successfully');
                        window.location.href = 'teacher_resource.php';
                    } else {
                        alert('Error creating resource: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('An error occurred while creating the resource');
                }
            });

            // Initial load
            loadClasses();
        })();
    </script>
</body>
</html>
