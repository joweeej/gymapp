FITLIFE GYM SIGNUP SYSTEM
Introduction
This project implements a simple gym signup system where users can register with their name and email. 
The system saves the new member into a MySQL database and also sends a welcome email using PHPMailer.
It also includes a page to display a numbered list of all registered gym members in ascending order.

.Files Implemented

signup.html

HTML form where users enter their name and email.

Sends the data to mail.php using POST.

db_connect.php

Contains the database connection code.

Creates a $conn object for MySQL queries.

mail.php

Handles the form submission.

Validates the email using filter_var().

Sanitizes inputs with $conn->real_escape_string().

Inserts the user into the gym_members table.

Sends a personalized welcome email with PHPMailer.

gymMembersList.php

Fetches all members from the database.

Displays them in a numbered ordered list in ascending order by name.

DATABASE SET-UP
My project uses database "gym_app"
with tables containing columns id, name, email.

SYSTEM-WORKFLOW
1.User opens signup.html

Fills in their name and email.

2.Form submits to mail.php

Validates email format.

3.Inserts member into gym_members table.

Sends a welcome email.

4.Data storage

Member is saved in MySQL (gym_members).

5.Viewing members

Visiting members.php shows a numbered ascending list of all registered members.
