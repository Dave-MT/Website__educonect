<?php
include('template.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Assignment</title>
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
        <h1>Update Assignment</h1>
        <form id="updateAssignmentForm" enctype="multipart/form-data">
            <input type="hidden" id="assignment_id" name="assignment_id">
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" id="title" name="title" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label for="class_id" class="form-label">Class</label>
                <select class="form-select" id="class_id" name="class_id" required>
                    <!-- Class options will be populated by JavaScript -->
                </select>
            </div>
            <div class="mb-3">
                <label for="deadline" class="form-label">Deadline</label>
                <input type="datetime-local" class="form-control" id="deadline" name="deadline" required>
            </div>
            <div class="mb-3">
                <label for="file" class="form-label">Assignment File</label>
                <input type="file" class="form-control" id="file" name="file" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.jpg,.png,.zip">
                <small class="form-text text-muted">Leave blank to keep existing file</small>
            </div>
            <button type="submit" class="btn btn-primary">Update Assignment</button>
            <a href="teacher_assignment.php" class="btn btn-secondary">Back to List</a>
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

            // Get assignment ID from URL
            const urlParams = new URLSearchParams(window.location.search);
            const assignmentId = urlParams.get('id');
            if (!assignmentId) {
                alert('Invalid assignment ID');
                window.location.href = 'teacher_assignment.php';
                return;
            }
            document.getElementById('assignment_id').value = assignmentId;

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

            // Load existing assignment data
            async function loadAssignment() {
                try {
                    const response = await fetch(`../api/assignment.php?id=${assignmentId}`, {
                        method: 'GET',
                        headers: headers
                    });

                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }

                    const result = await response.json();
                    
                    if (result.status !== 'success' || !result.data) {
                        throw new Error('Failed to load assignment data');
                    }

                    const assignment = result.data;
                    document.getElementById('title').value = assignment.title || '';
                    document.getElementById('description').value = assignment.description || '';
                    document.getElementById('class_id').value = assignment.class_id || '';
                    
                    // Safely handle deadline value
                    const deadline = assignment.deadline ? 
                        assignment.deadline.replace(' ', 'T') : 
                        new Date(Date.now() + 7 * 24 * 60 * 60 * 1000).toISOString().slice(0, 16);
                    document.getElementById('deadline').value = deadline;

                } catch (error) {
                    console.error('Error loading assignment:', error);
                    alert('Failed to load assignment data. Please try again later.');
                }
            }

            // Handle form submission
            document.getElementById('updateAssignmentForm').addEventListener('submit', async (e) => {
                e.preventDefault();
                
                const assignmentId = document.getElementById('assignment_id').value;
                const title = document.getElementById('title').value.trim();
                const description = document.getElementById('description').value.trim();
                const classId = document.getElementById('class_id').value;
                const deadline = document.getElementById('deadline').value;
                const file = document.getElementById('file').files[0];

                // Validate required fields
                if (!title) {
                    alert('Please enter a title');
                    return;
                }
                if (!description) {
                    alert('Please enter a description');
                    return;
                }
                if (!classId) {
                    alert('Please select a class');
                    return;
                }
                if (!deadline) {
                    alert('Please select a deadline');
                    return;
                }

                const formData = new FormData();
                formData.append('id', assignmentId);
                formData.append('title', title);
                formData.append('description', description);
                formData.append('teacher_id', userId);
                formData.append('class_id', classId);
                formData.append('deadline', deadline);
                if (file) {
                    formData.append('file', file);
                }
                await submitUpdate(formData);
            });

            async function submitUpdate(formData) {
                try {
                    // Convert FormData to JSON
                    const jsonData = {
                        id: formData.get('id'),
                        title: formData.get('title'),
                        description: formData.get('description'),
                        teacher_id: formData.get('teacher_id'),
                        class_id: formData.get('class_id'),
                        deadline: formData.get('deadline')
                    };

                    const response = await fetch('../api/assignment.php', {
                        method: 'PUT',
                        headers: {
                            'Authorization': `Bearer ${token}`,
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(jsonData)
                    });
                    
                    const result = await response.json();
                    if (result.status === 'success') {
                        alert('Assignment updated successfully');
                        window.location.href = 'teacher_assignment.php';
                    } else {
                        alert('Error updating assignment: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('An error occurred while updating the assignment');
                }
            }

            // Initial load
            loadClasses();
            loadAssignment();
        })();
    </script>
</body>
</html>
