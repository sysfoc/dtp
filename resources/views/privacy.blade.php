@extends('layouts.master')

@section('title', 'Beyond the Spotlight:  This Is Title')
@section('description', 'Dive into the world of wealth with sydneysignature.  this is desc')
@section('og:title', 'Beyond the Spotlight:  This Is Title')
@section('og:description', 'Beyond the Spotlight:  This Is Title')
@section('og:image', '')

@section('og:url', url()->current())

@section('twitter:title', 'Beyond the Spotlight: Exploring the Financial Success of Celebrities')
@section('twitter:description', 'Dive into the world of wealth with Net Worth Mama. From celebrities to leaders, explore their riches!')
@section('twitter:image', '')
@section('content')
@push('styles')
<style>
  html {
    scroll-behavior: smooth;
  }

  .hidden {
    display: none;
  }
</style>
@endpush

 <section class="mt-12 mx-4 sm:mx-16">
   <h2 class="text-center text-3xl font-bold mb-8">Privacy Policy</h2>
    <div class="max-w-7xl mx-auto px-4 py-4">
       
        <p class="text-lg mb-4"><strong>Effective Date:</strong> 12/12/2024</p>
        <p class="text-lg mb-4">Adaptive Solutions, trading as DTP ("we," "our," or "us"), values your privacy and is committed to protecting your personal information. This Privacy Policy outlines how we collect, use, and protect the information you provide when visiting our website or engaging with our services as an importer and wholesaler of master alloys and industrial raw materials.</p>

        <h3 class="text-2xl font-semibold mt-8 mb-4">1. <strong>Information We Collect</strong></h3>
        <p class="text-lg mb-4">We may collect the following types of information:</p>

        <h4 class="text-xl font-semibold mt-4 mb-2"><strong>1.1 Personal Information</strong></h4>
        <ul class="list-disc pl-6 mb-4">
            <li>Name</li>
            <li>Email address</li>
            <li>Phone number</li>
            <li>Company name</li>
            <li>Shipping and billing address</li>
        </ul>

        <h4 class="text-xl font-semibold mt-4 mb-2"><strong>1.2 Non-Personal Information</strong></h4>
        <ul class="list-disc pl-6 mb-4">
            <li>Browser type and version</li>
            <li>IP address</li>
            <li>Device type</li>
            <li>Website usage statistics (e.g., pages visited, time spent on the site)</li>
        </ul>

        <h4 class="text-xl font-semibold mt-4 mb-2"><strong>1.3 Cookies and Tracking Technologies</strong></h4>
        <p class="text-lg mb-4">We use cookies and similar technologies to enhance your browsing experience and collect non-personal data for analytics and website performance.</p>

        <h3 class="text-2xl font-semibold mt-8 mb-4">2. <strong>How We Use Your Information</strong></h3>
        <p class="text-lg mb-4">We use the information collected for the following purposes:</p>
        <ul class="list-disc pl-6 mb-4">
            <li>To process inquiries and orders.</li>
            <li>To communicate with you regarding your orders or requests.</li>
            <li>To improve our website and services.</li>
            <li>To comply with legal and regulatory requirements.</li>
            <li>For internal record-keeping and administrative purposes.</li>
        </ul>

        <h3 class="text-2xl font-semibold mt-8 mb-4">3. <strong>Sharing Your Information</strong></h3>
        <p class="text-lg mb-4">We do not sell or rent your personal information to third parties. However, we may share your information with:</p>
        <ul class="list-disc pl-6 mb-4">
            <li><strong>Service Providers:</strong> Third parties who assist us in website hosting, payment processing, logistics, and customer support.</li>
            <li><strong>Legal Compliance:</strong> Authorities if required by law or to protect our legal rights.</li>
        </ul>

        <h3 class="text-2xl font-semibold mt-8 mb-4">4. <strong>Data Security</strong></h3>
        <p class="text-lg mb-4">We implement appropriate technical and organizational measures to safeguard your personal information against unauthorized access, alteration, disclosure, or destruction. However, no online system is completely secure, and we cannot guarantee absolute security.</p>

        <h3 class="text-2xl font-semibold mt-8 mb-4">5. <strong>Your Rights</strong></h3>
        <p class="text-lg mb-4">Depending on your location, you may have the following rights concerning your personal information:</p>
        <ul class="list-disc pl-6 mb-4">
            <li>Access, update, or delete your personal information.</li>
            <li>Restrict or object to processing.</li>
            <li>Request data portability.</li>
            <li>Withdraw consent for data collection (if applicable).</li>
        </ul>
        <p class="text-lg mb-4">To exercise these rights, please contact us using the details provided below.</p>

        <h3 class="text-2xl font-semibold mt-8 mb-4">6. <strong>Cookies and Tracking</strong></h3>
        <p class="text-lg mb-4">Our website uses cookies to:</p>
        <ul class="list-disc pl-6 mb-4">
            <li>Enhance user experience.</li>
            <li>Track website performance.</li>
            <li>Enable functionality such as account logins and preferences.</li>
        </ul>
        <p class="text-lg mb-4">You can manage or disable cookies through your browser settings. Note that disabling cookies may affect the functionality of our website.</p>

        <h3 class="text-2xl font-semibold mt-8 mb-4">7. <strong>Third-Party Links</strong></h3>
        <p class="text-lg mb-4">Our website may contain links to third-party websites. We are not responsible for the privacy practices or content of these external sites. We encourage you to review their privacy policies before providing any personal information.</p>

        <h3 class="text-2xl font-semibold mt-8 mb-4">8. <strong>Changes to This Privacy Policy</strong></h3>
        <p class="text-lg mb-4">We reserve the right to update or modify this Privacy Policy at any time. Changes will be effective immediately upon posting. Please review this policy periodically for updates.</p>

        <h3 class="text-2xl font-semibold mt-8 mb-4">9. <strong>Contact Us</strong></h3>
        <p class="text-lg mb-4">If you have questions or concerns about this Privacy Policy or how we handle your personal information, please contact us at:</p>
        <p class="text-lg mb-4"><strong>Adaptive Solutions trading as DTP</strong><br />
        Email: contact (at) dtp.com.pk</p>
    </div>

  </section>




@endsection
 @push('scripts')

@endpush