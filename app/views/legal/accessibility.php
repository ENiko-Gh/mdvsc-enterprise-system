<?php ob_start(); ?>

<div class="container mt-5 mb-5">
    <h1>Accessibility Statement</h1>

    <hr>

    <p>
        Milagro de Vida Community Services, LLC is committed to ensuring digital
        accessibility for individuals with disabilities.
    </p>

    <h4>Standards</h4>
    <p>
        We strive to align our website with the Americans with Disabilities Act (ADA)
        and the Web Content Accessibility Guidelines (WCAG) 2.1 Level AA standards.
    </p>

    <h4>Accessibility Features</h4>
    <ul>
        <li>Responsive design</li>
        <li>Keyboard navigation support</li>
        <li>Alternative text for images</li>
        <li>Structured headings</li>
        <li>Readable color contrast</li>
    </ul>

    <h4>Ongoing Commitment</h4>
    <p>
        Accessibility is an ongoing effort. We regularly review and improve our website
        to enhance usability for all individuals.
    </p>

    <h4>Contact for Assistance</h4>
    <p>
        If you experience difficulty accessing content, please contact us:<br>
        Phone: [Insert Phone]<br>
        Email: [Insert Email]
    </p>
</div>

<?php
$content = ob_get_clean();
require APP_PATH . '/views/layouts/main.php';
?>