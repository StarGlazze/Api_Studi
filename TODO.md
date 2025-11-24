# TODO: Fix Email Configuration and Errors

## Steps to Complete

-   [ ] Update AuthController to dispatch SendWelcomeEmail job after user registration with user data as array.
-   [ ] Update config/mail.php to default mailer to 'smtp' instead of 'log'.
-   [ ] Provide instructions for setting up .env with SMTP configuration.
-   [ ] Test email sending by registering a user and checking logs/queue.
-   [ ] Ensure queue worker is running for job processing.
