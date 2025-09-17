<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $to = "aryatechnologies2011@gmail.com";
    $subject = "New Resume Submission";
    $message = "A new resume has been submitted.";
    $headers = "From: no-reply@yourdomain.com";

    // File upload handling
    if (isset($_FILES['resume']) && $_FILES['resume']['error'] == UPLOAD_ERR_OK) {
        $file_tmp_name = $_FILES['resume']['tmp_name'];
        $file_name = $_FILES['resume']['name'];
        $file_size = $_FILES['resume']['size'];
        $file_type = $_FILES['resume']['type'];
        $file_error = $_FILES['resume']['error'];

        $handle = fopen($file_tmp_name, "r");
        $content = fread($handle, $file_size);
        fclose($handle);
        $encoded_content = chunk_split(base64_encode($content));

        $boundary = md5("random"); // define boundary with a md5 hashed value

        // Headers
        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "From: no-reply@yourdomain.com\r\n";
        $headers .= "Content-Type: multipart/mixed; boundary = $boundary\r\n\r\n";

        // Plain text
        $body = "--$boundary\r\n";
        $body .= "Content-Type: text/plain; charset=ISO-8859-1\r\n";
        $body .= "Content-Transfer-Encoding: base64\r\n\r\n";
        $body .= chunk_split(base64_encode($message));

        // Attachment
        $body .= "--$boundary\r\n";
        $body .= "Content-Type: $file_type; name=\"$file_name\"\r\n";
        $body .= "Content-Disposition: attachment; filename=\"$file_name\"\r\n";
        $body .= "Content-Transfer-Encoding: base64\r\n";
        $body .= "X-Attachment-Id: " . rand(1000, 99999) . "\r\n\r\n";
        $body .= $encoded_content;

        $sentMail = mail($to, $subject, $body, $headers);
        if ($sentMail) {
            echo "Your resume has been sent successfully.";
        } else {
            echo "There was an error sending your resume. Please try again.";
        }
    } else {
        echo "Please upload a valid resume file.";
    }
}
?>