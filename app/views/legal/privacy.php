<?php ob_start(); ?>

<div class="container mt-5 mb-5">
    <h1>Privacy Policy</h1>
    <p><strong>Milagro de Vida Community Services, LLC</strong></p>
    <p>Last Updated: [Insert Date]</p>

    <hr>

    <h4>Scope of This Policy</h4>
    <p>
        This Privacy Policy applies solely to information collected through this public website.
        It does not replace the official Notice of Privacy Practices issued in accordance with HIPAA.
        This website is not intended for the transmission of Protected Health Information (PHI).
    </p>

    <h4>Information We May Collect</h4>
    <ul>
        <li>Name</li>
        <li>Email address</li>
        <li>Telephone number</li>
        <li>General inquiries submitted through contact forms</li>
        <li>Technical data such as IP address and browser type</li>
    </ul>

    <h4>Use of Information</h4>
    <p>
        Information collected may be used to respond to inquiries, provide general service
        information, improve website functionality, and comply with legal obligations.
    </p>

    <h4>HIPAA Compliance</h4>
    <p>
        Milagro de Vida Community Services, LLC complies with the Health Insurance Portability
        and Accountability Act (HIPAA) and applicable federal and State of New Mexico laws.
        Protected Health Information is handled exclusively through secure and authorized systems.
    </p>

    <h4>Data Security</h4>
    <p>
        We implement reasonable administrative, technical, and physical safeguards designed
        to protect information from unauthorized access, disclosure, alteration, or destruction.
    </p>

    <h4>Disclosure of Information</h4>
    <p>
        We do not sell or rent personal information. Information may be disclosed when required
        by law or regulatory authority.
    </p>

    <h4>Contact</h4>
    <p>
        Privacy Officer<br>
        Milagro de Vida Community Services, LLC<br>
        [Insert Address]<br>
        Phone: [Insert Phone]<br>
        Email: [Insert Email]
    </p>
</div>

<?php
$content = ob_get_clean();
require APP_PATH . '/views/layouts/main.php';
?>