<?php
$page_meta_title = 'Privacy Policy | Gloriolux';
$page_meta_desc = 'How Gloriolux collects, uses and protects your personal information when you shop, create an account, contact us or browse gloriolux.ca, and how to make a privacy request.';
require_once 'includes/header.php';
?>
<main class="main-content">
<div class="container privacy-policy" style="padding-top: 60px; padding-bottom: 80px; max-width: 800px;">
    <h1 style="text-align: center; margin-bottom: 1rem; font-family: var(--font-heading);">Privacy Policy</h1>
    <p style="text-align: center; color: var(--text-light); margin-bottom: 3rem;">Last updated: 30 November 2026</p>

    <div class="glass-panel" style="padding: 2rem; line-height: 1.8;">
        <p>This policy explains what personal information we collect when you visit www.gloriolux.ca, buy from us, create an account or contact us, why we collect it, who we share it with, how long we keep it and how you can see, correct or delete it. We follow Canada's <em>Personal Information Protection and Electronic Documents Act</em> (PIPEDA) and, for customers in Quebec, the <em>Act respecting the protection of personal information in the private sector</em> (as amended by Law 25).</p>

        <h2>1. Who we are and how to reach us</h2>
        <p>Gloriolux is operated by <strong>[BUSINESS LEGAL NAME]</strong>, based in Calgary, Alberta, Canada<!-- [OPTIONAL: full mailing address] -->.</p>
        <p>The person responsible for protecting personal information at Gloriolux is <strong>[NAME AND TITLE OF PRIVACY OFFICER]</strong>. For any privacy question or request, email <a href="mailto:info@gloriolux.ca">info@gloriolux.ca</a> or use our <a href="<?= BASE_URL ?>contact">contact form</a>, with "Privacy" in the subject line.</p>

        <h2>2. What we collect and why</h2>
        <table class="privacy-table">
            <thead><tr><th>When</th><th>What we collect</th><th>Why</th></tr></thead>
            <tbody>
                <tr><td>You place an order</td><td>Name, email, phone number, shipping address, the items you order and any personalization you add (for example custom text or an image)</td><td>To make, ship and support your order, send your order confirmation, and keep the records tax law requires</td></tr>
                <tr><td>You pay</td><td>Card details are entered on Stripe's secure payment page. <strong>We never see or store your card number.</strong> We keep the payment status and a Stripe reference.</td><td>To take payment and handle refunds</td></tr>
                <tr><td>You create an account</td><td>Name, email and password (stored only as a one-way encrypted hash). If you sign in with Google, we receive your name and email from Google.</td><td>To let you sign in, see your orders and leave reviews</td></tr>
                <tr><td>You leave a review</td><td>Your rating, comment and account name</td><td>To show reviews to other shoppers</td></tr>
                <tr><td>You contact us</td><td>Name, email, subject and message</td><td>To answer you</td></tr>
                <tr><td>You join our newsletter</td><td>Email address</td><td>To send launches and scenting tips. Every email lets you unsubscribe, or you can ask us to remove you.</td></tr>
                <tr><td>You browse the site</td><td>Technical data your browser sends (IP address, browser type, pages requested), kept in our hosting provider's server logs. A session cookie holds your cart and currency choice.</td><td>To run the site, keep it secure and remember your cart</td></tr>
                <tr><td>You accept analytics cookies</td><td>How you use the site (pages viewed, approximate location, device type), collected by Google Analytics. <strong>Only if you click "Accept".</strong></td><td>To understand which pages are useful and improve the site</td></tr>
            </tbody>
        </table>
        <p>We only collect what we need for these purposes. We don't sell or rent your personal information, and we don't use it for advertising profiles.</p>

        <h2>3. Cookies and your choices</h2>
        <ul>
            <li><strong>Necessary cookies</strong> (always on): a session cookie (<code>PHPSESSID</code>) that keeps your cart, currency and sign-in working, and a cookie that remembers your cookie choice (<code>glx_consent</code>, 6 months).</li>
            <li><strong>Analytics cookies</strong> (off unless you accept): Google Analytics (<code>_ga</code>, <code>_ga_*</code>). These are only set, and Google Analytics only loads, after you click <strong>Accept</strong> on the cookie banner. We have turned off Google signals and advertising features, and we don't send names, emails or order details to Google.</li>
        </ul>
        <p>You can change your choice at any time: <button type="button" class="glx-cookie-settings privacy-cookie-btn" onclick="glxShowCookieBanner()">open cookie settings</button>. Choosing "Decline" stops analytics and removes the Google Analytics cookies.</p>
        <p>Our pages also load fonts from Google Fonts and icons from Cloudflare's cdnjs. Like any website request, this sends your IP address to those services so they can deliver the files; they don't set cookies for us.</p>

        <h2>4. Who we share it with</h2>
        <p>We share personal information only with service providers who help us run the shop, and only what each one needs:</p>
        <ul>
            <li><strong>Stripe</strong>: processes card payments.</li>
            <li><strong>Hostinger</strong>: hosts our website, database and email.</li>
            <li><strong>Google</strong>: Google Analytics (only after you accept) and Google sign-in (only if you choose it).</li>
            <li><strong>[SHIPPING CARRIER(S), e.g. Canada Post]</strong>: receives your name, address and phone number to deliver your order.</li>
        </ul>
        <p>Some of these providers store or process information outside Quebec and outside Canada, including in the United States, where it may be accessible to authorities under local law. We use providers that protect information to a standard comparable to Canadian law. We will also disclose information if the law requires it.</p>

        <h2>5. How long we keep it</h2>
        <ul>
            <li><strong>Orders and payment records:</strong> 6 years, as Canadian tax law requires.</li>
            <li><strong>Accounts:</strong> until you ask us to delete your account. [CONFIRM: or after X years with no sign-in]</li>
            <li><strong>Contact messages:</strong> [CONFIRM: e.g. 2 years] after we answer.</li>
            <li><strong>Newsletter:</strong> until you unsubscribe.</li>
            <li><strong>Google Analytics data:</strong> [CONFIRM: 2 or 14 months, as set in Google Analytics → Admin → Data retention].</li>
        </ul>
        <p>When we no longer need information, we delete it or make it anonymous.</p>

        <h2>6. How we protect it</h2>
        <p>The site uses HTTPS encryption, passwords are stored as one-way hashes, card payments happen on Stripe's systems, and only people who need access to run the shop can see customer information.</p>
        <p>If a privacy breach creates a risk of serious harm, we will tell the people affected and report it to the Office of the Privacy Commissioner of Canada (and, for Quebec residents, the Commission d'accès à l'information), as the law requires.</p>

        <h2>7. Your rights</h2>
        <p>You can ask us to:</p>
        <ul>
            <li>tell you what personal information we hold about you and give you a copy;</li>
            <li>correct information that is wrong or incomplete;</li>
            <li>delete your information, except what we must keep by law (such as order records for tax purposes);</li>
            <li>withdraw your consent, for example to the newsletter or analytics cookies;</li>
            <li>(Quebec residents) receive your information in a structured, commonly used technological format.</li>
        </ul>
        <p>Email <a href="mailto:info@gloriolux.ca">info@gloriolux.ca</a> or use the <a href="<?= BASE_URL ?>contact">contact form</a>. We may ask you to confirm your identity, and we will answer within 30 days. If you're not satisfied with our answer, you can complain to the <a href="https://www.priv.gc.ca/" rel="noopener" target="_blank">Office of the Privacy Commissioner of Canada</a>, or, in Quebec, the <a href="https://www.cai.gouv.qc.ca/" rel="noopener" target="_blank">Commission d'accès à l'information</a>.</p>

        <h2>8. Children</h2>
        <p>Our shop is meant for adults. We don't knowingly collect personal information from children under 14 without a parent's or guardian's consent.</p>

        <h2>9. Changes to this policy</h2>
        <p>If we change this policy, we'll update the date at the top of this page. If a change affects how we use information you've already given us, we'll ask for your consent where the law requires it.</p>
    </div>
