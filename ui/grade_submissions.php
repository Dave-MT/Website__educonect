<?php
include('template.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grade Submissions</title>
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
    
    <div class="main-content">
        <div class="container-fluid mt-4">
            <h1>Submissions</h1>
            <div id="submissionsTable" class="table-responsive"></div>
        </div>
    </div>

    <!-- Grade Modal -->
    <div class="modal fade" id="gradeModal" tabindex="-1" aria-labelledby="gradeModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="gradeModalLabel">Grade Submission</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="gradeForm">
                        <div class="mb-3">
                            <label for="gradeInput" class="form-label">Grade</label>
                            <input type="number" class="form-control" id="gradeInput" min="0" max="100" required>
                        </div>
                        <div class="mb-3">
                            <label for="feedbackInput" class="form-label">Feedback</label>
                            <textarea class="form-control" id="feedbackInput" rows="3"></textarea>
                        </div>
                        <input type="hidden" id="submissionId">
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="saveGradeBtn">Save Grade</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Get assignment ID from URL
        const urlParams = new URLSearchParams(window.location.search);
        const assignmentId = urlParams.get('assignment_id');
        let currentSubmissionId = null;

        // Initialize modal
        const gradeModal = new bootstrap.Modal(document.getElementById('gradeModal'));
        const gradeForm = document.getElementById('gradeForm');
        const gradeInput = document.getElementById('gradeInput');
        const feedbackInput = document.getElementById('feedbackInput');
        const submissionIdInput = document.getElementById('submissionId');

        let submissionsData = []; // Store submissions data globally

        // Fetch and display submissions
        function loadSubmissions() {
            if (!assignmentId) {
                alert('Assignment ID is required');
                return;
            }

            fetch(`../api/assignment_submission.php?assignment_id=${assignmentId}`, {
                headers: {
                    'Authorization': `Bearer ${localStorage.getItem('token')}`
                }
            })
                .then(response => response.json())
                .then(data => {
                    submissionsData = data.data; // Store the data globally
                    const table = document.createElement('table');
                    table.className = 'table table-striped table-hover';
                    
                    // Create table header
                    const thead = document.createElement('thead');
                    const headerRow = document.createElement('tr');
                    ['Student Name', 'Submission Date', 'File', 'Status', 'Actions'].forEach(headerText => {
                        const th = document.createElement('th');
                        th.textContent = headerText;
                        headerRow.appendChild(th);
                    });
                    thead.appendChild(headerRow);
                    table.appendChild(thead);

                    // Create table body
                    const tbody = document.createElement('tbody');
                    data.data.forEach(submission => {
                        const row = document.createElement('tr');
                        
                        // Student Name
                        const studentCell = document.createElement('td');
                        studentCell.textContent = `${submission.first_name} ${submission.last_name}`;
                        row.appendChild(studentCell);

                        // Submission Date
                        const dateCell = document.createElement('td');
                        dateCell.textContent = new Date(submission.created_at).toLocaleString();
                        row.appendChild(dateCell);

                        // File
                        const fileCell = document.createElement('td');
                        if (submission.file_url) {
                            const fileLink = document.createElement('a');
                            fileLink.href = '../api/' + submission.file_url;
                            fileLink.textContent = 'Download';
                            fileLink.target = '_blank';
                            fileCell.appendChild(fileLink);
                        }
                        row.appendChild(fileCell);

                        // Status
                        const statusCell = document.createElement('td');
                        if (submission.status === 'not graded') {
                            statusCell.textContent = 'Not Graded';
                            statusCell.style.color = '#dc3545'; // Red color for not graded
                        } else {
                            statusCell.textContent = submission.grade;
                            statusCell.style.color = '#28a745'; // Green color for graded
                        }
                        row.appendChild(statusCell);

                        // Actions
                        const actionsCell = document.createElement('td');
                        const gradeButton = document.createElement('button');
                        gradeButton.className = 'btn btn-sm btn-primary';
                        
                        // Set button text based on status
                        if (submission.status === 'graded') {
                            gradeButton.textContent = 'Change Grade';
                        } else {
                            gradeButton.textContent = 'Grade';
                        }
                        
                        gradeButton.onclick = () => {
                            currentSubmissionId = submission.id;
                            gradeInput.value = submission.grade || '';
                            feedbackInput.value = submission.feedback || '';
                            gradeModal.show();
                        };
                        actionsCell.appendChild(gradeButton);
                        row.appendChild(actionsCell);

                        tbody.appendChild(row);
                    });
                    table.appendChild(tbody);

                    const tableContainer = document.getElementById('submissionsTable');
                    tableContainer.innerHTML = '';
                    tableContainer.appendChild(table);
                });
        }

        // Handle save grade button click
        document.getElementById('saveGradeBtn').addEventListener('click', () => {
            const grade = gradeInput.value;
            const feedback = feedbackInput.value;

            if (!grade) {
                alert('Please enter a grade');
                return;
            }

            // Get the current submission data to check for existing grade
            const currentSubmission = submissionsData.find(sub => sub.id === currentSubmissionId);
            console.log('Current Submission:', currentSubmission); // Debug statement
            const isUpdate = currentSubmission && currentSubmission.status === 'graded';
            
            // Always include all required fields
            const requestBody = {
                id: currentSubmission.grade_id || null, // Use grade_id from submission
                assignment_submission_id: currentSubmissionId,
                grade: grade,
                feedback: feedback
            };
            
            fetch('../api/grade.php', {
                method: isUpdate ? 'PUT' : 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${localStorage.getItem('token')}`
                },
                body: JSON.stringify(requestBody)
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    gradeModal.hide();
                    loadSubmissions();
                    alert('Grade saved successfully');
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to save grade');
            });
        });

        // Initial load
        loadSubmissions();
    </script>
</body>
</html>
