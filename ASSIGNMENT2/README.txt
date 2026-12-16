GREEN CAMPUS - ECO CHALLENGE REGISTRATION

Files:
1. index.php  - Registration form (HTML and PHP page)
2. style.css  - Website design
3. script.js  - JavaScript and jQuery validation
4. submit.php - Receives form data, validates it using PHP and displays it

HOW TO RUN USING XAMPP:
1. Install and open XAMPP.
2. Start Apache.
3. Copy the complete Green_Campus_Eco_Challenge folder into:
   C:\xampp\htdocs\
4. Open your browser and visit:
   http://localhost/Green_Campus_Eco_Challenge/

HOW IT WORKS:
1. Student enters name, USN, year, email and selects an eco activity.
2. JavaScript/jQuery checks the form in the browser.
3. The form sends the information to submit.php using POST.
4. PHP validates the details and displays the submitted information.
5. The student can print the displayed registration details.

NOTE:
This is a simple academic demonstration. It does not save registrations
to a database or send emails. Internet is needed to load the jQuery CDN
and Google Fonts; the form's PHP functionality runs locally through XAMPP.
