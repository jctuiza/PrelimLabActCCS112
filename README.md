===================================================================== <br />
TASK & EVENT MANAGER <br />
CCS112 - Application Development and Emerging Technologies <br />
PRELIM LAB ACTIVITY <br />
===================================================================== <br />

<br /> 1. PROJECT INFORMATION
---------------------------------------------------------------------
   Title            : Task & Event Manager <br />
   Domain           : Task or Event Manager <br />
   Database Name    : task_event_manager <br />
   Table Name       : tasks_events <br />
   Technologies     : PHP (PDO), MySQL, HTML5, Bootstrap 5, CSS3 <br />
   

<br /> 2. TEAM MEMBERS
---------------------------------------------------------------------
   Member A (CREATE & UPDATE)           : TUIZA, JOHN CEDRICK E. <br />
   Member B (READ & DELETE)             : RUSTRIA, JAMELLE CASANDRA A. <br />
   Member C (UI and Feedback)  : VALDEZ, MICHAEL ANGELO L. <br />
   
   Section   : 3IT-C <br />
   Professor : PROF. ALBERT ALFORJA <br />

<br /> 3. FEATURES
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

   UPDATE
   - Edit button on every record opens a pre-filled form for that record
   - An invalid/nonexistent id shows a "Record not found" message
   - The primary key is shown as read-only and cannot be changed
   - Server-side validation, then a prepared UPDATE ... WHERE id = :id
     
   DELETE
   - Delete button on every record opens a confirmation dialog
   - The id is sent with an HTML form using POST (a GET request deletes nothing)
   - The server validates the id, checks that the record exists, then runs a prepared DELETE ... WHERE id = :id

   UI AND FEEDBACK
   - Bootstrap layout that works on desktop and mobile
   - Navigation between the records page and the add-record form
   - Clear success and error alerts
