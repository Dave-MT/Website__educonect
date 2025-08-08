<?php include 'template.php'; ?>
<div class="content">
  <h1>Student Assignments</h1>
  
  <!-- Loading Spinner -->
  <div id="loading" class="loading-spinner">
    <div class="spinner"></div>
    <p>Loading assignments...</p>
  </div>

  <!-- Assignments Table -->
  <div id="assignments-table" style="display: none;">
    <table>
      <thead>
        <tr>
          <th>Title</th>
          <th>Description</th>
          <th>Deadline</th>
          <th>File</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody id="assignments-body">
        <!-- Rows will be populated by JavaScript -->
      </tbody>
    </table>
  </div>

  <!-- Error Message -->
  <div id="error-message" class="error" style="display: none;"></div>

  <style>
    .loading-spinner {
      text-align: center;
      margin: 20px 0;
    }
    
    .spinner {
      border: 4px solid #f3f3f3;
      border-top: 4px solid #3498db;
      border-radius: 50%;
      width: 40px;
      height: 40px;
      animation: spin 1s linear infinite;
      margin: 0 auto 10px;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }

    th, td {
      padding: 12px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }

    th {
      background-color: #f4f4f4;
    }

    .file-link {
      color: #007bff;
      text-decoration: none;
    }

    .file-link:hover {
      text-decoration: underline;
    }

    .error {
      color: #dc3545;
      margin-top: 20px;
      padding: 10px;
      background-color: #f8d7da;
      border: 1px solid #f5c6cb;
      border-radius: 4px;
    }

    @media (max-width: 768px) {
      table {
        display: block;
        overflow-x: auto;
        white-space: nowrap;
      }
    }
  </style>

  <script>
    // Check for token on page load
    if (!localStorage.getItem('token')) {
      window.location.href = 'login.php';
    }

    // Activate appropriate sidebar based on role
    const role = localStorage.getItem('role')?.toLowerCase();
    if (role) {
      const sidebar = document.querySelector(`[data-role="${role}"]`);
      if (sidebar) {
        sidebar.classList.add('active');
      }
    }

    document.addEventListener('DOMContentLoaded', function() {
      const loading = document.getElementById('loading');
      const table = document.getElementById('assignments-table');
      const errorMessage = document.getElementById('error-message');
      const assignmentsBody = document.getElementById('assignments-body');

      async function fetchAssignments() {
        const token = localStorage.getItem('token');
        let userId = null;

        try {
          // Parse JWT token to get user ID
          const payload = JSON.parse(atob(token.split('.')[1]));
          console.log('Token payload:', payload);
          
          // Get user ID from token
          userId = parseInt(payload.id);
          if (isNaN(userId) || userId <= 0) {
            throw new Error('Invalid user ID in token');
          }
        } catch (error) {
          console.error('Error parsing token:', error);
          errorMessage.textContent = 'Failed to get user information. Please log in again.';
          errorMessage.style.display = 'block';
          loading.style.display = 'none';
          return;
        }

        try {
          console.log('Fetching assignments for user:', userId);
          const response = await fetch(`/educonnect/api/assignment.php?user_id=${userId}`, {
            headers: {
              'Authorization': `Bearer ${token}`,
              'Accept': 'application/json'
            }
          });
          
          // First get the raw response text for debugging
          const responseText = await response.text();
          console.log('Raw API response:', responseText);
          
          if (!response.ok) {
            // Try to parse error as JSON, fallback to text if fails
            try {
              const errorData = JSON.parse(responseText);
              throw new Error(errorData.message || `HTTP error! status: ${response.status}`);
            } catch (e) {
              throw new Error(responseText || `HTTP error! status: ${response.status}`);
            }
          }

          // Parse JSON and validate structure
          let data;
          try {
            data = JSON.parse(responseText);
            if (!data || typeof data !== 'object' || !('status' in data)) {
              throw new Error('Invalid API response structure');
            }
          } catch (e) {
            console.error('Failed to parse JSON:', e);
            console.error('Response text:', responseText);
            throw new Error('Failed to parse API response');
          }
          
          if (data.status === 'success') {
            // Clear existing rows
            assignmentsBody.innerHTML = '';

            // Populate table with assignments
            data.data.forEach(assignment => {
              const row = document.createElement('tr');
              
              // Title
              const titleCell = document.createElement('td');
              titleCell.textContent = assignment.title;
              row.appendChild(titleCell);

              // Description
              const descCell = document.createElement('td');
              descCell.textContent = assignment.description;
              row.appendChild(descCell);

              // Deadline
              const deadlineCell = document.createElement('td');
              deadlineCell.textContent = new Date(assignment.deadline).toLocaleString();
              row.appendChild(deadlineCell);

              // File
              const fileCell = document.createElement('td');
              if (assignment.file) {
                const fileLink = document.createElement('a');
                fileLink.href = '../api/' + assignment.file.replace('api/', '');
                fileLink.textContent = 'Download';
                fileLink.className = 'file-link';
                fileLink.target = '_blank';
                fileCell.appendChild(fileLink);
              } else {
                fileCell.textContent = 'No file';
              }
              row.appendChild(fileCell);

              // Actions
              const actionsCell = document.createElement('td');
              if (assignment.status === 'submitted') {
                actionsCell.textContent = 'Submitted';
              } else {
                const submitButton = document.createElement('a');
                submitButton.href = `/educonnect/ui/submit_assignment.php?id=${assignment.id}`;
                submitButton.className = 'btn btn-primary';
                submitButton.textContent = 'Submit';
                actionsCell.appendChild(submitButton);
              }
              row.appendChild(actionsCell);

              assignmentsBody.appendChild(row);
            });

            // Show table and hide loading
            table.style.display = 'block';
            loading.style.display = 'none';
          } else {
            throw new Error(data.message || 'Failed to load assignments');
          }
        } catch (error) {
          // Show error message
          loading.style.display = 'none';
          errorMessage.textContent = error.message;
          errorMessage.style.display = 'block';
          console.error('Error fetching assignments:', error);
        }
      }

      // Initial fetch
      fetchAssignments();
    });
  </script>
</div>
