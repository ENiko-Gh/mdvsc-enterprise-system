<?php ob_start(); ?>

<div class="container mt-5 mb-5">
    <h1>Terms of Use</h1>

    <hr>

    <h4>Informational Purpose</h4>
    <p>
        This website is provided for general informational purposes only and does not constitute
        medical or legal advice. Accessing this website does not establish a provider-client relationship.
    </p>

    <h4>Eligibility for Services</h4>
    <p>
        Services are subject to eligibility requirements, availability, clinical assessment,
        and applicable federal and State of New Mexico regulations, including Medicaid requirements.
    </p>

    <h4>Intellectual Property</h4>
    <p>
        All website content is the property of Milagro de Vida Community Services, LLC
        and is protected by applicable copyright laws.
    </p>

    <h4>Limitation of Liability</h4>
    <p>
        We make reasonable efforts to ensure accuracy but do not guarantee uninterrupted
        access or error-free functionality.
    </p>

    <h4>Prohibited Use</h4>
    <p>
        Unauthorized attempts to access restricted systems or misuse this website
        are prohibited and may result in legal action.
    </p>

    <h4>Governing Law</h4>
    <p>
        These Terms shall be governed by the laws of the State of New Mexico
        and applicable federal laws of the United States.
    </p>
</div>

<?php
$content = ob_get_clean();
require APP_PATH . '/views/layouts/main.php';
?>