</div>
</main>
<style>
    .privacy-policy h2 { font-family: var(--font-heading); font-size: 1.4rem; margin: 2.2rem 0 0.8rem; color: var(--primary-color); }
    .privacy-policy ul { padding-left: 1.3rem; margin-bottom: 1rem; }
    .privacy-policy li { margin-bottom: 0.4rem; }
    .privacy-policy p { margin-bottom: 1rem; }
    .privacy-table { width: 100%; border-collapse: collapse; margin: 1rem 0 1.5rem; font-size: 0.95rem; }
    .privacy-table th, .privacy-table td { border: 1px solid #e6e0d6; padding: 0.6rem 0.7rem; text-align: left; vertical-align: top; }
    .privacy-table th { background: #f7f2ea; }
    .privacy-cookie-btn { color: var(--secondary-color) !important; opacity: 1 !important; font-weight: 700; }
    @media (max-width: 600px) {
        .privacy-policy .glass-panel { padding: 1.2rem !important; }
        .privacy-table thead { display: none; }
        .privacy-table, .privacy-table tbody, .privacy-table tr, .privacy-table td { display: block; width: 100%; }
        .privacy-table tr { border: 1px solid #e6e0d6; margin-bottom: 0.8rem; }
        .privacy-table td { border: 0; border-bottom: 1px solid #f0ebe3; }
        .privacy-table td:first-child { font-weight: 700; background: #f7f2ea; }
        .privacy-table td:last-child { border-bottom: 0; }
    }
</style>
<?php require_once 'includes/footer.php'; ?>
