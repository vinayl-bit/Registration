# StudentConnect – Online Application / Registration Form

A complete end-to-end college programming assignment built using **HTML, CSS, JavaScript, jQuery and PHP**.

## Features
- Responsive online application form.
- Applicant name, email, phone, date of birth, gender, programme, qualification and address.
- JavaScript/jQuery client-side validation.
- PHP server-side validation and HTML-safe output.
- On successful submission, PHP displays the submitted information in a styled confirmation page.
- A **Print application** button opens the browser print dialog; print styling hides navigation and action buttons.
- Error page with a link back to the form.
- No database required for this assignment. Submitted information is displayed for the current request and is not stored.

## Project structure
```text
online_registration_app/
├── index.php       # Registration form (HTML + PHP date)
├── submit.php      # PHP validation and success display
├── style.css       # Responsive styling
├── script.js       # JavaScript and jQuery validation
└── README.md       # Setup and hosting instructions
```

## Run locally on Windows (XAMPP)
1. Download and install **XAMPP**.
2. Start **Apache** from the XAMPP Control Panel.
3. Extract this ZIP file.
4. Copy the `online_registration_app` folder into `C:\\xampp\\htdocs\\`.
5. Open this URL in your browser: `http://localhost/online_registration_app/`.
6. Fill in the form and click **Submit application**. The PHP page displays the submitted details.

> Important: Do not open `index.php` by double-clicking it. PHP must run through a PHP-enabled web server such as XAMPP.

## Host online (Render – PHP web service)
This project can be hosted on a PHP-capable cloud host. One straightforward option is Render using a Docker web service.

1. Create a GitHub account (if you do not have one).
2. Create a new GitHub repository, for example `online-registration-app`.
3. Upload the files and folders from this project to the repository root. Do not upload the ZIP file inside the repository; upload the extracted project files.
4. Create a file named `Dockerfile` in the repository root with the following content:

```dockerfile
FROM php:8.2-apache
COPY . /var/www/html/
EXPOSE 80
```

5. Push/commit the Dockerfile to GitHub.
6. Sign in to Render and choose **New + → Web Service**.
7. Connect your GitHub repository.
8. Select **Docker** as the runtime/environment and create the web service.
9. Wait for the deployment to finish, then open the `onrender.com` URL shown in the Render dashboard.
10. Test the form by submitting sample information.

Cloud providers can change their free-tier and deployment policies. Check the current plan and service requirements before deploying.

## Technologies used
| Technology | Purpose |
|---|---|
| HTML5 | Form structure and fields |
| CSS3 | Layout, colors and responsive design |
| JavaScript | Input handling |
| jQuery | Client-side validation and user interaction |
| PHP | Server-side validation and displaying submitted details |
| Apache / Render | Running and hosting the PHP application |

## Assignment flow
1. User opens the registration page.
2. User enters application details.
3. JavaScript and jQuery validate the fields in the browser.
4. The browser sends the form data to `submit.php` using POST.
5. PHP validates the data again on the server.
6. If valid, PHP displays a formatted success page with the submitted details. Otherwise, it displays validation errors.

## Suggested demonstration
- Show the registration form in the browser.
- Submit it with missing or invalid information to demonstrate validation.
- Enter valid details and submit.
- Show the successful application summary.
- Explain that jQuery validates the form in the browser while PHP validates it on the server.
