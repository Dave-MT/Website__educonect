<?php include 'template.php'; ?>
<div class="content">
  <h1>Submit Assignment</h1>
  
  <div id="loading" style="display: none;">
    <div class="spinner"></div>
    <p>Submitting assignment...</p>
  </div>

  <div id="submission-form">
    <form id="assignment-submission-form" enctype="multipart/form-data">
      <input type="hidden" id="assignment_id" name="assignment_id">
      <input type="hidden" id="user_id" name="user_id">
      
      <div class="form-group">
        <label for="file">Upload your assignment:</label>
        <input type="file" id="file" name="file" required accept=".pdf,.doc,.docx">
        <small class="form-text">Allowed formats: PDF, Word (max 5MB)</small>
      </div>

      <button type="submit" class="btn btn-primary">Submit Assignment</button>
    </form>
  </div>

  <div id="message" class="mt-3" style="display: none;"></div>

  <style>
    .form-group {
      margin-bottom: 1rem;
    }
    
    label {
      display: block;
      margin-bottom: 0.5rem;
    }
    
    input[type="file"] {
      display: block;
      padding: 0.5rem;
      border: 1px solid #ddd;
      border-radius: 4px;
    }
    
    .btn {
      padding: 0.5rem 1rem;
      background-color: #007bff;
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }
    
    .btn:hover {
      background-color: #0056b3;
    }
    
    #message {
      padding: 1rem;
      border-radius: 4px;
    }
    
    .success {
      background-color: #d4edda;
      border-color: #c3e6cb;
      color: #155724;
    }
    
    .error {
      background-color: #f8d7da;
      border-color: #f5c6cb;
      color: #721c24;
    }
  </style>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Get assignment ID from URL
      const urlParams = new URLSearchParams(window.location.search);
      const assignmentId = urlParams.get('id');
      document.getElementById('assignment_id').value = assignmentId;

      // Get user ID from token
      const token = localStorage.getItem('token');
      try {
        const payload = JSON.parse(atob(token.split('.')[1]));
        console.log('Token payload:', payload); // Debug logging
        
        // Get user ID from known field
        const userId = parseInt(payload.id);
        if (isNaN(userId) || userId <= 0) {
          throw new Error('Invalid user ID in token');
        }
        document.getElementById('user_id').value = userId;
      } catch (error) {
        console.error('Error parsing token:', error);
        alert('Failed to get user information. Please log in again.');
        window.location.href = 'login.html';
      }

      // Handle form submission
      const form = document.getElementById('assignment-submission-form');
      const loading = document.getElementById('loading');
      const message = document.getElementById('message');
      const submissionForm = document.getElementById('submission-form');

      form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        loading.style.display = 'block';
        submissionForm.style.display = 'none';
        message.style.display = 'none';

        const formData = new FormData(form);
        const token = localStorage.getItem('token');

        try {
          const response = await fetch('/educonnect/api/assignment_submission.php', {
            method: 'POST',
            headers: {
              'Authorization': `Bearer ${token}`
            },
            body: formData
          });

          const data = await response.json();

          if (data.status === 'success') {
            message.className = 'success';
            message.textContent = 'Assignment submitted successfully!';
          } else {
            message.className = 'error';
            message.textContent = data.message || 'Failed to submit assignment';
          }
        } catch (error) {
          message.className = 'error';
          message.textContent = 'An error occurred while submitting the assignment';
          console.error('Submission error:', error);
        } finally {
          loading.style.display = 'none';
          message.style.display = 'block';
        }
      });
    });
  </script>
</div>
