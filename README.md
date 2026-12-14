=====================================================================
  TASK & EVENT MANAGER
  CCS112 - Application Development and Emerging Technologies
  PRELIM LAB ACTIVITY
=====================================================================

1. PROJECT INFORMATION
---------------------------------------------------------------------
Title            : Task & Event Manager
Domain           : Task or Event Manager
Database Name    : task_event_manager
Table Name       : tasks_events
Technologies     : PHP (PDO), MySQL, HTML5, Bootstrap 5, CSS3

GitHub Repo      : [paste repository link]
GitHub Live Link : [paste live link]


2. TEAM MEMBERS
---------------------------------------------------------------------
Member A (CREATE & UPDATE)           : TUIZA, JOHN CEDRICK E.
Member B (READ & DELETE)             : RUSTRIA, JAMELLE CASANDRA A.
Member C (UI and Feedback)  : VALDEZ, MICHAEL ANGELO L.

Section   : 3IT-C
Professor : SIR ALBERT ALFORJA


3. FEATURES
---------------------------------------------------------------------
CREATE
  - Add a new task or event through a labeled form
  - Server-side validation for required fields, date, time, and dropdown values
  - Records saved using PDO prepared statements
  - Success message shown after saving

READ
  - Displays all saved records in a responsive table
  - Shows "No records found." when the table is empty
  - All output is escaped with htmlspecialchars() to prevent XSS

UI AND FEEDBACK
  - Bootstrap layout that works on desktop and mobile
  - Navigation between the records page and the add-record form
  - Clear success and error alerts
