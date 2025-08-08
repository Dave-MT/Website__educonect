<?php include 'template.php'; ?>
<div class="content">
  <h1>Check Grades</h1>
  
  <!-- Loading Spinner -->
  <div id="loading" class="loading-spinner">
    <div class="spinner"></div>
    <p>Loading grades...</p>
  </div>

  <!-- Grades Table -->
  <div id="grades-table" style="display: none;">
    <table>
      <thead>
        <tr>
          <th>Assignment</th>
          <th>Grade</th>
          <th>Feedback</th>
          <th>Submitted At</th>
          <th>Graded At</th>
          <th>Submission</th>
        </tr>
      </thead>
      <tbody id="grades-body">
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
    document.addEventListener('DOMContentLoaded', function() {
      const loading = document.getElementById('loading');
      const table = document.getElementById('grades-table');
      const errorMessage = document.getElementById('error-message');
      const gradesBody = document.getElementById('grades-body');

      async function fetchGrades() {
        const token = localStorage.getItem('token');
        let userId = null;

        try {
          // Parse JWT token to get user ID
          const payload = JSON.parse(atob(token.split('.')[1]));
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
          const response = await fetch(`/educonnect/api/check_grades.php?user_id=${userId}`, {
            headers: {
              'Authorization': `Bearer ${token}`,
              'Accept': 'application/json'
            }
          });
          
          const responseText = await response.text();
          console.log('Raw API response:', responseText);
          
          if (!response.ok) {
            try {
              const errorData = JSON.parse(responseText);
              throw new Error(errorData.message || `HTTP error! status: ${response.status}`);
            } catch (e) {
              throw new Error(responseText || `HTTP error! status: ${response.status}`);
            }
          }

          const data = JSON.parse(responseText);
          
          if (data.status === 'success') {
            gradesBody.innerHTML = '';

            data.data.forEach(grade => {
              const row = document.createElement('tr');
              
              // Assignment Title
              const titleCell = document.createElement('td');
              titleCell.textContent = grade.assignment_title;
              row.appendChild(titleCell);

              // Grade
              const gradeCell = document.createElement('td');
              gradeCell.textContent = grade.grade || 'Not graded';
              row.appendChild(gradeCell);

              // Feedback
              const feedbackCell = document.createElement('td');
              feedbackCell.textContent = grade.feedback || 'No feedback';
              row.appendChild(feedbackCell);

              // Submitted At
              const submittedCell = document.createElement('td');
              submittedCell.textContent = new Date(grade.submission_created_at).toLocaleString();
              row.appendChild(submittedCell);

              // Graded At
              const gradedCell = document.createElement('td');
              gradedCell.textContent = grade.grade_created_at ? new Date(grade.grade_created_at).toLocaleString() : 'Not graded';
              row.appendChild(gradedCell);

              // Submission File
              const fileCell = document.createElement('td');
              if (grade.submission_file) {
                const fileLink = document.createElement('a');
                fileLink.href = '/educonnect/api/uploads/' + grade.submission_file.split('/').pop();
                fileLink.textContent = 'View Submission';
                fileLink.className = 'file-link';
                fileLink.target = '_blank';
                fileCell.appendChild(fileLink);
              } else {
                fileCell.textContent = 'No file';
              }
              row.appendChild(fileCell);

              gradesBody.appendChild(row);
            });

            table.style.display = 'block';
            loading.style.display = 'none';
          } else {
            throw new Error(data.message || 'Failed to load grades');
          }
        } catch (error) {
          loading.style.display = 'none';
          errorMessage.textContent = error.message;
          errorMessage.style.display = 'block';
          console.error('Error fetching grades:', error);
        }
      }

      // Initial fetch
      fetchGrades();
    });
  </script>
</div>
