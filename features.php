<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>InnovaBridge Features</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f1f5f9;
      color: #1e293b;
    }
    header {
      background-color: #1e293b;
      color: white;
      padding: 1.5rem 1rem;
      text-align: center;
      position: relative;
    }
    .container {
      width: 90%;
      max-width: 1000px;
      margin: auto;
      padding: 2rem 0;
    }
    h1 {
      margin-bottom: 1rem;
      color: #0f172a;
      font-size: 2rem;
      text-align: center;
    }

    .feature-list {
      background: white;
      border-radius: 8px;
      padding: 2rem;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    .feature {
      margin-bottom: 1.5rem;
    }
    .feature h2 {
      color: #2563eb;
      margin-bottom: 0.5rem;
      font-size: 1.3rem;
    }
    .feature p {
      font-size: 0.95rem;
      color: #334155;
    }

    .btn, .btn-vol, .collab-btn, .events-btn {
      display: inline-block;
      margin-top: 0.8rem;
      padding: 0.5rem 1.2rem;
      background-color: #2563eb;
      color: white;
      text-decoration: none;
      border-radius: 5px;
      font-weight: bold;
      transition: background-color 0.3s ease;
    }
    .btn:hover, .btn-vol:hover, .collab-btn:hover, .events-btn:hover {
      background-color: #1e40af;
    }

    a.back {
      display: inline-block;
      margin-top: 2rem;
      padding: 0.7rem 1.3rem;
      background-color: #3b82f6;
      color: white;
      text-decoration: none;
      border-radius: 5px;
      font-weight: bold;
    }
    a.back:hover {
      background-color: #2563eb;
    }

    .top-buttons {
      position: absolute;
      top: 1.2rem;
      right: 1rem;
      display: flex;
      gap: 10px;
    }
  </style>
</head>
<body>
  <header>
    <h1>InnovaBridge - Our Dettails 

    </h1>
     <p>✉️ info@innovabridge.com</p>
    <div class="top-buttons">
      <a href="events.php" class="events-btn">Our Events</a>
      <a href="colab.php" class="collab-btn">Request for Collaboration</a>
    </div>
  </header>

  <div class="container">
    <div class="feature-list">

      <div class="feature">
        <h2>📝 Project Submission</h2>
        <p>Students can submit hardware, software, or research-based projects under categories with proper documentation and images.</p>
        <a href="project_submit.php" class="btn">Submit Project</a>
      </div>

      <div class="feature">
        <h2>📊 Voting System</h2>
        <p>Includes student and judge voting. Student vote counts as 0.5, judge vote as 2. Results are shown using dynamic charts.</p>
      </div>

      <div class="feature">
        <h2>👨‍⚖️ Judge Panel Login</h2>
        <p>Judges can log in, view projects, and provide scores or comments based on categories.</p>
        <a href="judge_login.php" class="btn">Judge Login</a>
      </div>

      <div class="feature">
        <h2>📈 Live Vote Chart</h2>
        <p>Real-time graphical representation of votes per project using bar or pie charts, updated automatically.</p>
      </div>

      <div class="feature">
        <h2>🎟️ E-Ticket Download (PDF)</h2>
        <p>Visitors can register and download an event entry ticket as a printable PDF.</p>
      </div>

      <div class="feature">
        <h2>🤝 Request for Collaboration</h2>
        <p>Industries or universities can send collaboration requests for promising projects.</p>
        <a href="colab.php" class="btn">Send Request</a>
      </div>

      <div class="feature">
        <h2>📊 Admin Analytics Dashboard</h2>
        <p>Admins can view statistics like submission count, most voted project, judges assigned, event attendance, and more.</p>
      </div>

      <div class="feature">
        <h2>🙋 Volunteer & Project Grooming</h2>
        <p>Students can apply as volunteers or join pre-event project grooming sessions to prepare for final showcasing.</p>
        <a href="grovol.php" class="btn-vol">Apply Now</a>
      </div>

    </div>

    <a href="companies.php" class="collab-btn">Our Companies</a>
    <a class="back" href="index.php">← Back to Home</a>
  </div>
</body>
</html>
